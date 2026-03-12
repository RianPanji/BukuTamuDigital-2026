<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Sekretariat',
            'Bidang Informasi dan Komunikasi Publik',
            'Bidang Aplikasi Informatika',
            'Bidang Persandian dan Keamanan Informasi',
            'Bidang Statistik dan Data',
        ];

        foreach ($departments as $name) {
            Department::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }
    }
}
