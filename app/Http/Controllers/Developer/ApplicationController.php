<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationVersion;
use App\Models\MicroCredentialType;
use App\Models\User;
use App\Notifications\RevisionSubmittedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');
        $category = strtoupper((string) $request->query('category', ''));

        // Summary counts always reflect all of this developer's applications
        $baseQuery = Application::query()->where('user_id', $userId);
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'draft' => (clone $baseQuery)->where('status', 'draft')->count(),
            'submitted' => (clone $baseQuery)->where('status', 'submitted')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ];

        $categories = MicroCredentialType::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        // Filtered & paginated table query
        $applications = Application::query()
            ->where('user_id', $userId)
            ->with([
                'microCredentialType',
                'versions' => fn ($query) => $query->latest('id')->with(['credentialDetails', 'umcModuleDetail']),
            ])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($category !== '', function ($query) use ($category) {
                $query->whereHas('microCredentialType', fn ($q) => $q->where('code', $category));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('application_number', 'like', "%{$search}%")
                        ->orWhereHas('versions', fn ($vq) => $vq
                            ->where('title', 'like', "%{$search}%")
                            ->orWhere('faculty_or_ptj', 'like', "%{$search}%")
                            ->orWhere('version_number', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('developer.applications.index', compact(
            'applications',
            'counts',
            'categories',
            'search',
            'status',
            'category'
        ));
    }

    public function selectCategory(): View
    {
        $categories = MicroCredentialType::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('developer.applications.select-category', compact('categories'));
    }

    public function create(string $category): View
    {
        $microCredentialType = MicroCredentialType::query()
            ->where('code', strtoupper($category))
            ->where('is_active', true)
            ->firstOrFail();

        return view('developer.applications.create', compact('microCredentialType'));
    }

    public function store(Request $request, string $category): RedirectResponse
    {
        $microCredentialType = MicroCredentialType::query()
            ->where('code', strtoupper($category))
            ->where('is_active', true)
            ->firstOrFail();

        $validatedData = $this->validateApplicationPayload($request, $microCredentialType);
        if ($validatedData instanceof RedirectResponse) {
            return $validatedData;
        }

        [
            'validated' => $validated,
            'selectedCredentials' => $selectedCredentials,
            'achievementLevel' => $achievementLevel,
            'versionNumber' => $versionNumber,
            'isUmc' => $isUmc,
        ] = $validatedData;

        $isSubmitting = ($validated['submit_action'] ?? 'draft') === 'submit';

        $application = DB::transaction(function () use (
            $request,
            $microCredentialType,
            $validated,
            $selectedCredentials,
            $isUmc,
            $achievementLevel,
            $versionNumber,
            $isSubmitting
        ) {
            $isMaterial = ! empty($validated['is_material_change']);
            $affectedComponents = $isMaterial ? ($validated['affected_components'] ?? []) : [];
            $followUpAction = $isMaterial ? ($validated['follow_up_action'] ?? null) : null;

            $application = Application::create([
                'user_id' => $request->user()->id,
                'micro_credential_type_id' => $microCredentialType->id,
                'application_number' => 'MAMC-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'status' => $isSubmitting ? 'submitted' : 'draft',
            ]);

            $version = new ApplicationVersion([
                'version_number' => $versionNumber,
                'effective_date' => $validated['effective_date'] ?? null,
                'change_summary' => $validated['change_summary'] ?? null,
                'is_material_change' => $isMaterial,
                'affected_components' => $affectedComponents,
                'affected_components_other' => ($isMaterial && in_array('other', $affectedComponents, true))
                    ? ($validated['affected_components_other'] ?? null)
                    : null,
                'follow_up_action' => $followUpAction,
                'follow_up_action_other' => ($isMaterial && $followUpAction === 'other')
                    ? ($validated['follow_up_action_other'] ?? null)
                    : null,
                'proposal_status' => $validated['proposal_status'],
                'title' => $validated['title'],
                'faculty_or_ptj' => $validated['faculty_or_ptj'],
                'coordinator_name' => $validated['coordinator_name'] ?? null,
                'discipline' => $validated['discipline'] ?? null,
                'justification' => $validated['justification'],
                'need_evidence' => $validated['need_evidence'] ?? [],
                'added_value' => $validated['added_value'] ?? null,
                'category_justification' => $validated['category_justification'] ?? null,
                'target_group' => $validated['target_group'],
                'delivery_mode' => $validated['delivery_mode'],
                'delivery_language' => $validated['delivery_language'] ?? null,
                'proposed_offering_period' => $validated['proposed_offering_period'] ?? null,
                'total_slt' => $validated['total_slt'],
            ]);
            $version->creator()->associate($request->user());
            $version->microCredentialType()->associate($microCredentialType);
            $application->versions()->save($version);

            $this->syncCredentialsAndModules($version, $selectedCredentials, $achievementLevel, $validated, $isUmc);

            return $application;
        });

        if ($isSubmitting) {
            if (($validated['proposal_status'] ?? null) === 'revision') {
                $codlAdmins = User::query()
                    ->where('role', 'codl_admin')
                    ->get();

                if ($codlAdmins->isNotEmpty()) {
                    Notification::send($codlAdmins, new RevisionSubmittedNotification($application));
                }
            }

            return redirect()
                ->route('developer.applications.index')
                ->with('success', "Application {$application->application_number} submitted to CODL for Academic / Technical Review.");
        }

        return redirect()
            ->route('developer.applications.edit', $application)
            ->with('success', "Proposal saved as a draft. Reference: {$application->application_number} ({$versionNumber})");
    }

    public function edit(Request $request, Application $application): View
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        $application->load([
            'microCredentialType',
            'versions' => fn ($query) => $query->latest('id')->with(['credentialDetails', 'umcModuleDetail']),
        ]);

        $microCredentialType = $application->microCredentialType;
        $version = $application->versions->first();

        return view('developer.applications.edit', compact('application', 'version', 'microCredentialType'));
    }

    public function update(Request $request, Application $application): RedirectResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        if ($application->status !== 'draft') {
            return redirect()
                ->route('developer.applications.index')
                ->withErrors(['application' => 'Only draft applications can be edited.']);
        }

        $application->load([
            'microCredentialType',
            'versions' => fn ($query) => $query->latest('id'),
        ]);

        $microCredentialType = $application->microCredentialType;
        $version = $application->versions->firstOrFail();

        $validatedData = $this->validateApplicationPayload($request, $microCredentialType);
        if ($validatedData instanceof RedirectResponse) {
            return $validatedData;
        }

        [
            'validated' => $validated,
            'selectedCredentials' => $selectedCredentials,
            'achievementLevel' => $achievementLevel,
            'versionNumber' => $versionNumber,
            'isUmc' => $isUmc,
        ] = $validatedData;

        $isSubmitting = ($validated['submit_action'] ?? 'draft') === 'submit';

        DB::transaction(function () use (
            $application,
            $version,
            $validated,
            $selectedCredentials,
            $achievementLevel,
            $versionNumber,
            $isUmc,
            $isSubmitting
        ) {
            $isMaterial = ! empty($validated['is_material_change']);
            $affectedComponents = $isMaterial ? ($validated['affected_components'] ?? []) : [];
            $followUpAction = $isMaterial ? ($validated['follow_up_action'] ?? null) : null;

            $version->update([
                'version_number' => $versionNumber,
                'effective_date' => $validated['effective_date'] ?? null,
                'change_summary' => $validated['change_summary'] ?? null,
                'is_material_change' => $isMaterial,
                'affected_components' => $affectedComponents,
                'affected_components_other' => ($isMaterial && in_array('other', $affectedComponents, true))
                    ? ($validated['affected_components_other'] ?? null)
                    : null,
                'follow_up_action' => $followUpAction,
                'follow_up_action_other' => ($isMaterial && $followUpAction === 'other')
                    ? ($validated['follow_up_action_other'] ?? null)
                    : null,
                'proposal_status' => $validated['proposal_status'],
                'title' => $validated['title'],
                'faculty_or_ptj' => $validated['faculty_or_ptj'],
                'coordinator_name' => $validated['coordinator_name'] ?? null,
                'discipline' => $validated['discipline'] ?? null,
                'justification' => $validated['justification'],
                'need_evidence' => $validated['need_evidence'] ?? [],
                'added_value' => $validated['added_value'] ?? null,
                'category_justification' => $validated['category_justification'] ?? null,
                'target_group' => $validated['target_group'],
                'delivery_mode' => $validated['delivery_mode'],
                'delivery_language' => $validated['delivery_language'] ?? null,
                'proposed_offering_period' => $validated['proposed_offering_period'] ?? null,
                'total_slt' => $validated['total_slt'],
            ]);

            $version->credentialDetails()->delete();
            $this->syncCredentialsAndModules($version, $selectedCredentials, $achievementLevel, $validated, $isUmc);

            if ($isSubmitting) {
                $application->update([
                    'status' => 'submitted',
                ]);
            }
        });

        if ($isSubmitting) {
            if (($validated['proposal_status'] ?? null) === 'revision') {
                $codlAdmins = User::query()
                    ->where('role', 'codl_admin')
                    ->get();

                if ($codlAdmins->isNotEmpty()) {
                    Notification::send($codlAdmins, new RevisionSubmittedNotification($application));
                }
            }

            return redirect()
                ->route('developer.applications.index')
                ->with('success', "Application {$application->application_number} submitted to CODL for Academic / Technical Review.");
        }

        return redirect()
            ->route('developer.applications.edit', $application)
            ->with('success', "Draft updated successfully ({$versionNumber}).");
    }

    public function submit(Request $request, Application $application): RedirectResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        if ($application->status !== 'draft') {
            return back()->withErrors(['application' => 'Only draft applications can be submitted.']);
        }

        $application->update([
            'status' => 'submitted',
        ]);

        $latestVersion = $application->versions()->latest('id')->first();

        if ($latestVersion && $latestVersion->proposal_status === 'revision') {
            $codlAdmins = User::query()
                ->where('role', 'codl_admin')
                ->get();

            if ($codlAdmins->isNotEmpty()) {
                Notification::send($codlAdmins, new RevisionSubmittedNotification($application));
            }
        }

        return redirect()
            ->route('developer.applications.index')
            ->with('success', "Application {$application->application_number} submitted to CODL for Academic / Technical Review.");
    }

    public function destroy(Request $request, Application $application): RedirectResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        if ($application->status !== 'draft') {
            return back()->withErrors(['application' => 'Only draft applications can be deleted.']);
        }

        $reference = $application->application_number;
        $application->delete();

        return redirect()
            ->route('developer.applications.index')
            ->with('success', "Draft {$reference} has been deleted.");
    }

    private function validateApplicationPayload(Request $request, MicroCredentialType $microCredentialType): array|RedirectResponse
    {
        $code = $microCredentialType->code;
        $isUmc = $code === 'UMC';

        $allowedCredentialTypes = $isUmc
            ? ['digital_badge', 'certificate']
            : ['digital_credential'];

        $allowedAchievementLevels = $isUmc
            ? ['learning_module', 'entire_micro_credential']
            : ['entire_micro_credential'];

        $rules = [
            // Basic Offering Information
            'proposal_status' => ['required', 'in:new,revision'],
            'title' => ['required', 'string', 'max:255'],
            'faculty_or_ptj' => ['required', 'string', 'max:255'],
            'coordinator_name' => ['nullable', 'string', 'max:255'],
            'discipline' => ['nullable', 'string', 'max:255'],
            'target_group' => ['required', 'string'],
            'delivery_mode' => ['required', 'in:face_to_face,online,blended,other'],
            'delivery_language' => ['nullable', 'string', 'max:100'],
            'proposed_offering_period' => ['nullable', 'string', 'max:100'],
            'total_slt' => ['required', 'numeric', 'gt:0', 'max:999999.99'],

            // Basis and Justification
            'justification' => ['required', 'string'],
            'need_evidence' => ['nullable', 'array'],
            'need_evidence.*' => ['string', Rule::in([
                'industry_analysis',
                'participant_feedback',
                'program_requirement',
                'professional_standard',
                'technology_change',
            ])],
            'added_value' => ['nullable', 'string'],

            // Category Justification
            'category_justification' => ['nullable', 'string'],

            // Credential and Recognition
            'credential_types' => ['nullable', 'array'],
            'credential_types.*' => ['string', Rule::in($allowedCredentialTypes)],
            'credential_achievement_level' => ['nullable', Rule::in($allowedAchievementLevels)],

            // Document Control and Changes
            'version_number' => ['nullable', 'string', 'max:50'],
            'effective_date' => ['nullable', 'date'],
            'change_summary' => ['nullable', 'string'],
            'is_material_change' => ['nullable', 'boolean'],
            'affected_components' => ['nullable', 'array'],
            'affected_components.*' => ['string', Rule::in([
                'learning_outcomes',
                'slt_credit',
                'assessment',
                'core_content',
                'delivery_mode',
                'qv_mqf',
                'credential',
                'other',
            ])],
            'affected_components_other' => ['nullable', 'string', 'max:255'],
            'follow_up_action' => ['nullable', Rule::in([
                'internal_review',
                're_approval',
                're_qv',
                'other',
            ])],
            'follow_up_action_other' => ['nullable', 'string', 'max:255'],
            'submit_action' => ['nullable', Rule::in(['draft', 'submit'])],
        ];

        // Additional Information for UMC: Modules (UMC only)
        if ($isUmc) {
            $rules = array_merge($rules, [
                'parent_program' => ['required', 'string', 'max:255'],
                'parent_course_code_name' => ['required', 'string', 'max:255'],
                'program_accreditation_status' => ['required', 'string', 'max:255'],
                'parent_course_credit' => ['required', 'numeric', 'gt:0', 'max:99'],
                'parent_course_slt' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
                'unbundling_model' => ['required', 'in:credit_based,topic_based,separate_learning_assessment'],
                'module_count' => ['required', 'integer', 'min:1', 'max:50'],
                'slt_alignment_confirmed' => ['accepted'],
            ]);
        }

        $validated = $request->validate($rules);

        $selectedCredentials = collect($validated['credential_types'] ?? [])
            ->unique()
            ->values();

        if (! $isUmc && $selectedCredentials->isEmpty()) {
            $selectedCredentials = collect(['digital_credential']);
        }

        $achievementLevel = $isUmc
            ? ($validated['credential_achievement_level'] ?? null)
            : 'entire_micro_credential';

        if ($selectedCredentials->isNotEmpty() && blank($achievementLevel)) {
            return back()->withErrors([
                'credential_achievement_level' => 'Please select the achievement level for the proposed credential.',
            ])->withInput();
        }

        if ($isUmc && $selectedCredentials->count() === 1) {
            if ($selectedCredentials->contains('digital_badge') && $achievementLevel !== 'learning_module') {
                return back()->withErrors([
                    'credential_achievement_level' => 'A Digital Badge represents achievement of a module or learning unit.',
                ])->withInput();
            }

            if ($selectedCredentials->contains('certificate') && $achievementLevel !== 'entire_micro_credential') {
                return back()->withErrors([
                    'credential_achievement_level' => 'A Certificate represents completion of the entire Micro-Credential.',
                ])->withInput();
            }
        }

        $versionNumber = filled($validated['version_number'] ?? null)
            ? trim($validated['version_number'])
            : $code . ' V1';

        return compact('validated', 'selectedCredentials', 'achievementLevel', 'versionNumber', 'isUmc');
    }

    private function syncCredentialsAndModules(
        ApplicationVersion $version,
        $selectedCredentials,
        ?string $achievementLevel,
        array $validated,
        bool $isUmc
    ): void {
        foreach ($selectedCredentials as $credentialType) {
            $mappedLevel = ($isUmc && $selectedCredentials->count() > 1)
                ? ($credentialType === 'digital_badge' ? 'learning_module' : 'entire_micro_credential')
                : $achievementLevel;

            $version->credentialDetails()->create([
                'credential_type' => $credentialType,
                'achievement_level' => $mappedLevel,
            ]);
        }

        if ($isUmc) {
            $version->umcModuleDetail()->updateOrCreate(
                ['application_version_id' => $version->id],
                [
                    'parent_program' => $validated['parent_program'],
                    'parent_course_code_name' => $validated['parent_course_code_name'],
                    'program_accreditation_status' => $validated['program_accreditation_status'],
                    'parent_course_credit' => $validated['parent_course_credit'],
                    'parent_course_slt' => $validated['parent_course_slt'],
                    'unbundling_model' => $validated['unbundling_model'],
                    'module_count' => $validated['module_count'],
                    'slt_alignment_confirmed' => (bool) ($validated['slt_alignment_confirmed'] ?? false),
                ]
            );
        }
    }
}