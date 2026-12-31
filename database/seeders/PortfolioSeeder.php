<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        if (!config('portfolio.enabled')) {
            throw new \LogicException('Demo only.');
        }
        DB::transaction(function () {
            foreach (['klien', 'developer'] as $role) {
                $person = User::firstOrCreate(['email' => $role.'@example.invalid'], [
                    'nama' => ucfirst($role).' Demo', 'role' => $role,
                    'password' => Str::random(48),
                ]);
                if ($role === 'klien' && !$person->projects()->exists()) {
                    Project::create(['client_id' => $person->id, 'judul' => 'Katalog Koperasi Merpati',
                        'kategori' => 'Web Development', 'deskripsi' => 'Contoh fiktif. Rancang katalog produk sederhana dengan pencarian dan kategori.',
                        'budget_min' => 500000, 'budget_max' => 1500000,
                        'batas_lelang' => now()->addDays(90)->toDateString()]);
                }
            }
        });
    }
}
