<?php

namespace Database\Seeders;

use App\Models\MicroCredentialType;
use Illuminate\Database\Seeder;

class MicroCredentialTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code' => 'UMC',
                'name' => 'Unbundled Micro-Credential',
                'description' => 'A Micro-Credential developed by unbundling a credit-bearing course from a UTeM academic programme that meets the required accreditation status.',
                'colour' => '#2563eb',
                'is_active' => true,
            ],
            [
                'code' => 'SAMC',
                'name' => 'Stand-alone Micro-Credential',
                'description' => 'An independently developed Micro-Credential that is not an official component of an accredited UTeM academic programme.',
                'colour' => '#059669',
                'is_active' => true,
            ],
            [
                'code' => 'MCE',
                'name' => 'Executive Micro-Credential',
                'description' => 'A short-term, non-credit Micro-Credential focused on professional development, upskilling, reskilling and competency development.',
                'colour' => '#d97706',
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            MicroCredentialType::updateOrCreate(
                ['code' => $type['code']],
                $type
            );
        }
    }
}