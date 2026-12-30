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
use Illuminate\Support\Facades\Validator;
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
            'pending_review' => (clone $baseQuery)->where('status', 'pending_review')->count(),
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
                'status' => $isSubmitting ? 'pending_review' : 'draft',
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
                'proposal_status' => $validated['proposal_status'] ?? 'new',
                'title' => $validated['title'] ?? null,
                'faculty_or_ptj' => $validated['faculty_or_ptj'] ?? null,
                'coordinator_name' => $validated['coordinator_name'] ?? null,
                'discipline' => $validated['discipline'] ?? null,
                'justification' => $validated['justification'] ?? null,
                'need_evidence' => $validated['need_evidence'] ?? [],
                'need_evidence_other' => in_array('other', $validated['need_evidence'] ?? [], true) ? ($validated['need_evidence_other'] ?? null) : null,
                'added_value' => $validated['added_value'] ?? null,
                'category_justification' => $validated['category_justification'] ?? null,
                'target_group' => $validated['target_group'] ?? null,
                'delivery_mode' => $validated['delivery_mode'] ?? null,
                'delivery_language' => $validated['delivery_language'] ?? null,
                'proposed_offering_period' => $validated['proposed_offering_period'] ?? null,
                'total_slt' => $validated['total_slt'] ?? null,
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
                    ->whereIn('role', ['codl_admin', 'admin'])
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

        // Pre-fill the form with the saved values (validation errors take priority).
        if (! $request->session()->hasOldInput()) {
            $request->session()->now('_old_input', $this->formData($version));
        }

        return view('developer.applications.create', compact('application', 'microCredentialType'));
    }

    private function formData(ApplicationVersion $version): array
    {
        $credentials = $version->credentialDetails;

        return array_merge(
            $version->umcModuleDetail?->toArray() ?? [],
            $version->toArray(),
            [
                'effective_date' => $version->effective_date?->format('Y-m-d'),
                'credential_types' => $credentials->pluck('credential_type')->all(),
                'credential_achievement_level' => $credentials->contains('achievement_level', 'entire_micro_credential')
                    ? 'entire_micro_credential'
                    : $credentials->first()?->achievement_level,
            ],
        );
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
                'version_number' => $version->version_number ?: $versionNumber,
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
                'proposal_status' => $validated['proposal_status'] ?? 'new',
                'title' => $validated['title'] ?? null,
                'faculty_or_ptj' => $validated['faculty_or_ptj'] ?? null,
                'coordinator_name' => $validated['coordinator_name'] ?? null,
                'discipline' => $validated['discipline'] ?? null,
                'justification' => $validated['justification'] ?? null,
                'need_evidence' => $validated['need_evidence'] ?? [],
                'need_evidence_other' => in_array('other', $validated['need_evidence'] ?? [], true) ? ($validated['need_evidence_other'] ?? null) : null,
                'added_value' => $validated['added_value'] ?? null,
                'category_justification' => $validated['category_justification'] ?? null,
                'target_group' => $validated['target_group'] ?? null,
                'delivery_mode' => $validated['delivery_mode'] ?? null,
                'delivery_language' => $validated['delivery_language'] ?? null,
                'proposed_offering_period' => $validated['proposed_offering_period'] ?? null,
                'total_slt' => $validated['total_slt'] ?? null,
            ]);

            $version->credentialDetails()->delete();
            $this->syncCredentialsAndModules($version, $selectedCredentials, $achievementLevel, $validated, $isUmc);

            if ($isSubmitting) {
                $application->update([
                    'status' => 'pending_review',
                ]);
            }
        });

        if ($isSubmitting) {
            if (($validated['proposal_status'] ?? null) === 'revision') {
                $codlAdmins = User::query()
                    ->whereIn('role', ['codl_admin', 'admin'])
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

        $latestVersion = $application->versions()->latest('id')
            ->with(['credentialDetails', 'umcModuleDetail'])->firstOrFail();

        $code = $application->microCredentialType->code;
        $validator = Validator::make($this->formData($latestVersion), $this->rules($code, true, $this->formData($latestVersion)));

        if ($validator->fails()) {
            return redirect()
                ->route('developer.applications.edit', $application)
                ->withErrors($validator);
        }

        $application->update([
            'status' => 'pending_review',
        ]);

        if ($latestVersion && $latestVersion->proposal_status === 'revision') {
            $codlAdmins = User::query()
                ->whereIn('role', ['codl_admin', 'admin'])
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

        $isSubmit = $request->input('submit_action') === 'submit';

        $validated = $request->validate($this->rules($code, $isSubmit, $request->all()));

        if ($isSubmit && in_array('other', $validated['need_evidence'] ?? [], true) && blank($validated['need_evidence_other'] ?? null)) {
            return back()->withErrors(['need_evidence_other' => 'Please describe the other evidence of need.'])->withInput();
        }

        $selectedCredentials = collect($validated['credential_types'] ?? [])
            ->unique()
            ->values();

        if (! $isUmc && $selectedCredentials->isEmpty()) {
            $selectedCredentials = collect(['digital_credential']);
        }

        $achievementLevel = $isUmc
            ? ($validated['credential_achievement_level'] ?? null)
            : 'entire_micro_credential';

        if (! $isSubmit && blank($achievementLevel)) {
            $achievementLevel = $selectedCredentials->contains('certificate') ? 'entire_micro_credential' : 'learning_module';
        }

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

        $versionNumber = $code . ' V1';

        return compact('validated', 'selectedCredentials', 'achievementLevel', 'versionNumber', 'isUmc');
    }

    private function rules(string $code, bool $isSubmit, array $data): array
    {
        $isUmc = $code === 'UMC';
        $required = $isSubmit ? 'required' : 'nullable';
        $allowedCredentialTypes = $isUmc ? ['digital_badge', 'certificate'] : ['digital_credential'];
        $allowedAchievementLevels = $isUmc ? ['learning_module', 'entire_micro_credential'] : ['entire_micro_credential'];

        $material = $isSubmit && ! empty($data['is_material_change']);
        $needs = fn (string $field, string $value) => Rule::requiredIf($isSubmit && in_array($value, (array) ($data[$field] ?? []), true));

        $rules = [
            // Basic Offering Information
            'proposal_status' => [$required, 'in:new,revision'],
            'title' => [$required, 'string', 'max:255'],
            'faculty_or_ptj' => [$required, 'string', 'max:255'],
            'coordinator_name' => [$required, 'string', 'max:255'],
            'discipline' => [$required, 'string', 'max:255'],
            'target_group' => [$required, 'string'],
            'delivery_mode' => [$required, 'in:face_to_face,online,blended,other'],
            'delivery_language' => [$required, 'string', 'max:100'],
            'proposed_offering_period' => [$required, 'string', 'max:100'],
            'total_slt' => [$required, 'numeric', 'gt:0', 'max:999999.99', ...($isSubmit ? [$code === 'MCE' ? 'lt:40' : 'min:40'] : [])],

            // Basis and Justification
            'justification' => [$required, 'string'],
            'need_evidence' => [$required, 'array'],
            'need_evidence.*' => ['string', Rule::in([
                'industry_analysis',
                'participant_feedback',
                'program_requirement',
                'professional_standard',
                'technology_change',
                'other',
            ])],
            'need_evidence_other' => [$needs('need_evidence', 'other'), 'nullable', 'string', 'max:255'],
            'added_value' => [$required, 'string'],

            // Category Justification
            'category_justification' => [$required, 'string'],

            // Credential and Recognition
            'credential_types' => [$required, 'array'],
            'credential_types.*' => ['string', Rule::in($allowedCredentialTypes)],
            'credential_achievement_level' => ['nullable', Rule::in($allowedAchievementLevels)],

            // Document Control and Changes
            'effective_date' => [$required, 'date'],
            'change_summary' => [Rule::requiredIf($isSubmit && ($data['proposal_status'] ?? '') === 'revision'), 'nullable', 'string'],
            'is_material_change' => ['nullable', 'boolean'],
            'affected_components' => [Rule::requiredIf($material), 'nullable', 'array'],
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
            'affected_components_other' => [$needs('affected_components', 'other'), 'nullable', 'string', 'max:255'],
            'follow_up_action' => [Rule::requiredIf($material), 'nullable', Rule::in([
                'internal_review',
                're_approval',
                're_qv',
                'other',
            ])],
            'follow_up_action_other' => [$needs('follow_up_action', 'other'), 'nullable', 'string', 'max:255'],
            'submit_action' => ['nullable', Rule::in(['draft', 'submit'])],
        ];

        // Additional Information for UMC: Modules (UMC only)
        if ($isUmc) {
            $rules = array_merge($rules, [
                'parent_program' => [$required, 'string', 'max:255'],
                'parent_course_code_name' => [$required, 'string', 'max:255'],
                'program_accreditation_status' => [$required, 'string', 'max:255'],
                'parent_course_credit' => [$required, 'numeric', 'gt:0', 'max:99'],
                'parent_course_slt' => [$required, 'numeric', 'gt:0', 'max:999999.99'],
                'unbundling_model' => [$required, 'in:credit_based,topic_based,separate_learning_assessment'],
                'module_count' => [$required, 'integer', 'min:1', 'max:50'],
                'slt_alignment_confirmed' => [$isSubmit ? 'accepted' : 'nullable'],
            ]);
        }

        return $rules;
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
                    'parent_program' => $validated['parent_program'] ?? null,
                    'parent_course_code_name' => $validated['parent_course_code_name'] ?? null,
                    'program_accreditation_status' => $validated['program_accreditation_status'] ?? null,
                    'parent_course_credit' => $validated['parent_course_credit'] ?? null,
                    'parent_course_slt' => $validated['parent_course_slt'] ?? null,
                    'unbundling_model' => $validated['unbundling_model'] ?? null,
                    'module_count' => $validated['module_count'] ?? null,
                    'slt_alignment_confirmed' => (bool) ($validated['slt_alignment_confirmed'] ?? false),
                ]
            );
        }
    }
}