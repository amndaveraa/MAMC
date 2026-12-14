<?php

namespace App\Console\Commands;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\ApplicationVersion;
use App\Models\Assessment;
use App\Models\MicroCredentialModule;
use App\Models\MicroCredentialType;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

#[Signature('mamc:test-database
    {--applications : Test application creation and version management}
    {--learning : Test learning outcomes, content and activities}
    {--assessments : Test assessments and SLT calculations}
    {--modules : Test parent course and module structure}')]
#[Description('Perform MAMC database integrity checks')]
class TestDatabaseIntegrity extends Command
{
    private const EXPECTED_TABLES = [
        'micro_credential_types' => 8,
        'applications' => 7,
        'application_versions' => 24,
        'application_status_histories' => 9,
        'learning_outcomes' => 7,
        'learning_contents' => 8,
        'learning_activities' => 10,
        'assessments' => 12,
        'credential_details' => 6,
        'parent_courses' => 11,
        'micro_credential_modules' => 10,
        'parent_course_outcomes' => 7,
        'parent_course_outcome_learning_outcome' => 4,
        'learning_outcome_micro_credential_module' => 4,
        'learning_content_learning_outcome' => 4,
        'learning_activity_learning_outcome' => 4,
        'assessment_learning_outcome' => 4,
        'academic_technical_reviews' => 11,
        'review_criteria_results' => 9,
        'document_endorsements' => 12,
    ];

    private array $testResults = [];

