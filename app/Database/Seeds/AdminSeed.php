<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Myth\Auth\Password;

class AdminSeed extends Seeder
{
    public function run()
    {
        $data = [
            'email' => 'admin@example.com',
            'username' => 'admin',
            'password_hash' => Password::hash('admin123'),
            'active' => 1,
            // 'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $users = $this->db->table('users');
        $existingUser = $users->where('email', $data['email'])->get()->getRowArray();

        if ($existingUser !== null) {
            $users->where('email', $data['email'])->update($data);
            return;
        }

        $users->insert($data);
    }
}
