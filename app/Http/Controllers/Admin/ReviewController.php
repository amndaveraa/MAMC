<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationVersion;
use App\Models\MicroCredentialType;
use App\Models\UmcModuleDetail;
use App\Notifications\ReviewDecisionNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = $request->query('status', '');
        $category = strtoupper((string) $request->query('category', ''));

        // Dashboard counts all applications including pending and rejected
        $counts = [
            'all' => Application::where('status', '!=', 'draft')->count(),
            'pending_review' => Application::where('status', 'pending_review')->count(),
            'approved' => Application::where('status', 'approved')->count(),
            'rejected' => Application::where('status', 'rejected')->count(),
        ];

        $categories = MicroCredentialType::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $applications = Application::query()
            ->where('status', '!=', 'draft')
            ->with([
                'user',
                'microCredentialType',
                'versions' => fn ($query) => $query->latest('id')->with(['credentialDetails', 'umcModuleDetail']),
                'academicReviews',
            ])
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->when($category !== '', function ($query) use ($category) {
                $query->whereHas('microCredentialType', fn ($q) => $q->where('code', $category));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('application_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('versions', fn ($vq) => $vq
                            ->where('title', 'like', "%{$search}%")
                            ->orWhere('faculty_or_ptj', 'like', "%{$search}%")
                            ->orWhere('version_number', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reviews.index', compact(
            'applications',
            'counts',
            'categories',
            'search',
            'statusFilter',
            'category'
        ));
    }

    public function show(Application $application): View
    {
        abort_if($application->status === 'draft', 404);

        $application->load([
            'user',
            'microCredentialType',
            'versions' => fn ($query) => $query->latest('id')->with(['credentialDetails', 'umcModuleDetail']),
            'academicReviews.reviewer',
        ]);

        $version = $application->versions->first();

        return view('admin.reviews.show', compact('application', 'version'));
    }

    public function store(Request $request, Application $application): RedirectResponse
    {
        $validated = $request->validate([
            'reviewer_name_position' => ['required', 'string', 'max:255'],
            'decision' => ['required', 'in:support,revise,not_support'],
            'review_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($application->status !== 'pending_review') {
            return back()->withErrors(['application' => 'Only applications pending review can be reviewed.']);
        }

        $newVersionNumber = null;
        $review = null;

        DB::transaction(function () use ($request, $application, $validated, &$newVersionNumber, &$review) {
            $review = $application->academicReviews()->create([
                'reviewer_id' => $request->user()->id,
                'reviewer_name_position' => $validated['reviewer_name_position'],
                'decision' => $validated['decision'],
                'review_date' => $validated['review_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($validated['decision'] === 'revise') {
                /** @var ApplicationVersion|null $latestVersion */
                $latestVersion = $application->versions()
                    ->with(['credentialDetails', 'umcModuleDetail'])
                    ->latest('id')
                    ->first();

                if ($latestVersion) {
                    $newVersionNumber = $this->bumpVersionNumber(
                        $latestVersion->version_number,
                        $application->microCredentialType?->code ?? 'MC'
                    );

                    // Clone the version into a new snapshot row
                    $newVersion = $latestVersion->replicate();
                    $newVersion->version_number = $newVersionNumber;
                    $newVersion->proposal_status = 'revision';
                    $newVersion->change_summary = $validated['notes'] ?? null;
                    $newVersion->save();

                    // Clone credential details
                    foreach ($latestVersion->credentialDetails as $credential) {
                        $newVersion->credentialDetails()->create([
                            'credential_type' => $credential->credential_type,
                            'achievement_level' => $credential->achievement_level,
                        ]);
                    }

                    // Clone UMC module details (if UMC)
                    $umcDetail = $latestVersion->umcModuleDetail;
                    if ($umcDetail instanceof UmcModuleDetail) {
                        $umcClone = $umcDetail->replicate();
                        $umcClone->application_version_id = $newVersion->id;
                        $umcClone->save();
                    }
                }
            }

            $newStatus = match ($validated['decision']) {
                'support' => 'approved',
                'revise' => 'draft',
                'not_support' => 'rejected',
            };

            $application->update([
                'status' => $newStatus,
            ]);
        });

        if ($application->user && $review) {
            $application->user->notify(
                new ReviewDecisionNotification($application, $review, $newVersionNumber)
            );
        }

        $message = "Academic / Technical Review recorded for {$application->application_number}.";
        if ($newVersionNumber) {
            $message .= " Returned to draft with updated version: {$newVersionNumber}.";
        }

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', $message);
    }

    /**
     * Exact pattern:
     * UMC V1     -> UMC V1.1
     * UMC V1.1   -> UMC V1.1.1
     * UMC V1.1.1 -> UMC V1.1.1.1
     */
    private function bumpVersionNumber(?string $currentVersion, string $fallbackPrefix): string
    {
        $current = trim((string) $currentVersion);

        if ($current === '') {
            return "{$fallbackPrefix} V1.1";
        }

        if (preg_match('/^(.*?\bV\d+(?:\.\d+)*)$/i', $current, $matches)) {
            return $matches[1] . '.1';
        }

        return "{$current}.1";
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('search', ''));
        $statusFilter = $request->query('status', '');
        $category = strtoupper((string) $request->query('category', ''));

        $applications = Application::query()
            ->where('status', '!=', 'draft')
            ->with([
                'user',
                'microCredentialType',
                'versions' => fn ($query) => $query->latest('id')->with(['credentialDetails', 'umcModuleDetail']),
                'academicReviews' => fn ($query) => $query->latest('id'),
            ])
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->when($category !== '', function ($query) use ($category) {
                $query->whereHas('microCredentialType', fn ($q) => $q->where('code', $category));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('application_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('versions', fn ($vq) => $vq
                            ->where('title', 'like', "%{$search}%")
                            ->orWhere('faculty_or_ptj', 'like', "%{$search}%")
                            ->orWhere('version_number', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->get();

        $filename = 'mc-applications-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($applications) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Reference',
                'Category',
                'Title',
                'Faculty / PTj',
                'Coordinator / Owner',
                'Developer Account',
                'Proposal Status',
                'Version',
                'Delivery Mode',
                'Total SLT (hrs)',
                'Application Status',
                'Latest CODL Decision',
                'Latest Reviewer',
                'Latest Review Date',
                'Last Updated',
            ]);

            foreach ($applications as $app) {
                $version = $app->versions->first();
                $review = $app->academicReviews->first();

                fputcsv($handle, [
                    $app->application_number,
                    $app->microCredentialType?->code ?? '',
                    $version?->title ?? 'Untitled Proposal',
                    $version?->faculty_or_ptj ?? '',
                    $version?->coordinator_name ?: ($app->user?->name ?? ''),
                    $app->user?->name ?? '',
                    ucfirst($version?->proposal_status ?? ''),
                    $version?->version_number ?? '',
                    ucwords(str_replace('_', ' ', $version?->delivery_mode ?? '')),
                    $version?->total_slt ?? '',
                    ucwords(str_replace('_', ' ', $app->status)),
                    $review ? ucwords(str_replace('_', ' ', $review->decision)) : 'Pending',
                    $review?->reviewer_name_position ?? '',
                    $review?->review_date?->format('Y-m-d') ?? '',
                    $app->updated_at?->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}