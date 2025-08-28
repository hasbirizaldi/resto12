<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles=[
            ['role_name' => 'admin', 'desc' => 'Administrator'],
            ['role_name' => 'cashier', 'desc' => 'Kasir'],
            ['role_name' => 'chef', 'desc' => 'Koki'],
            ['role_name' => 'customer', 'desc' => 'Pelanggan'],
        ];

        DB::table('roles')->insert($roles);
    }
}
