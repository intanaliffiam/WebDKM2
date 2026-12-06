<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class PengelolaSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Konten',
                'email' => env('DKM_ADMIN_EMAIL'),
                'password' => env('DKM_ADMIN_PASSWORD'),
                'role' => 'admin',
            ],
            [
                'name' => 'Bendahara',
                'email' => env('DKM_BENDAHARA_EMAIL'),
                'password' => env('DKM_BENDAHARA_PASSWORD'),
                'role' => 'bendahara',
            ],
            [
                'name' => 'Ketua DKM',
                'email' => env('DKM_KETUA_EMAIL'),
                'password' => env('DKM_KETUA_PASSWORD'),
                'role' => 'ketua_dkm',
            ],
        ];

        foreach ($accounts as $account) {
            if (
                empty($account['email']) ||
                empty($account['password'])
            ) {
                throw new RuntimeException(
                    'Email dan password seluruh akun pengelola wajib diisi pada file .env.'
                );
            }

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                ]
            );
        }

        $this->command->info('Tiga akun pengelola berhasil dibuat atau diperbarui.');
    }
}