    public function handle(): int
    {
        $this->info('MAMC Database Integrity Testing');
        $this->newLine();

        if (! app()->environment('local')) {
            $this->error(
                'Testing is restricted to the local environment.'
            );

            return self::FAILURE;
        }

        try {
            $connection = DB::connection();

            $allowedHosts = [
                '127.0.0.1',
                'localhost',
                '::1',
            ];

            $host = $connection->getConfig('host');

            if (
                $connection->getDriverName() !== 'mysql'
                || $connection->getDatabaseName() !== 'mamc'
                || ! in_array($host, $allowedHosts, true)
                || ! empty($connection->getConfig('read'))
                || ! empty($connection->getConfig('write'))
                || ! empty($connection->getConfig('unix_socket'))
            ) {
                $this->error(
                    'Unsafe database connection detected. Testing stopped.'
                );

                $this->warn(
                    'Database integrity testing requires the local MAMC MySQL database.'
                );

                return self::FAILURE;
            }

            $this->info('Local database connection verified.');
            $this->line('Database host: '.$host);
            $this->line(
                'Database name: '.$connection->getDatabaseName()
            );
            $this->newLine();

            if (! $this->verifyBaseline()) {
                return self::FAILURE;
            }

            if ($this->option('applications')) {
                if (! $this->testApplications()) {
                    return self::FAILURE;
                }
            }

            if ($this->option('learning')) {
                if (! $this->testLearningComponents()) {
                    return self::FAILURE;
                }
            }

            if ($this->option('assessments')) {
                if (! $this->testAssessments()) {
                    return self::FAILURE;
                }
            }

            if ($this->option('modules')) {
                if (! $this->testModules()) {
                    return self::FAILURE;
                }
            }

            return self::SUCCESS;

        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    private function verifyBaseline(): bool
    {
        $results = [];
        $passed = 0;
        $failed = 0;
        $totalColumns = 0;
        $totalRecords = 0;

        foreach (self::EXPECTED_TABLES as $table => $expectedColumns) {
            if (! Schema::hasTable($table)) {
                $results[] = [
                    $table,
                    $expectedColumns,
                    0,
                    '-',
                    'MISSING',
                ];

                $failed++;

                continue;
            }

            $actualColumns = count(
                Schema::getColumnListing($table)
            );

            $recordCount = DB::table($table)->count();

            $totalColumns += $actualColumns;
            $totalRecords += $recordCount;

            $isCorrect = $actualColumns === $expectedColumns;

            if ($isCorrect) {
                $passed++;
            } else {
                $failed++;
            }

            $results[] = [
                $table,
                $expectedColumns,
                $actualColumns,
                $recordCount,
                $isCorrect ? 'PASS' : 'FAIL',
            ];
        }

        $this->table(
            [
                'Database Table',
                'Expected Columns',
                'Actual Columns',
                'Records',
                'Status',
            ],
            $results
        );

        $this->newLine();
        $this->info('Database Baseline Summary');

        $this->table(
            ['Component', 'Result'],
            [
                ['Expected Tables', count(self::EXPECTED_TABLES)],
                ['Passed Tables', $passed],
                ['Failed Tables', $failed],
                ['Expected Columns', array_sum(self::EXPECTED_TABLES)],
                ['Actual Columns', $totalColumns],
                ['Application-related Records', $totalRecords],
            ]
        );

        if ($failed > 0) {
            $this->error(
                'Database baseline verification failed.'
            );

            return false;
        }

        $this->info(
            'All database baseline checks passed.'
        );

        return true;
    }

    private function captureRecordCounts(): array
    {
        $counts = [
            'users' => DB::table('users')->count(),
        ];

        foreach (array_keys(self::EXPECTED_TABLES) as $table) {
            $counts[$table] = DB::table($table)->count();
        }

        return $counts;
    }

    private function check(
        string $description,
        bool $condition
    ): void {
        $this->testResults[] = [
            $description,
            $condition ? 'PASS' : 'FAIL',
        ];
    }

    private function recordStatusHistory(
        ApplicationVersion $version,
        User $user,
        ?string $previousStatus,
        string $newStatus,
        string $remarks
    ): ApplicationStatusHistory {
        $history = new ApplicationStatusHistory;

        $history->application_version_id = $version->id;
        $history->changed_by = $user->id;
        $history->previous_status = $previousStatus;
        $history->new_status = $newStatus;
        $history->remarks = $remarks;
        $history->changed_at = now();

        $history->saveOrFail();

        return $history;
    }

    private function testApplications(): bool
    {
        $this->newLine();
        $this->info(
            'Application Creation and Version Management Testing'
        );

        $this->testResults = [];

        $developer = User::where('role', 'developer')
            ->orderBy('id')
            ->firstOrFail();

        $admin = User::where('role', 'admin')
            ->orderBy('id')
            ->firstOrFail();

        $type = MicroCredentialType::where('code', 'UMC')
            ->where('is_active', true)
            ->firstOrFail();

        $this->check(
            'Developer account available',
            $developer->isDeveloper()
        );

        $this->check(
            'CODL Admin account available',
            $admin->isAdmin()
        );

        $this->check(
            'Active UMC category available',
            $type->code === 'UMC' && $type->is_active
        );

        $before = $this->captureRecordCounts();

        $connection = DB::connection();

        if ($connection->transactionLevel() !== 0) {
            throw new RuntimeException(
                'An existing database transaction was detected.'
            );
        }

        $tables = array_merge(
            ['users'],
            array_keys(self::EXPECTED_TABLES)
        );

        foreach ($tables as $table) {
            $engine = DB::table('information_schema.TABLES')
                ->where('TABLE_SCHEMA', $connection->getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->value('ENGINE');

            if (strtoupper((string) $engine) !== 'INNODB') {
                throw new RuntimeException(
                    "Non-transactional or unexpected table engine: {$table}"
                );
            }
        }

        $this->check(
            'All test tables use InnoDB',
            true
        );

        $reference = 'TEST-UMC-'.Str::uuid()->toString();

        $documentNumber = 'TEST-DOC-'.Str::uuid()->toString();

        $connection->beginTransaction();

        $this->info('Database transaction started.');

        try {
            /*
            |--------------------------------------------------------------------------
            | Test 1: Create Application
            |--------------------------------------------------------------------------
            */

            $application = new Application;

            $application->user_id = $developer->id;
            $application->micro_credential_type_id = $type->id;
            $application->application_number = $reference;
            $application->status = 'draft';

            $application->saveOrFail();

            $this->check(
                'Temporary application created',
                $application->exists
                && Application::whereKey($application->id)->exists()
            );

            $this->check(
                'Application ownership is correct',
                $application->user->id === $developer->id
            );

            $this->check(
                'Application category is UMC',
                $application->microCredentialType->code === 'UMC'
            );

            $this->check(
                'Initial application status is draft',
                $application->fresh()->status === 'draft'
            );

            /*
            |--------------------------------------------------------------------------
            | Test 2: Create Initial Application Version
            |--------------------------------------------------------------------------
            */

            $versionOne = new ApplicationVersion;

            $versionOne->application_id = $application->id;
            $versionOne->created_by = $developer->id;
            $versionOne->micro_credential_type_id = $type->id;

            $versionOne->version_number = '1';
            $versionOne->document_number = $documentNumber;
            $versionOne->proposal_status = 'new';

            $versionOne->title =
                'Automotive Diagnostic and Maintenance Fundamentals';

            $versionOne->faculty_or_ptj = 'Test Faculty';

            $versionOne->justification =
                'Temporary application for database integration testing.';

            $versionOne->target_group =
                'Automotive technology learners';

            $versionOne->delivery_mode = 'blended';

            $versionOne->total_slt = 120;

            $versionOne->saveOrFail();

            $this->check(
                'Initial application version created',
                $versionOne->exists
                && ApplicationVersion::whereKey($versionOne->id)->exists()
            );

            $this->check(
                'Initial proposal status is new',
                $versionOne->fresh()->proposal_status === 'new'
            );

            $this->check(
                'Initial document version is UMC V1',
                $versionOne->getDocumentVersionLabel() === 'UMC V1'
            );

            $this->check(
                'Initial version belongs to application',
                $versionOne->application->id === $application->id
            );

            $this->check(
                'Version creator is correct',
                $versionOne->creator->id === $developer->id
            );

            $this->check(
                'Version category is UMC',
                $versionOne->microCredentialType->code === 'UMC'
            );

            $this->check(
                'Stored SLT is 120 hours',
                (float) $versionOne->fresh()->total_slt === 120.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 3: Initial Status History
            |--------------------------------------------------------------------------
            */

            $this->recordStatusHistory(
                $versionOne,
                $developer,
                null,
                'draft',
                'Temporary application created.'
            );

            $versionOne->submitted_at = now();
            $versionOne->saveOrFail();

            $application->status = 'pending_review';
            $application->saveOrFail();

            $this->recordStatusHistory(
                $versionOne,
                $developer,
                'draft',
                'pending_review',
                'Temporary application submitted.'
            );

            $this->check(
                'Application submitted timestamp recorded',
                $versionOne->fresh()->submitted_at !== null
            );

            $this->check(
                'Application status is pending review',
                $application->fresh()->status === 'pending_review'
            );

            $this->check(
                'Initial version has two status records',
                $versionOne->statusHistories()->count() === 2
            );

            /*
            |--------------------------------------------------------------------------
            | Test 4: Simulate Review and Revision Request
            |--------------------------------------------------------------------------
            */

            $application->status = 'under_review';
            $application->saveOrFail();

            $this->recordStatusHistory(
                $versionOne,
                $admin,
                'pending_review',
                'under_review',
                'Temporary academic review started.'
            );

            $application->status = 'revision_required';
            $application->saveOrFail();

            $revisionHistory = $this->recordStatusHistory(
                $versionOne,
                $admin,
                'under_review',
                'revision_required',
                'Temporary revision requested.'
            );

            $this->check(
                'Revision required status recorded',
                $application->fresh()->status === 'revision_required'
            );

            $this->check(
                'Admin recorded the revision request',
                $revisionHistory->changedBy->id === $admin->id
            );

            $this->check(
                'Previous status is preserved',
                $revisionHistory->fresh()->previous_status === 'under_review'
            );

            $this->check(
                'New status is preserved',
                $revisionHistory->fresh()->new_status === 'revision_required'
            );

            $this->check(
                'Initial version has four status records',
                $versionOne->statusHistories()->count() === 4
            );

            $originalVersion = $versionOne->fresh()->getAttributes();

            /*
            |--------------------------------------------------------------------------
            | Test 5: Create Revised Application Version
            |--------------------------------------------------------------------------
            */

            $versionTwo = new ApplicationVersion;

            $versionTwo->application_id = $application->id;
            $versionTwo->created_by = $developer->id;
            $versionTwo->micro_credential_type_id = $type->id;

            $versionTwo->version_number = '1.1';
            $versionTwo->document_number = $documentNumber;
            $versionTwo->proposal_status = 'revision';

            $versionTwo->title =
                'Automotive Diagnostic and Maintenance Fundamentals - Revised';

            $versionTwo->faculty_or_ptj =
                $versionOne->faculty_or_ptj;

            $versionTwo->justification =
                $versionOne->justification;

            $versionTwo->target_group =
                $versionOne->target_group;

            $versionTwo->delivery_mode =
                $versionOne->delivery_mode;

            $versionTwo->total_slt = 120;

            $versionTwo->changed_components =
                'Application title and learning content.';

            $versionTwo->change_reason =
                'Temporary academic review corrections.';

            $versionTwo->change_implications =
                'No change to the proposed total SLT.';

            $versionTwo->saveOrFail();

            $application->status = 'draft';
            $application->saveOrFail();

            $this->recordStatusHistory(
                $versionTwo,
                $developer,
                'revision_required',
                'draft',
                'Temporary revised version created.'
            );

            $this->check(
                'Revised application version created',
                $versionTwo->exists
                && ApplicationVersion::whereKey($versionTwo->id)->exists()
            );

            $this->check(
                'Revised proposal status is revision',
                $versionTwo->fresh()->proposal_status === 'revision'
            );

            $this->check(
                'Revised document version is UMC V1.1',
                $versionTwo->getDocumentVersionLabel() === 'UMC V1.1'
            );

            $this->check(
                'Both versions belong to the same application',
                $versionOne->application_id
                    === $versionTwo->application_id
            );

            $this->check(
                'Both versions retain the document reference',
                $versionOne->document_number
                    === $versionTwo->document_number
            );

            $this->check(
                'Application contains exactly two versions',
                $application->versions()->count() === 2
            );

            $this->check(
                'Original application version remains unchanged',
                $versionOne->fresh()->getAttributes()
                    === $originalVersion
            );

            $this->check(
                'Revision reason is recorded',
                filled($versionTwo->fresh()->change_reason)
            );

            /*
            |--------------------------------------------------------------------------
            | Test 6: Submit Revised Version
            |--------------------------------------------------------------------------
            */

            $versionTwo->submitted_at = now();
            $versionTwo->saveOrFail();

            $application->status = 'pending_review';
            $application->saveOrFail();

            $this->recordStatusHistory(
                $versionTwo,
                $developer,
                'draft',
                'pending_review',
                'Temporary revised version submitted.'
            );

            $this->check(
                'Revised version submitted timestamp recorded',
                $versionTwo->fresh()->submitted_at !== null
            );

            $this->check(
                'Revised application is pending review',
                $application->fresh()->status === 'pending_review'
            );

            $this->check(
                'Revised version has two status records',
                $versionTwo->statusHistories()->count() === 2
            );

            $this->check(
                'Total application status history is six records',
                ApplicationStatusHistory::whereIn(
                    'application_version_id',
                    [$versionOne->id, $versionTwo->id]
                )->count() === 6
            );

            /*
            |--------------------------------------------------------------------------
            | Test 7: Verify Populated Relationships
            |--------------------------------------------------------------------------
            */

            $loadedApplication = Application::with([
                'user',
                'microCredentialType',
                'versions.creator',
                'versions.statusHistories',
            ])->findOrFail($application->id);

            $this->check(
                'Application relationships load successfully',
                $loadedApplication->relationLoaded('user')
                && $loadedApplication->relationLoaded('microCredentialType')
                && $loadedApplication->relationLoaded('versions')
                && $loadedApplication->versions->count() === 2
            );

            $this->check(
                'Nested version relationships load successfully',
                $loadedApplication->versions->every(
                    fn ($version) => $version->relationLoaded('creator')
                        && $version->relationLoaded('statusHistories')
                )
            );

            $this->check(
                'Developer application relationship is correct',
                $developer->applications()
                    ->whereKey($application->id)
                    ->exists()
            );

            $this->check(
                'Developer version relationship is correct',
                $developer->applicationVersions()
                    ->whereIn(
                        'application_versions.id',
                        [$versionOne->id, $versionTwo->id]
                    )->count() === 2
            );

            $this->check(
                'Category application relationship is correct',
                $type->applications()
                    ->whereKey($application->id)
                    ->exists()
            );

            $this->check(
                'Category version relationship is correct',
                $type->applicationVersions()
                    ->whereIn(
                        'application_versions.id',
                        [$versionOne->id, $versionTwo->id]
                    )->count() === 2
            );

            $during = $this->captureRecordCounts();

            $expectedDuring = $before;

            $expectedDuring['applications']++;
            $expectedDuring['application_versions'] += 2;
            $expectedDuring['application_status_histories'] += 6;

            $this->check(
                'Only expected temporary records were inserted',
                $during === $expectedDuring
            );

            $this->newLine();

            $this->table(
                ['Temporary Record', 'Value'],
                [
                    ['Application Number', $reference],
                    ['Category', 'UMC'],
                    ['Initial Version', 'UMC V1'],
                    ['Revised Version', 'UMC V1.1'],
                    ['Application Status', $application->status],
                    ['Application Versions', 2],
                    ['Status History Records', 6],
                ]
            );

        } catch (Throwable $exception) {
            $this->check(
                'Application testing completed without exceptions',
                false
            );

            $this->error($exception->getMessage());

        } finally {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack(0);

                $this->info(
                    'Database transaction rolled back.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Test 8: Verify Rollback
        |--------------------------------------------------------------------------
        */

        $after = $this->captureRecordCounts();

        $this->check(
            'Database transaction closed',
            $connection->transactionLevel() === 0
        );

        $this->check(
            'Temporary application removed',
            ! Application::where(
                'application_number',
                $reference
            )->exists()
        );

        $this->check(
            'Temporary application versions removed',
            ! ApplicationVersion::where(
                'document_number',
                $documentNumber
            )->exists()
        );

        $this->check(
            'All original database record counts preserved',
            $before === $after
        );

        $this->newLine();
        $this->info('Application Testing Results');

        $this->table(
            ['Test Description', 'Status'],
            $this->testResults
        );

        $passed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'PASS'
        ));

        $failed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'FAIL'
        ));

        $this->table(
            ['Component', 'Result'],
            [
                ['Total Tests', count($this->testResults)],
                ['Passed Tests', $passed],
                ['Failed Tests', $failed],
            ]
        );

        if ($failed > 0) {
            $this->error(
                'Application integrity testing failed.'
            );

            return false;
        }

        $this->info(
            'All application integrity checks passed.'
        );

        return true;
    }

    private function testLearningComponents(): bool
    {
        $this->newLine();

        $this->info(
            'Learning Outcomes, Content and Activities Testing'
        );

        $this->testResults = [];

        $developer = User::where('role', 'developer')
            ->orderBy('id')
            ->firstOrFail();

        $type = MicroCredentialType::where('code', 'UMC')
            ->where('is_active', true)
            ->firstOrFail();

        $this->check(
            'Developer account available',
            $developer->isDeveloper()
        );

        $this->check(
            'Active UMC category available',
            $type->code === 'UMC' && $type->is_active
        );

        $before = $this->captureRecordCounts();

        $connection = DB::connection();

        if ($connection->transactionLevel() !== 0) {
            throw new RuntimeException(
                'An existing database transaction was detected.'
            );
        }

        $tables = array_merge(
            ['users'],
            array_keys(self::EXPECTED_TABLES)
        );

        foreach ($tables as $table) {
            $engine = DB::table('information_schema.TABLES')
                ->where(
                    'TABLE_SCHEMA',
                    $connection->getDatabaseName()
                )
                ->where('TABLE_NAME', $table)
                ->value('ENGINE');

            if (strtoupper((string) $engine) !== 'INNODB') {
                throw new RuntimeException(
                    "Unexpected table engine: {$table}"
                );
            }
        }

        $this->check(
            'All test tables use InnoDB',
            true
        );

        $reference = 'TEST-UMC-'.Str::uuid()->toString();

        $documentNumber = 'TEST-DOC-'.Str::uuid()->toString();

        $connection->beginTransaction();

        $this->info('Database transaction started.');

        try {
            /*
            |--------------------------------------------------------------------------
            | Test 1: Create Temporary Application
            |--------------------------------------------------------------------------
            */

            $application = new Application;

            $application->user_id = $developer->id;
            $application->micro_credential_type_id = $type->id;
            $application->application_number = $reference;
            $application->status = 'draft';

            $application->saveOrFail();

            $this->check(
                'Temporary application created',
                $application->exists
            );

            /*
            |--------------------------------------------------------------------------
            | Test 2: Create Application Version
            |--------------------------------------------------------------------------
            */

            $version = new ApplicationVersion;

            $version->application_id = $application->id;
            $version->created_by = $developer->id;
            $version->micro_credential_type_id = $type->id;

            $version->version_number = '1';
            $version->document_number = $documentNumber;
            $version->proposal_status = 'new';

            $version->title =
                'Automotive Diagnostic and Maintenance Fundamentals';

            $version->faculty_or_ptj = 'Test Faculty';

            $version->justification =
                'Temporary learning component integration testing.';

            $version->target_group =
                'Automotive technology learners';

            $version->delivery_mode = 'blended';

            $version->total_slt = 120;

            $version->saveOrFail();

            $this->check(
                'Temporary application version created',
                $version->exists
            );

            $this->check(
                'Document version label is UMC V1',
                $version->getDocumentVersionLabel() === 'UMC V1'
            );

            /*
            |--------------------------------------------------------------------------
            | Test 3: Create Learning Outcomes
            |--------------------------------------------------------------------------
            */

            $outcomeData = [
                [
                    'outcome_code' => 'LO1',
                    'description' => 'Explain fundamental automotive systems and components.',
                    'sort_order' => 1,
                ],
                [
                    'outcome_code' => 'LO2',
                    'description' => 'Apply appropriate vehicle diagnostic techniques.',
                    'sort_order' => 2,
                ],
                [
                    'outcome_code' => 'LO3',
                    'description' => 'Demonstrate preventive vehicle maintenance procedures.',
                    'sort_order' => 3,
                ],
            ];

            foreach ($outcomeData as $data) {
                $version->learningOutcomes()->create($data);
            }

            $this->check(
                'Three learning outcomes created',
                $version->learningOutcomes()->count() === 3
            );

            $this->check(
                'Learning outcome codes are correct',
                $version->learningOutcomes()
                    ->orderBy('sort_order')
                    ->pluck('outcome_code')
                    ->all() === ['LO1', 'LO2', 'LO3']
            );

            $this->check(
                'Learning outcome sorting is correct',
                $version->learningOutcomes()
                    ->orderBy('sort_order')
                    ->pluck('sort_order')
                    ->all() === [1, 2, 3]
            );

            $this->check(
                'Learning outcomes belong to application version',
                $version->learningOutcomes()
                    ->get()
                    ->every(
                        fn ($outcome) => $outcome->applicationVersion->id
                                === $version->id
                    )
            );

            /*
            |--------------------------------------------------------------------------
            | Test 4: Create Learning Contents
            |--------------------------------------------------------------------------
            */

            $contentData = [
                [
                    'topic' => 'Automotive Systems Fundamentals',
                    'description' => 'Introduction to automotive systems and components.',
                    'sort_order' => 1,
                ],
                [
                    'topic' => 'Vehicle Diagnostic Techniques',
                    'description' => 'Fundamental vehicle diagnostic principles and procedures.',
                    'sort_order' => 2,
                ],
                [
                    'topic' => 'Preventive Maintenance Practices',
                    'description' => 'Routine inspection and preventive maintenance procedures.',
                    'sort_order' => 3,
                ],
            ];

            $contents = [];

            foreach ($contentData as $data) {
                $contents[] = $version
                    ->learningContents()
                    ->create($data);
            }

            $this->check(
                'Three learning contents created',
                $version->learningContents()->count() === 3
            );

            $this->check(
                'Learning content sorting is correct',
                $version->learningContents()
                    ->orderBy('sort_order')
                    ->pluck('sort_order')
                    ->all() === [1, 2, 3]
            );

            $this->check(
                'Learning contents belong to application version',
                $version->learningContents()
                    ->get()
                    ->every(
                        fn ($content) => $content->applicationVersion->id
                                === $version->id
                    )
            );

            /*
            |--------------------------------------------------------------------------
            | Test 5: Create Learning Activities
            |--------------------------------------------------------------------------
            */

            $activityData = [
                [
                    [
                        'activity_name' => 'Automotive Systems Lecture',
                        'activity_type' => 'lecture',
                        'description' => 'Introduction to automotive systems.',
                        'delivery_mode' => 'face_to_face',
                        'slt_hours' => 10,
                        'sort_order' => 1,
                    ],
                    [
                        'activity_name' => 'Automotive Systems Self-Study',
                        'activity_type' => 'self_directed',
                        'description' => 'Independent study of automotive components.',
                        'delivery_mode' => 'online_asynchronous',
                        'slt_hours' => 25,
                        'sort_order' => 2,
                    ],
                ],
                [
                    [
                        'activity_name' => 'Diagnostic Techniques Tutorial',
                        'activity_type' => 'tutorial',
                        'description' => 'Guided diagnostic problem-solving.',
                        'delivery_mode' => 'online_synchronous',
                        'slt_hours' => 10,
                        'sort_order' => 1,
                    ],
                    [
                        'activity_name' => 'Vehicle Diagnostic Practical',
                        'activity_type' => 'practical',
                        'description' => 'Practical vehicle diagnostic exercises.',
                        'delivery_mode' => 'face_to_face',
                        'slt_hours' => 15,
                        'sort_order' => 2,
                    ],
                ],
                [
                    [
                        'activity_name' => 'Maintenance Procedures Discussion',
                        'activity_type' => 'discussion',
                        'description' => 'Discussion of preventive maintenance practices.',
                        'delivery_mode' => 'online_synchronous',
                        'slt_hours' => 10,
                        'sort_order' => 1,
                    ],
                    [
                        'activity_name' => 'Preventive Maintenance Practical',
                        'activity_type' => 'practical',
                        'description' => 'Hands-on preventive maintenance exercises.',
                        'delivery_mode' => 'face_to_face',
                        'slt_hours' => 20,
                        'sort_order' => 2,
                    ],
                ],
            ];

            foreach ($contents as $index => $content) {
                foreach ($activityData[$index] as $data) {
                    $content->learningActivities()->create($data);
                }
            }

            $this->check(
                'Six learning activities created',
                $version->learningActivities()->count() === 6
            );

            $this->check(
                'First content has two activities',
                $contents[0]->learningActivities()->count() === 2
            );

            $this->check(
                'Second content has two activities',
                $contents[1]->learningActivities()->count() === 2
            );

            $this->check(
                'Third content has two activities',
                $contents[2]->learningActivities()->count() === 2
            );

            foreach ($contents as $index => $content) {
                $this->check(
                    'Activity sorting for content '.($index + 1),
                    $content->learningActivities()
                        ->orderBy('sort_order')
                        ->pluck('sort_order')
                        ->all() === [1, 2]
                );
            }

            $this->check(
                'Activities belong to correct learning contents',
                collect($contents)->every(
                    fn ($content) => $content->learningActivities()
                        ->get()
                        ->every(
                            fn ($activity) => $activity->learningContent->id
                                    === $content->id
                        )
                )
            );

            /*
            |--------------------------------------------------------------------------
            | Test 6: Verify Activity Types and Delivery Modes
            |--------------------------------------------------------------------------
            */

            $this->check(
                'Lecture activity recorded',
                $version->learningActivities()
                    ->where('activity_type', 'lecture')
                    ->count() === 1
            );

            $this->check(
                'Self-directed learning activity recorded',
                $version->learningActivities()
                    ->where('activity_type', 'self_directed')
                    ->count() === 1
            );

            $this->check(
                'Tutorial activity recorded',
                $version->learningActivities()
                    ->where('activity_type', 'tutorial')
                    ->count() === 1
            );

            $this->check(
                'Discussion activity recorded',
                $version->learningActivities()
                    ->where('activity_type', 'discussion')
                    ->count() === 1
            );

            $this->check(
                'Two practical activities recorded',
                $version->learningActivities()
                    ->where('activity_type', 'practical')
                    ->count() === 2
            );

            $this->check(
                'Three face-to-face activities recorded',
                $version->learningActivities()
                    ->where('delivery_mode', 'face_to_face')
                    ->count() === 3
            );

            $this->check(
                'Two online synchronous activities recorded',
                $version->learningActivities()
                    ->where('delivery_mode', 'online_synchronous')
                    ->count() === 2
            );

            $this->check(
                'One online asynchronous activity recorded',
                $version->learningActivities()
                    ->where('delivery_mode', 'online_asynchronous')
                    ->count() === 1
            );

            /*
            |--------------------------------------------------------------------------
            | Test 7: Verify SLT Calculations
            |--------------------------------------------------------------------------
            */

            $contentOneSlt = (float) $contents[0]
                ->learningActivities()
                ->sum('slt_hours');

            $contentTwoSlt = (float) $contents[1]
                ->learningActivities()
                ->sum('slt_hours');

            $contentThreeSlt = (float) $contents[2]
                ->learningActivities()
                ->sum('slt_hours');

            $this->check(
                'First learning content SLT is 35 hours',
                $contentOneSlt === 35.0
            );

            $this->check(
                'Second learning content SLT is 25 hours',
                $contentTwoSlt === 25.0
            );

            $this->check(
                'Third learning content SLT is 30 hours',
                $contentThreeSlt === 30.0
            );

            $this->check(
                'Total learning activity SLT is 90 hours',
                $version->calculateLearningActivitySlt() === 90.0
            );

            $this->check(
                'Assessment SLT is currently zero',
                $version->calculateAssessmentSlt() === 0.0
            );

            $this->check(
                'Current calculated total SLT is 90 hours',
                $version->calculateTotalSlt() === 90.0
            );

            $this->check(
                'Proposed total SLT remains 120 hours',
                (float) $version->fresh()->total_slt === 120.0
            );

            $this->check(
                'Remaining SLT allocation is 30 hours',
                (
                    (float) $version->fresh()->total_slt
                    - $version->calculateTotalSlt()
                ) === 30.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 8: Verify Eager Loading
            |--------------------------------------------------------------------------
            */

            $loadedVersion = ApplicationVersion::with([
                'learningOutcomes',
                'learningContents.learningActivities',
                'learningActivities',
            ])->findOrFail($version->id);

            $this->check(
                'Learning outcome relationship loads successfully',
                $loadedVersion->relationLoaded('learningOutcomes')
                && $loadedVersion->learningOutcomes->count() === 3
            );

            $this->check(
                'Learning content relationship loads successfully',
                $loadedVersion->relationLoaded('learningContents')
                && $loadedVersion->learningContents->count() === 3
            );

            $this->check(
                'Nested learning activities load successfully',
                $loadedVersion->learningContents->every(
                    fn ($content) => $content->relationLoaded('learningActivities')
                        && $content->learningActivities->count() === 2
                )
            );

            $this->check(
                'HasManyThrough learning activities load successfully',
                $loadedVersion->relationLoaded('learningActivities')
                && $loadedVersion->learningActivities->count() === 6
            );

            /*
            |--------------------------------------------------------------------------
            | Test 9: Verify Temporary Record Counts
            |--------------------------------------------------------------------------
            */

            $during = $this->captureRecordCounts();

            $expectedDuring = $before;

            $expectedDuring['applications']++;
            $expectedDuring['application_versions']++;
            $expectedDuring['learning_outcomes'] += 3;
            $expectedDuring['learning_contents'] += 3;
            $expectedDuring['learning_activities'] += 6;

            $this->check(
                'Only expected temporary records were inserted',
                $during === $expectedDuring
            );

            $this->newLine();

            $this->info('Temporary Learning Component Summary');

            $this->table(
                ['Component', 'Value'],
                [
                    ['Application Number', $reference],
                    ['Document Version', 'UMC V1'],
                    ['Learning Outcomes', 3],
                    ['Learning Contents', 3],
                    ['Learning Activities', 6],
                    ['Learning Content 1 SLT', $contentOneSlt],
                    ['Learning Content 2 SLT', $contentTwoSlt],
                    ['Learning Content 3 SLT', $contentThreeSlt],
                    [
                        'Learning Activity SLT',
                        $version->calculateLearningActivitySlt(),
                    ],
                    [
                        'Assessment SLT',
                        $version->calculateAssessmentSlt(),
                    ],
                    [
                        'Calculated Total SLT',
                        $version->calculateTotalSlt(),
                    ],
                    ['Proposed Total SLT', 120],
                    ['Remaining SLT', 30],
                ]
            );

        } catch (Throwable $exception) {
            $this->check(
                'Learning component testing completed without exceptions',
                false
            );

            $this->error($exception->getMessage());

        } finally {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack(0);

                $this->info(
                    'Database transaction rolled back.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Test 10: Verify Transaction Rollback
        |--------------------------------------------------------------------------
        */

        $after = $this->captureRecordCounts();

        $this->check(
            'Database transaction closed',
            $connection->transactionLevel() === 0
        );

        $this->check(
            'Temporary application removed',
            ! Application::where(
                'application_number',
                $reference
            )->exists()
        );

        $this->check(
            'Temporary application version removed',
            ! ApplicationVersion::where(
                'document_number',
                $documentNumber
            )->exists()
        );

        $this->check(
            'Original learning outcome count preserved',
            $before['learning_outcomes']
                === $after['learning_outcomes']
        );

        $this->check(
            'Original learning content count preserved',
            $before['learning_contents']
                === $after['learning_contents']
        );

        $this->check(
            'Original learning activity count preserved',
            $before['learning_activities']
                === $after['learning_activities']
        );

        $this->check(
            'All original database record counts preserved',
            $before === $after
        );

        $this->newLine();

        $this->info('Learning Component Testing Results');

        $this->table(
            ['Test Description', 'Status'],
            $this->testResults
        );

        $passed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'PASS'
        ));

        $failed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'FAIL'
        ));

        $this->table(
            ['Component', 'Result'],
            [
                ['Total Tests', count($this->testResults)],
                ['Passed Tests', $passed],
                ['Failed Tests', $failed],
            ]
        );

        if ($failed > 0) {
            $this->error(
                'Learning component integrity testing failed.'
            );

            return false;
        }

        $this->info(
            'All learning component integrity checks passed.'
        );

        return true;
    }

    private function testAssessments(): bool
    {
        $this->newLine();

        $this->info(
            'Assessment and SLT Calculations Testing'
        );

        $this->testResults = [];

        $developer = User::where('role', 'developer')
            ->orderBy('id')
            ->firstOrFail();

        $type = MicroCredentialType::where('code', 'UMC')
            ->where('is_active', true)
            ->firstOrFail();

        $this->check(
            'Developer account available',
            $developer->isDeveloper()
        );

        $this->check(
            'Active UMC category available',
            $type->code === 'UMC' && $type->is_active
        );

        $before = $this->captureRecordCounts();

        $connection = DB::connection();

        if ($connection->transactionLevel() !== 0) {
            throw new RuntimeException(
                'An existing database transaction was detected.'
            );
        }

        $tables = array_merge(
            ['users'],
            array_keys(self::EXPECTED_TABLES)
        );

        foreach ($tables as $table) {
            $engine = DB::table('information_schema.TABLES')
                ->where(
                    'TABLE_SCHEMA',
                    $connection->getDatabaseName()
                )
                ->where('TABLE_NAME', $table)
                ->value('ENGINE');

            if (strtoupper((string) $engine) !== 'INNODB') {
                throw new RuntimeException(
                    "Unexpected table engine: {$table}"
                );
            }
        }

        $this->check(
            'All test tables use InnoDB',
            true
        );

        $reference = 'TEST-UMC-'.Str::uuid()->toString();

        $documentNumber = 'TEST-DOC-'.Str::uuid()->toString();

        $connection->beginTransaction();

        $this->info('Database transaction started.');

        try {
            /*
            |--------------------------------------------------------------------------
            | Test 1: Create Temporary Application
            |--------------------------------------------------------------------------
            */

            $application = new Application;

            $application->user_id = $developer->id;
            $application->micro_credential_type_id = $type->id;
            $application->application_number = $reference;
            $application->status = 'draft';

            $application->saveOrFail();

            $this->check(
                'Temporary application created',
                $application->exists
            );

            /*
            |--------------------------------------------------------------------------
            | Test 2: Create Application Version
            |--------------------------------------------------------------------------
            */

            $version = new ApplicationVersion;

            $version->application_id = $application->id;
            $version->created_by = $developer->id;
            $version->micro_credential_type_id = $type->id;

            $version->version_number = '1';
            $version->document_number = $documentNumber;
            $version->proposal_status = 'new';

            $version->title =
                'Automotive Diagnostic and Maintenance Fundamentals';

            $version->faculty_or_ptj = 'Test Faculty';

            $version->justification =
                'Temporary assessment and SLT integration testing.';

            $version->target_group =
                'Automotive technology learners';

            $version->delivery_mode = 'blended';
            $version->total_slt = 120;

            $version->saveOrFail();

            $this->check(
                'Temporary application version created',
                $version->exists
            );

            $this->check(
                'Document version label is UMC V1',
                $version->getDocumentVersionLabel() === 'UMC V1'
            );

            /*
            |--------------------------------------------------------------------------
            | Test 3: Create Learning Outcomes
            |--------------------------------------------------------------------------
            */

            $outcomeData = [
                [
                    'outcome_code' => 'LO1',
                    'description' => 'Explain fundamental automotive systems and components.',
                    'sort_order' => 1,
                ],
                [
                    'outcome_code' => 'LO2',
                    'description' => 'Apply appropriate vehicle diagnostic techniques.',
                    'sort_order' => 2,
                ],
                [
                    'outcome_code' => 'LO3',
                    'description' => 'Demonstrate preventive vehicle maintenance procedures.',
                    'sort_order' => 3,
                ],
            ];

            foreach ($outcomeData as $data) {
                $version->learningOutcomes()->create($data);
            }

            $this->check(
                'Three learning outcomes created',
                $version->learningOutcomes()->count() === 3
            );

            /*
            |--------------------------------------------------------------------------
            | Test 4: Create Learning Contents and Activities
            |--------------------------------------------------------------------------
            */

            $learningData = [
                [
                    'topic' => 'Automotive Systems Fundamentals',
                    'description' => 'Introduction to automotive systems.',
                    'activities' => [
                        [
                            'activity_name' => 'Automotive Systems Lecture',
                            'activity_type' => 'lecture',
                            'delivery_mode' => 'face_to_face',
                            'slt_hours' => 10,
                        ],
                        [
                            'activity_name' => 'Automotive Systems Self-Study',
                            'activity_type' => 'self_directed',
                            'delivery_mode' => 'online_asynchronous',
                            'slt_hours' => 25,
                        ],
                    ],
                ],
                [
                    'topic' => 'Vehicle Diagnostic Techniques',
                    'description' => 'Vehicle diagnostic principles and procedures.',
                    'activities' => [
                        [
                            'activity_name' => 'Diagnostic Techniques Tutorial',
                            'activity_type' => 'tutorial',
                            'delivery_mode' => 'online_synchronous',
                            'slt_hours' => 10,
                        ],
                        [
                            'activity_name' => 'Vehicle Diagnostic Practical',
                            'activity_type' => 'practical',
                            'delivery_mode' => 'face_to_face',
                            'slt_hours' => 15,
                        ],
                    ],
                ],
                [
                    'topic' => 'Preventive Maintenance Practices',
                    'description' => 'Routine inspection and maintenance procedures.',
                    'activities' => [
                        [
                            'activity_name' => 'Maintenance Procedures Discussion',
                            'activity_type' => 'discussion',
                            'delivery_mode' => 'online_synchronous',
                            'slt_hours' => 10,
                        ],
                        [
                            'activity_name' => 'Preventive Maintenance Practical',
                            'activity_type' => 'practical',
                            'delivery_mode' => 'face_to_face',
                            'slt_hours' => 20,
                        ],
                    ],
                ],
            ];

            foreach ($learningData as $index => $data) {
                $content = $version->learningContents()->create([
                    'topic' => $data['topic'],
                    'description' => $data['description'],
                    'sort_order' => $index + 1,
                ]);

                foreach (
                    $data['activities'] as $activityIndex => $activity
                ) {
                    $content->learningActivities()->create([
                        ...$activity,
                        'description' => 'Temporary learning activity for SLT testing.',
                        'sort_order' => $activityIndex + 1,
                    ]);
                }
            }

            $this->check(
                'Three learning contents created',
                $version->learningContents()->count() === 3
            );

            $this->check(
                'Six learning activities created',
                $version->learningActivities()->count() === 6
            );

            $this->check(
                'Learning activity SLT is 90 hours',
                $version->calculateLearningActivitySlt() === 90.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 5: Verify Initial Assessment State
            |--------------------------------------------------------------------------
            */

            $this->check(
                'No assessment records initially exist',
                $version->assessments()->count() === 0
            );

            $this->check(
                'Initial assessment SLT is zero',
                $version->calculateAssessmentSlt() === 0.0
            );

            $this->check(
                'Initial assessment weightage is zero',
                $version->calculateTotalWeightage() === 0.0
            );

            $this->check(
                'Initial calculated total SLT is 90 hours',
                $version->calculateTotalSlt() === 90.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 6: Create Assessment Records
            |--------------------------------------------------------------------------
            */

            $assessmentData = [
                [
                    'assessment_name' => 'Knowledge Quiz',
                    'assessment_type' => 'quiz',
                    'description' => 'Assess understanding of automotive systems.',
                    'weightage' => 20,
                    'passing_criteria' => 'Achieve at least 50 percent of the quiz marks.',
                    'slt_hours' => 5,
                    'sort_order' => 1,
                ],
                [
                    'assessment_name' => 'Practical Diagnostic Assessment',
                    'assessment_type' => 'practical',
                    'description' => 'Demonstrate vehicle diagnostic competency.',
                    'weightage' => 40,
                    'passing_criteria' => 'Achieve at least 50 percent of the practical marks and satisfy mandatory safety criteria.',
                    'slt_hours' => 15,
                    'sort_order' => 2,
                ],
                [
                    'assessment_name' => 'Maintenance Project',
                    'assessment_type' => 'project',
                    'description' => 'Complete a preventive maintenance project.',
                    'weightage' => 40,
                    'passing_criteria' => 'Achieve at least 50 percent of the project marks.',
                    'slt_hours' => 10,
                    'sort_order' => 3,
                ],
            ];

            $assessments = [];

            foreach ($assessmentData as $data) {
                $assessments[] = $version
                    ->assessments()
                    ->create($data);
            }

            $this->check(
                'Three assessment records created',
                $version->assessments()->count() === 3
            );

            $this->check(
                'Knowledge Quiz assessment created',
                $assessments[0]->fresh()->assessment_name
                    === 'Knowledge Quiz'
            );

            $this->check(
                'Practical Diagnostic Assessment created',
                $assessments[1]->fresh()->assessment_name
                    === 'Practical Diagnostic Assessment'
            );

            $this->check(
                'Maintenance Project assessment created',
                $assessments[2]->fresh()->assessment_name
                    === 'Maintenance Project'
            );

            /*
            |--------------------------------------------------------------------------
            | Test 7: Verify Assessment Types and Details
            |--------------------------------------------------------------------------
            */

            $this->check(
                'Quiz assessment type recorded',
                $version->assessments()
                    ->where('assessment_type', 'quiz')
                    ->count() === 1
            );

            $this->check(
                'Practical assessment type recorded',
                $version->assessments()
                    ->where('assessment_type', 'practical')
                    ->count() === 1
            );

            $this->check(
                'Project assessment type recorded',
                $version->assessments()
                    ->where('assessment_type', 'project')
                    ->count() === 1
            );

            $this->check(
                'All assessment descriptions recorded',
                $version->assessments()
                    ->get()
                    ->every(
                        fn ($assessment) => filled($assessment->description)
                    )
            );

            $this->check(
                'All assessment passing criteria recorded',
                $version->assessments()
                    ->get()
                    ->every(
                        fn ($assessment) => filled($assessment->passing_criteria)
                    )
            );

            $this->check(
                'Assessment sorting is correct',
                $version->assessments()
                    ->orderBy('sort_order')
                    ->pluck('sort_order')
                    ->all() === [1, 2, 3]
            );

            $this->check(
                'Assessment names follow the correct order',
                $version->assessments()
                    ->orderBy('sort_order')
                    ->pluck('assessment_name')
                    ->all() === [
                        'Knowledge Quiz',
                        'Practical Diagnostic Assessment',
                        'Maintenance Project',
                    ]
            );

            /*
            |--------------------------------------------------------------------------
            | Test 8: Verify Assessment Weightage
            |--------------------------------------------------------------------------
            */

            $this->check(
                'Knowledge Quiz weightage is 20 percent',
                (float) $assessments[0]->fresh()->weightage
                    === 20.0
            );

            $this->check(
                'Practical assessment weightage is 40 percent',
                (float) $assessments[1]->fresh()->weightage
                    === 40.0
            );

            $this->check(
                'Maintenance Project weightage is 40 percent',
                (float) $assessments[2]->fresh()->weightage
                    === 40.0
            );

            $this->check(
                'All assessment weightages are within valid range',
                $version->assessments()
                    ->get()
                    ->every(
                        fn ($assessment) => $assessment->weightage !== null
                            && (float) $assessment->weightage >= 0
                            && (float) $assessment->weightage <= 100
                    )
            );

            $this->check(
                'Total assessment weightage is 100 percent',
                $version->calculateTotalWeightage() === 100.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 9: Verify Assessment SLT
            |--------------------------------------------------------------------------
            */

            $this->check(
                'Knowledge Quiz SLT is 5 hours',
                (float) $assessments[0]->fresh()->slt_hours
                    === 5.0
            );

            $this->check(
                'Practical assessment SLT is 15 hours',
                (float) $assessments[1]->fresh()->slt_hours
                    === 15.0
            );

            $this->check(
                'Maintenance Project SLT is 10 hours',
                (float) $assessments[2]->fresh()->slt_hours
                    === 10.0
            );

            $this->check(
                'Total assessment SLT is 30 hours',
                $version->calculateAssessmentSlt() === 30.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 10: Verify Combined SLT
            |--------------------------------------------------------------------------
            */

            $this->check(
                'Learning activity SLT remains 90 hours',
                $version->calculateLearningActivitySlt() === 90.0
            );

            $this->check(
                'Combined total SLT is 120 hours',
                $version->calculateTotalSlt() === 120.0
            );

            $this->check(
                'Proposed total SLT is 120 hours',
                (float) $version->fresh()->total_slt === 120.0
            );

            $this->check(
                'Calculated SLT matches proposed SLT',
                $version->calculateTotalSlt()
                    === (float) $version->fresh()->total_slt
            );

            $this->check(
                'Remaining SLT allocation is zero',
                (
                    (float) $version->fresh()->total_slt
                    - $version->calculateTotalSlt()
                ) === 0.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 11: Verify Populated Relationships
            |--------------------------------------------------------------------------
            */

            $this->check(
                'All assessments belong to the application version',
                $version->assessments()
                    ->get()
                    ->every(
                        fn ($assessment) => $assessment->applicationVersion->id
                                === $version->id
                    )
            );

            $loadedVersion = ApplicationVersion::with([
                'assessments',
                'learningOutcomes',
                'learningContents.learningActivities',
                'learningActivities',
            ])->findOrFail($version->id);

            $this->check(
                'Assessment relationship loads successfully',
                $loadedVersion->relationLoaded('assessments')
                && $loadedVersion->assessments->count() === 3
            );

            $this->check(
                'Learning activities and assessments load together',
                $loadedVersion->relationLoaded('learningActivities')
                && $loadedVersion->relationLoaded('assessments')
                && $loadedVersion->learningActivities->count() === 6
                && $loadedVersion->assessments->count() === 3
            );

            $loadedAssessment = Assessment::with(
                'applicationVersion'
            )->findOrFail($assessments[0]->id);

            $this->check(
                'Inverse assessment relationship loads successfully',
                $loadedAssessment->relationLoaded(
                    'applicationVersion'
                )
                && $loadedAssessment->applicationVersion->id
                    === $version->id
            );

            /*
            |--------------------------------------------------------------------------
            | Test 12: Verify Calculation Recalculation
            |--------------------------------------------------------------------------
            */

            $assessments[0]->weightage = 25;
            $assessments[0]->saveOrFail();

            $this->check(
                'Weightage calculation detects 105 percent',
                $version->calculateTotalWeightage() === 105.0
            );

            $assessments[0]->weightage = 15;
            $assessments[0]->saveOrFail();

            $this->check(
                'Weightage calculation detects 95 percent',
                $version->calculateTotalWeightage() === 95.0
            );

            $assessments[0]->weightage = 20;
            $assessments[0]->saveOrFail();

            $this->check(
                'Weightage restored to 100 percent',
                $version->calculateTotalWeightage() === 100.0
            );

            $assessments[0]->slt_hours = 6;
            $assessments[0]->saveOrFail();

            $this->check(
                'Assessment SLT recalculates to 31 hours',
                $version->calculateAssessmentSlt() === 31.0
            );

            $this->check(
                'Combined SLT recalculates to 121 hours',
                $version->calculateTotalSlt() === 121.0
            );

            $this->check(
                'SLT mismatch is detectable',
                $version->calculateTotalSlt()
                    !== (float) $version->fresh()->total_slt
            );

            $assessments[0]->slt_hours = 5;
            $assessments[0]->saveOrFail();

            $this->check(
                'Assessment SLT restored to 30 hours',
                $version->calculateAssessmentSlt() === 30.0
            );

            $this->check(
                'Combined SLT restored to 120 hours',
                $version->calculateTotalSlt() === 120.0
            );

            /*
            |--------------------------------------------------------------------------
            | Test 13: Verify Temporary Record Counts
            |--------------------------------------------------------------------------
            */

            $during = $this->captureRecordCounts();

            $expectedDuring = $before;

            $expectedDuring['applications']++;
            $expectedDuring['application_versions']++;
            $expectedDuring['learning_outcomes'] += 3;
            $expectedDuring['learning_contents'] += 3;
            $expectedDuring['learning_activities'] += 6;
            $expectedDuring['assessments'] += 3;

            $this->check(
                'Only expected temporary records were inserted',
                $during === $expectedDuring
            );

            /*
            |--------------------------------------------------------------------------
            | Display Assessment Summary
            |--------------------------------------------------------------------------
            */

            $this->newLine();

            $this->info('Temporary Assessment Summary');

            $assessmentRows = $version->assessments()
                ->orderBy('sort_order')
                ->get()
                ->map(
                    fn ($assessment) => [
                        $assessment->assessment_name,
                        $assessment->assessment_type,
                        $assessment->weightage,
                        $assessment->slt_hours,
                    ]
                )
                ->all();

            $this->table(
                [
                    'Assessment',
                    'Type',
                    'Weightage (%)',
                    'SLT (Hours)',
                ],
                $assessmentRows
            );

            $this->info('Student Learning Time Summary');

            $this->table(
                ['Component', 'Value'],
                [
                    ['Application Number', $reference],
                    ['Document Version', 'UMC V1'],
                    ['Learning Outcomes', 3],
                    ['Learning Contents', 3],
                    ['Learning Activities', 6],
                    ['Assessments', 3],
                    [
                        'Total Assessment Weightage',
                        $version->calculateTotalWeightage(),
                    ],
                    [
                        'Learning Activity SLT',
                        $version->calculateLearningActivitySlt(),
                    ],
                    [
                        'Assessment SLT',
                        $version->calculateAssessmentSlt(),
                    ],
                    [
                        'Calculated Total SLT',
                        $version->calculateTotalSlt(),
                    ],
                    [
                        'Proposed Total SLT',
                        $version->fresh()->total_slt,
                    ],
                    [
                        'Remaining SLT',
                        (float) $version->fresh()->total_slt
                            - $version->calculateTotalSlt(),
                    ],
                ]
            );

        } catch (Throwable $exception) {
            $this->check(
                'Assessment testing completed without exceptions',
                false
            );

            $this->error($exception->getMessage());

        } finally {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack(0);

                $this->info(
                    'Database transaction rolled back.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Test 14: Verify Transaction Rollback
        |--------------------------------------------------------------------------
        */

        $after = $this->captureRecordCounts();

        $this->check(
            'Database transaction closed',
            $connection->transactionLevel() === 0
        );

        $this->check(
            'Temporary application removed',
            ! Application::where(
                'application_number',
                $reference
            )->exists()
        );

        $this->check(
            'Temporary application version removed',
            ! ApplicationVersion::where(
                'document_number',
                $documentNumber
            )->exists()
        );

        $this->check(
            'Original assessment count preserved',
            $before['assessments'] === $after['assessments']
        );

        $this->check(
            'Original learning outcome count preserved',
            $before['learning_outcomes']
                === $after['learning_outcomes']
        );

        $this->check(
            'Original learning content count preserved',
            $before['learning_contents']
                === $after['learning_contents']
        );

        $this->check(
            'Original learning activity count preserved',
            $before['learning_activities']
                === $after['learning_activities']
        );

        $this->check(
            'All original database record counts preserved',
            $before === $after
        );

        $this->newLine();

        $this->info('Assessment and SLT Testing Results');

        $this->table(
            ['Test Description', 'Status'],
            $this->testResults
        );

        $passed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'PASS'
        ));

        $failed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'FAIL'
        ));

        $this->table(
            ['Component', 'Result'],
            [
                ['Total Tests', count($this->testResults)],
                ['Passed Tests', $passed],
                ['Failed Tests', $failed],
            ]
        );

        if ($failed > 0) {
            $this->error(
                'Assessment and SLT integrity testing failed.'
            );

            return false;
        }

        $this->info(
            'All assessment and SLT integrity checks passed.'
        );

        return true;
    }

    private function testModules(): bool
    {
        $this->newLine();

        $this->info(
            'Parent Course and Module Structure Testing'
        );

        $this->testResults = [];

        $developer = User::where('role', 'developer')
            ->orderBy('id')
            ->firstOrFail();

        $type = MicroCredentialType::where('code', 'UMC')
            ->where('is_active', true)
            ->firstOrFail();

        $this->check(
            'Developer account available',
            $developer->isDeveloper()
        );

        $this->check(
            'Active UMC category available',
            $type->code === 'UMC' && $type->is_active
        );

        $before = $this->captureRecordCounts();

        $connection = DB::connection();

        if ($connection->transactionLevel() !== 0) {
            throw new RuntimeException(
                'An existing database transaction was detected.'
            );
        }

        $tables = array_merge(
            ['users'],
            array_keys(self::EXPECTED_TABLES)
        );

        foreach ($tables as $table) {
            $engine = DB::table('information_schema.TABLES')
                ->where(
                    'TABLE_SCHEMA',
                    $connection->getDatabaseName()
                )
                ->where('TABLE_NAME', $table)
                ->value('ENGINE');

            if (strtoupper((string) $engine) !== 'INNODB') {
                throw new RuntimeException(
                    "Unexpected table engine: {$table}"
                );
            }
        }

        $this->check(
            'All test tables use InnoDB',
            true
        );

        $reference = 'TEST-UMC-'.Str::uuid()->toString();

        $documentNumber = 'TEST-DOC-'.Str::uuid()->toString();

        $connection->beginTransaction();

        $this->info('Database transaction started.');

        try {
            /*
            |--------------------------------------------------------------------------
            | Create Temporary Application
            |--------------------------------------------------------------------------
            */

            $application = new Application;

            $application->user_id = $developer->id;
            $application->micro_credential_type_id = $type->id;
            $application->application_number = $reference;
            $application->status = 'draft';

            $application->saveOrFail();

            $this->check(
                'Temporary application created',
                $application->exists
            );

            /*
            |--------------------------------------------------------------------------
            | Create Application Version
            |--------------------------------------------------------------------------
            */

            $version = new ApplicationVersion;

            $version->application_id = $application->id;
            $version->created_by = $developer->id;
            $version->micro_credential_type_id = $type->id;

            $version->version_number = '1';
            $version->document_number = $documentNumber;
            $version->proposal_status = 'new';

            $version->title =
                'Automotive Diagnostic and Maintenance Fundamentals';

            $version->faculty_or_ptj = 'Test Faculty';

            $version->justification =
                'Temporary parent course and module testing.';

            $version->target_group =
                'Automotive technology learners';

            $version->delivery_mode = 'blended';
            $version->total_slt = 120;

            $version->saveOrFail();

            $this->check(
                'Temporary application version created',
                $version->exists
            );

            $this->check(
                'Document version label is UMC V1',
                $version->getDocumentVersionLabel() === 'UMC V1'
            );

            /*
            |--------------------------------------------------------------------------
            | Create Parent Course
            |--------------------------------------------------------------------------
            */

            $parentCourse = $version->parentCourse()->create([
                'programme_name' => 'Test Automotive Technology Programme',

                'course_code' => 'TEST-AUT301',

                'course_name' => 'Automotive Diagnostic and Maintenance Fundamentals',

                'accreditation_status' => 'Fictional test record',

                'credit_value' => 3,

                'total_slt' => 120,

                'unbundling_model' => 'credit_based',
            ]);

            $this->check(
                'Parent course created',
                $parentCourse->exists
            );

            $this->check(
                'Parent course belongs to application version',
                $parentCourse->applicationVersion->id
                    === $version->id
            );

            $this->check(
                'Application version has one parent course',
                $version->parentCourse()->count() === 1
            );

            $this->check(
                'Parent course code is correct',
                $parentCourse->fresh()->course_code
                    === 'TEST-AUT301'
            );

            $this->check(
                'Parent course name is correct',
                $parentCourse->fresh()->course_name
                    === $version->title
            );

            $this->check(
                'Parent course credit value is 3',
                (float) $parentCourse->fresh()->credit_value
                    === 3.0
            );

            $this->check(
                'Parent course SLT is 120 hours',
                (float) $parentCourse->fresh()->total_slt
                    === 120.0
            );

            $this->check(
                'Parent course SLT matches proposed application SLT',
                (float) $parentCourse->fresh()->total_slt
                    === (float) $version->fresh()->total_slt
            );

            $this->check(
                'Credit-based unbundling model recorded',
                $parentCourse->fresh()->unbundling_model
                    === 'credit_based'
            );

            /*
            |--------------------------------------------------------------------------
            | Verify Initial Module State
            |--------------------------------------------------------------------------
            */

            $this->check(
                'No modules initially exist',
                $parentCourse->modules()->count() === 0
            );

            $this->check(
                'Initial module SLT is zero',
                $parentCourse->calculateModuleSlt() === 0.0
            );

            $this->check(
                'Initial SLT difference is 120 hours',
                $parentCourse->calculateSltDifference() === 120.0
            );

            $this->check(
                'Empty module structure does not match parent SLT',
                ! $parentCourse->hasMatchingSlt()
            );

            /*
            |--------------------------------------------------------------------------
            | Create Credit-Based Modules
            |--------------------------------------------------------------------------
            */

            $moduleData = [
                [
                    'module_code' => 'M01',
                    'module_name' => 'Automotive Systems Fundamentals',
                    'description' => 'Fundamental automotive systems and components.',
                    'module_type' => 'integrated',
                    'slt_hours' => 40,
                    'sort_order' => 1,
                ],
                [
                    'module_code' => 'M02',
                    'module_name' => 'Vehicle Diagnostic Techniques',
                    'description' => 'Vehicle diagnostic principles and procedures.',
                    'module_type' => 'integrated',
                    'slt_hours' => 40,
                    'sort_order' => 2,
                ],
                [
                    'module_code' => 'M03',
                    'module_name' => 'Preventive Maintenance Practices',
                    'description' => 'Routine inspection and maintenance procedures.',
                    'module_type' => 'integrated',
                    'slt_hours' => 40,
                    'sort_order' => 3,
                ],
            ];

            $modules = [];

            foreach ($moduleData as $data) {
                $modules[] = $parentCourse
                    ->modules()
                    ->create($data);
            }

            $this->check(
                'Three modules created',
                $parentCourse->modules()->count() === 3
            );

            $this->check(
                'Module codes are correct',
                $parentCourse->modules()
                    ->orderBy('sort_order')
                    ->pluck('module_code')
                    ->all() === ['M01', 'M02', 'M03']
            );

            $this->check(
                'Module sorting is correct',
                $parentCourse->modules()
                    ->orderBy('sort_order')
                    ->pluck('sort_order')
                    ->all() === [1, 2, 3]
            );

            $this->check(
                'All module descriptions recorded',
                $parentCourse->modules()
                    ->get()
                    ->every(
                        fn ($module) => filled($module->description)
                    )
            );

            $this->check(
                'All three modules are integrated modules',
                $parentCourse->modules()
                    ->where('module_type', 'integrated')
                    ->count() === 3
            );

            $this->check(
                'All modules belong to the parent course',
                $parentCourse->modules()
                    ->get()
                    ->every(
                        fn ($module) => $module->parentCourse->id
                                === $parentCourse->id
                    )
            );

            /*
            |--------------------------------------------------------------------------
            | Verify Credit-Based SLT
            |--------------------------------------------------------------------------
            */

            $this->check(
                'Module M01 SLT is 40 hours',
                (float) $modules[0]->fresh()->slt_hours
                    === 40.0
            );

            $this->check(
                'Module M02 SLT is 40 hours',
                (float) $modules[1]->fresh()->slt_hours
                    === 40.0
            );

            $this->check(
                'Module M03 SLT is 40 hours',
                (float) $modules[2]->fresh()->slt_hours
                    === 40.0
            );

            $this->check(
                'Credit-based modules meet minimum 40-hour SLT',
                $parentCourse->modules()
                    ->where('slt_hours', '<', 40)
                    ->count() === 0
            );

            $this->check(
                'Total module SLT is 120 hours',
                $parentCourse->calculateModuleSlt() === 120.0
            );

            $this->check(
                'Module SLT difference is zero',
                $parentCourse->calculateSltDifference() === 0.0
            );

            $this->check(
                'Module SLT matches parent course SLT',
                $parentCourse->hasMatchingSlt()
            );

            /*
            |--------------------------------------------------------------------------
            | Verify SLT Mismatch Detection
            |--------------------------------------------------------------------------
            */

            $modules[0]->slt_hours = 35;
            $modules[0]->saveOrFail();

            $this->check(
                'Reduced module SLT recalculates to 115 hours',
                $parentCourse->calculateModuleSlt() === 115.0
            );

            $this->check(
                'SLT shortage of 5 hours detected',
                $parentCourse->calculateSltDifference() === 5.0
            );

            $this->check(
                'Insufficient total module SLT detected',
                ! $parentCourse->hasMatchingSlt()
            );

            $modules[0]->slt_hours = 45;
            $modules[0]->saveOrFail();

            $this->check(
                'Increased module SLT recalculates to 125 hours',
                $parentCourse->calculateModuleSlt() === 125.0
            );

            $this->check(
                'SLT excess of 5 hours detected',
                $parentCourse->calculateSltDifference() === -5.0
            );

            $this->check(
                'Excess total module SLT detected',
                ! $parentCourse->hasMatchingSlt()
            );

            $modules[0]->slt_hours = 40;
            $modules[0]->saveOrFail();

            $this->check(
                'Credit-based SLT restored to 120 hours',
                $parentCourse->calculateModuleSlt() === 120.0
                && $parentCourse->hasMatchingSlt()
            );

            /*
            |--------------------------------------------------------------------------
            | Test Topic-Based Unbundling
            |--------------------------------------------------------------------------
            */

            $parentCourse->unbundling_model = 'topic_based';
            $parentCourse->saveOrFail();

            $topicHours = [30, 40, 50];

            foreach ($modules as $index => $module) {
                $module->slt_hours = $topicHours[$index];
                $module->saveOrFail();
            }

            $this->check(
                'Topic-based unbundling model recorded',
                $parentCourse->fresh()->unbundling_model
                    === 'topic_based'
            );

            $this->check(
                'Topic-based modules have different SLT values',
                $parentCourse->modules()
                    ->orderBy('sort_order')
                    ->get()
                    ->map(
                        fn ($module) => (float) $module->slt_hours
                    )
                    ->all() === [30.0, 40.0, 50.0]
            );

            $this->check(
                'Topic-based module SLT totals 120 hours',
                $parentCourse->calculateModuleSlt() === 120.0
            );

            $this->check(
                'Topic-based module SLT matches parent course',
                $parentCourse->hasMatchingSlt()
            );

            /*
            |--------------------------------------------------------------------------
            | Test Separate Learning and Assessment Model
            |--------------------------------------------------------------------------
            */

            $parentCourse->unbundling_model =
                'separate_assessment';

            $parentCourse->saveOrFail();

            $separateData = [
                [
                    'module_name' => 'Automotive Learning Module 1',
                    'module_type' => 'learning',
                    'slt_hours' => 35,
                ],
                [
                    'module_name' => 'Automotive Learning Module 2',
                    'module_type' => 'learning',
                    'slt_hours' => 55,
                ],
                [
                    'module_name' => 'Integrated Assessment Module',
                    'module_type' => 'assessment',
                    'slt_hours' => 30,
                ],
            ];

            foreach ($modules as $index => $module) {
                $module->update($separateData[$index]);
            }

            $this->check(
                'Separate assessment unbundling model recorded',
                $parentCourse->fresh()->unbundling_model
                    === 'separate_assessment'
            );

            $this->check(
                'Two learning modules recorded',
                $parentCourse->modules()
                    ->where('module_type', 'learning')
                    ->count() === 2
            );

            $this->check(
                'One assessment module recorded',
                $parentCourse->modules()
                    ->where('module_type', 'assessment')
                    ->count() === 1
            );

            $this->check(
                'Learning modules total 90 hours',
                (float) $parentCourse->modules()
                    ->where('module_type', 'learning')
                    ->sum('slt_hours') === 90.0
            );

            $this->check(
                'Assessment module totals 30 hours',
                (float) $parentCourse->modules()
                    ->where('module_type', 'assessment')
                    ->sum('slt_hours') === 30.0
            );

            $this->check(
                'Separate assessment model totals 120 hours',
                $parentCourse->calculateModuleSlt() === 120.0
            );

            $this->check(
                'Separate assessment model matches parent SLT',
                $parentCourse->hasMatchingSlt()
            );

            /*
            |--------------------------------------------------------------------------
            | Restore Original Credit-Based Structure
            |--------------------------------------------------------------------------
            */

            $parentCourse->unbundling_model = 'credit_based';
            $parentCourse->saveOrFail();

            foreach ($modules as $index => $module) {
                $module->update($moduleData[$index]);
            }

            $this->check(
                'Original credit-based model restored',
                $parentCourse->fresh()->unbundling_model
                    === 'credit_based'
            );

            $this->check(
                'Original integrated module types restored',
                $parentCourse->modules()
                    ->where('module_type', 'integrated')
                    ->count() === 3
            );

            $this->check(
                'Original module SLT values restored',
                $parentCourse->modules()
                    ->orderBy('sort_order')
                    ->get()
                    ->map(
                        fn ($module) => (float) $module->slt_hours
                    )
                    ->all() === [40.0, 40.0, 40.0]
            );

            $this->check(
                'Restored module structure matches parent SLT',
                $parentCourse->hasMatchingSlt()
            );

            /*
            |--------------------------------------------------------------------------
            | Verify Populated Eloquent Relationships
            |--------------------------------------------------------------------------
            */

            $loadedVersion = ApplicationVersion::with(
                'parentCourse.modules'
            )->findOrFail($version->id);

            $this->check(
                'Parent course relationship loads successfully',
                $loadedVersion->relationLoaded('parentCourse')
                && $loadedVersion->parentCourse->id
                    === $parentCourse->id
            );

            $this->check(
                'Nested module relationship loads successfully',
                $loadedVersion->parentCourse
                    ->relationLoaded('modules')
                && $loadedVersion->parentCourse
                    ->modules->count() === 3
            );

            $loadedModule = MicroCredentialModule::with(
                'parentCourse.applicationVersion'
            )->findOrFail($modules[0]->id);

            $this->check(
                'Inverse module relationship loads successfully',
                $loadedModule->relationLoaded('parentCourse')
                && $loadedModule->parentCourse->id
                    === $parentCourse->id
            );

            $this->check(
                'Nested inverse application version loads successfully',
                $loadedModule->parentCourse
                    ->relationLoaded('applicationVersion')
                && $loadedModule->parentCourse
                    ->applicationVersion->id === $version->id
            );

            /*
            |--------------------------------------------------------------------------
            | Verify Temporary Record Counts
            |--------------------------------------------------------------------------
            */

            $during = $this->captureRecordCounts();

            $expectedDuring = $before;

            $expectedDuring['applications']++;
            $expectedDuring['application_versions']++;
            $expectedDuring['parent_courses']++;
            $expectedDuring['micro_credential_modules'] += 3;

            $this->check(
                'Only expected temporary records were inserted',
                $during === $expectedDuring
            );

            /*
            |--------------------------------------------------------------------------
            | Display Parent Course and Module Summary
            |--------------------------------------------------------------------------
            */

            $this->newLine();

            $this->info('Temporary Parent Course Summary');

            $this->table(
                ['Component', 'Value'],
                [
                    ['Application Number', $reference],
                    ['Document Version', 'UMC V1'],
                    ['Course Code', $parentCourse->course_code],
                    ['Course Name', $parentCourse->course_name],
                    ['Credit Value', $parentCourse->credit_value],
                    ['Unbundling Model', $parentCourse->unbundling_model],
                    ['Parent Course SLT', $parentCourse->total_slt],
                    ['Total Modules', $parentCourse->modules()->count()],
                    ['Total Module SLT', $parentCourse->calculateModuleSlt()],
                    ['SLT Difference', $parentCourse->calculateSltDifference()],
                    [
                        'SLT Matching',
                        $parentCourse->hasMatchingSlt() ? 'Yes' : 'No',
                    ],
                ]
            );

            $this->info('Temporary Module Summary');

            $moduleRows = $parentCourse->modules()
                ->orderBy('sort_order')
                ->get()
                ->map(
                    fn ($module) => [
                        $module->module_code,
                        $module->module_name,
                        $module->module_type,
                        $module->slt_hours,
                    ]
                )
                ->all();

            $this->table(
                ['Code', 'Module Name', 'Type', 'SLT'],
                $moduleRows
            );

        } catch (Throwable $exception) {
            $this->check(
                'Module testing completed without exceptions',
                false
            );

            $this->error($exception->getMessage());

        } finally {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack(0);

                $this->info(
                    'Database transaction rolled back.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Transaction Rollback
        |--------------------------------------------------------------------------
        */

        $after = $this->captureRecordCounts();

        $this->check(
            'Database transaction closed',
            $connection->transactionLevel() === 0
        );

        $this->check(
            'Temporary application removed',
            ! Application::where(
                'application_number',
                $reference
            )->exists()
        );

        $this->check(
            'Temporary application version removed',
            ! ApplicationVersion::where(
                'document_number',
                $documentNumber
            )->exists()
        );

        $this->check(
            'Original parent course count preserved',
            $before['parent_courses']
                === $after['parent_courses']
        );

        $this->check(
            'Original module count preserved',
            $before['micro_credential_modules']
                === $after['micro_credential_modules']
        );

        $this->check(
            'All original database record counts preserved',
            $before === $after
        );

        $this->newLine();

        $this->info(
            'Parent Course and Module Testing Results'
        );

        $this->table(
            ['Test Description', 'Status'],
            $this->testResults
        );

        $passed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'PASS'
        ));

        $failed = count(array_filter(
            $this->testResults,
            fn ($result) => $result[1] === 'FAIL'
        ));

        $this->table(
            ['Component', 'Result'],
            [
                ['Total Tests', count($this->testResults)],
                ['Passed Tests', $passed],
                ['Failed Tests', $failed],
            ]
        );

        if ($failed > 0) {
            $this->error(
                'Parent course and module integrity testing failed.'
            );

            return false;
        }

        $this->info(
            'All parent course and module integrity checks passed.'
        );

        return true;
    }
}
