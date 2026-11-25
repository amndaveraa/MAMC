<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Attributes\Description;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('mamc:create-admin')]
#[Description('Create a CODL Admin account for MAMC')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $this->info('====================================');
        $this->info('MAMC - CODL Admin Account Creation');
        $this->info('====================================');

        // Request account details
        $name = $this->ask('Enter admin full name');

        $email = $this->ask('Enter admin email address');

        $password = $this->secret('Enter admin password');

        $passwordConfirmation = $this->secret(
            'Confirm admin password'
        );

        // Validate account details
        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],

                'password' => [
                    'required',
                    'confirmed',
                    Password::min(12)
                        ->mixedCase()
                        ->numbers()
                        ->symbols(),
                ],
            ]
        );

        // Display validation errors
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        // Confirm account creation
        if (!$this->confirm(
            "Create a CODL Admin account for {$email}?"
        )) {
            $this->warn('Account creation cancelled.');

            return self::SUCCESS;
        }

        // Create CODL Admin account
        $user = new User();

        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->role = 'admin';

        $user->save();

        // Display success message
        $this->newLine();

        $this->info('CODL Admin account created successfully.');

        $this->table(
            ['Field', 'Details'],
            [
                ['User ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['Role', $user->role],
            ]
        );

        return self::SUCCESS;
    }
}