<?php

namespace Database\Seeders;

use Phinx\Seed\AbstractSeed;

class DemoAdminSeeder extends AbstractSeed
{
    public function run()
    {
        $this->table('users')->insert([
            [
                'name' => 'Demo Admin',
                'email' => 'admin@example.com',
                'password' => password_hash('password', PASSWORD_DEFAULT),
                'is_active' => 1,
                'is_admin' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ])->saveData();
    }
}