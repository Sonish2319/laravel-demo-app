<?php

namespace Database\Seeders;

use App\Models\System\Designation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{

    protected $model;

    public function __construct(Designation $model)
    {
        $this->model = $model;
    }

    public function run()
    {
        $designations = [
            [
                'title' => ['np' => 'संचालक', 'eng' => 'Director'],
                'status' => 1,
                'rank' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'प्रबंधक', 'eng' => 'Manager'],
                'status' => 1,
                'rank' => 2,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'सहायक', 'eng' => 'Assistant'],
                'status' => 1,
                'rank' => 3,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'कार्यकारी', 'eng' => 'Executive'],
                'status' => 1,
                'rank' => 4,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'लेखा परीक्षक', 'eng' => 'Accountant'],
                'status' => 1,
                'rank' => 5,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        $this->model->truncate();

        foreach ($designations as $designation) {
            Designation::updateOrCreate(
                ['title' => $designation['title']],
                $designation
            );
        }
    }
}
