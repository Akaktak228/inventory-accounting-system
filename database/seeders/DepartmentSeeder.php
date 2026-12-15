<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Бухгалтерия',
                'description' => 'Подразделение бухгалтерского учёта.',
            ],
            [
                'name' => 'Отдел кадров',
                'description' => 'Подразделение по работе с персоналом.',
            ],
            [
                'name' => 'Производственный отдел',
                'description' => 'Подразделение производственной деятельности.',
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['name' => $department['name']],
                ['description' => $department['description']]
            );
        }
    }
}
