<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create 2 companies
        $companyAId = DB::table('companies')->insertGetId([
            'name' => 'Company A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $companyBId = DB::table('companies')->insertGetId([
            'name' => 'Company B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Common password for all seeded users
        $passwordHash = Hash::make('Password@123');

        // SuperAdmin using RAW SQL (per requirement)
        DB::statement("
            INSERT INTO users (name, email, password, role, company_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ", [
            'Super Admin',
            'superadmin@example.com',
            $passwordHash,
            'SuperAdmin',
            null,
            now(),
            now(),
        ]);

        // Users for full testing (Admin/Member cannot create, Sales/Manager can create)
        DB::table('users')->insert([
            // -------------------
            // Company A
            // -------------------
            [
                'name' => 'Admin A',
                'email' => 'adminA@example.com',
                'password' => $passwordHash,
                'role' => 'Admin',
                'company_id' => $companyAId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sales A',
                'email' => 'salesA@example.com',
                'password' => $passwordHash,
                'role' => 'Sales',
                'company_id' => $companyAId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager A',
                'email' => 'managerA@example.com',
                'password' => $passwordHash,
                'role' => 'Manager',
                'company_id' => $companyAId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Member A',
                'email' => 'memberA@example.com',
                'password' => $passwordHash,
                'role' => 'Member',
                'company_id' => $companyAId,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // -------------------
            // Company B
            // -------------------
            [
                'name' => 'Admin B',
                'email' => 'adminB@example.com',
                'password' => $passwordHash,
                'role' => 'Admin',
                'company_id' => $companyBId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sales B',
                'email' => 'salesB@example.com',
                'password' => $passwordHash,
                'role' => 'Sales',
                'company_id' => $companyBId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager B',
                'email' => 'managerB@example.com',
                'password' => $passwordHash,
                'role' => 'Manager',
                'company_id' => $companyBId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Member B',
                'email' => 'memberB@example.com',
                'password' => $passwordHash,
                'role' => 'Member',
                'company_id' => $companyBId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}