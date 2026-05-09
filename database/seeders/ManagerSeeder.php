<?php

namespace Database\Seeders;

// database/seeders/ManagerSeeder.php

use App\Models\Manager;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ManagerSeeder extends Seeder
{
    public function run(): void
    {
        // Default Manager
        Manager::on('mysql')->firstOrCreate(
            ['email' => 'manager@cms.com'],
            [
                'name'       => 'System Manager',
                'email'      => 'manager@cms.com',
                'phone'      => '+91 99999 00001',
                'department' => 'Operations',
                'password'   => Hash::make('Manager@123'),
                'role'       => 'manager',
                'status'     => 'active',
            ]
        );

        // Default Co-Manager
        Manager::on('mysql')->firstOrCreate(
            ['email' => 'comanager@cms.com'],
            [
                'name'       => 'Co Manager',
                'email'      => 'comanager@cms.com',
                'phone'      => '+91 99999 00002',
                'department' => 'Support',
                'password'   => Hash::make('CoManager@123'),
                'role'       => 'co_manager',
                'status'     => 'active',
            ]
        );

        $this->command->info('✅ Default manager accounts created:');
        $this->command->info('   Manager:    manager@cms.com    / Manager@123');
        $this->command->info('   Co-Manager: comanager@cms.com  / CoManager@123');
    }
}
