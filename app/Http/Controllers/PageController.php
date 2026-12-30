<?php

namespace App\Http\Controllers;

use App\Models\AcademicReview;
use App\Models\Application;
use App\Models\MicroCredentialType;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function profile(): View
    {
        return view('pages.profile');
    }

    public function history(Request $request): View
    {
        $user = $request->user();

        $reviews = AcademicReview::query()
            ->with(['application.versions', 'reviewer'])
            ->when(! $user->isCodlAdmin(), fn ($query) => $query->whereHas(
                'application',
                fn ($application) => $application->where('user_id', $user->id)
            ))
            ->latest('id')
            ->paginate(15);

        return view('pages.history', compact('reviews'));
    }

    public function reports(Request $request): View
    {
        abort_unless($request->user()->isCodlAdmin(), 403);

        // Every application is counted, including drafts, pending and rejected ones.
        $applications = Application::with('microCredentialType')->get();
        $categories = MicroCredentialType::orderBy('id')->pluck('code');
        $statuses = $applications->pluck('status')->unique()->sort()->values();

        // Approved micro-credentials due for review within 90 days (3-year cycle).
        $due = $applications->where('status', 'approved')
            ->map(function ($application) {
                $approved = AcademicReview::where('application_id', $application->id)->latest('id')->value('review_date');
                $application->review_due = \Illuminate\Support\Carbon::parse($approved ?? $application->updated_at)->addYears(3);

                return $application;
            })
            ->filter(fn ($application) => $application->review_due->lte(now()->addDays(90)))
            ->sortBy('review_due');

        return view('pages.reports', compact('applications', 'categories', 'statuses', 'due'));
    }

    public function timeline(Request $request, Application $application): View
    {
        abort_unless($request->user()->isCodlAdmin() || $application->user_id === $request->user()->id, 403);

        $events = \Illuminate\Support\Facades\DB::table('application_status_histories as h')
            ->join('application_versions as v', 'v.id', '=', 'h.application_version_id')
            ->leftJoin('users as u', 'u.id', '=', 'h.changed_by')
            ->where('v.application_id', $application->id)
            ->orderBy('h.id')
            ->get(['h.new_status', 'h.changed_at', 'v.version_number', 'u.name']);

        return view('pages.timeline', compact('application', 'events'));
    }

    public function notifications(Request $request): View
    {
        $items = $request->user()->notifications()->limit(50)->get();
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return view('pages.notifications', compact('items'));
    }
}
