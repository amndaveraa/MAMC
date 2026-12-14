<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class TestingUserSeeder extends Seeder
{
    /**
     * Seed fictional accounts for MySQL database integrity testing.
     */
    public function run(): void
    {
        $this->verifyTestingEnvironment();

        $accounts = [
            [
                'name' => 'Test Developer',
                'email' => 'developer@example.test',
                'role' => 'developer',
            ],
            [
                'name' => 'Test Administrator',
                'email' => 'admin@example.test',
                'role' => 'admin',
            ],
        ];

        DB::transaction(function () use ($accounts): void {
            foreach ($accounts as $account) {
                $existingUser = User::where(
                    'email',
                    $account['email']
                )->first();

                if ($existingUser !== null) {
                    if (
                        $existingUser->name !== $account['name']
                        || $existingUser->role !== $account['role']
                    ) {
                        throw new RuntimeException(
                            'Existing testing account has unexpected attributes: '
                            .$account['email']
                        );
                    }

                    continue;
                }

                $user = new User;

                $user->name = $account['name'];
                $user->email = $account['email'];
                $user->role = $account['role'];
                $user->password = Str::random(40);
                $user->email_verified_at = now();

                $user->saveOrFail();
            }
        });

        $this->command?->info(
            'Fictional testing accounts are available.'
        );
    }

    /**
     * Prevent execution outside the dedicated testing database.
     */
    private function verifyTestingEnvironment(): void
    {
        if (! app()->environment('testing')) {
            throw new RuntimeException(
                'TestingUserSeeder requires the testing environment.'
            );
        }

        if (DB::getDefaultConnection() !== 'mysql') {
            throw new RuntimeException(
                'TestingUserSeeder requires the MySQL connection.'
            );
        }

        $config = config('database.connections.mysql');

        if (
            ($config['driver'] ?? null) !== 'mysql'
            || ($config['database'] ?? null) !== 'mamc_testing'
            || ($config['username'] ?? null) !== 'mamc_testing_user'
        ) {
            throw new RuntimeException(
                'Unexpected testing database configuration.'
            );
        }

        if (! in_array(
            $config['host'] ?? null,
            ['127.0.0.1', 'localhost', '::1'],
            true
        )) {
            throw new RuntimeException(
                'TestingUserSeeder requires a local database host.'
            );
        }

        if ((string) ($config['port'] ?? '') !== '3306') {
            throw new RuntimeException(
                'Unexpected testing database port.'
            );
        }

        if (
            ! empty($config['url'])
            || ! empty($config['unix_socket'])
            || ! empty($config['read'])
            || ! empty($config['write'])
        ) {
            throw new RuntimeException(
                'Database connection overrides are not permitted.'
            );
        }

        $connection = DB::connection();

        if (
            $connection->getDriverName() !== 'mysql'
            || $connection->getDatabaseName() !== 'mamc_testing'
        ) {
            throw new RuntimeException(
                'Unexpected resolved database connection.'
            );
        }

        $databaseIdentity = $connection->selectOne(
            'SELECT DATABASE() AS database_name,
                    CURRENT_USER() AS connected_user',
            [],
            false
        );

        if (
            $databaseIdentity === null
            || $databaseIdentity->database_name !== 'mamc_testing'
            || $databaseIdentity->connected_user
                !== 'mamc_testing_user@localhost'
        ) {
            throw new RuntimeException(
                'Connected database identity verification failed.'
            );
        }

        if ((new User)->getConnection() !== $connection) {
            throw new RuntimeException(
                'User model uses an unexpected database connection.'
            );
        }
    }
}
