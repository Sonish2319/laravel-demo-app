<?php

namespace Database\Seeders;

use App\Models\System\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{

    protected $model;

    public function __construct(Position $model)
    {
        $this->model = $model;
    }

    public function run(): void
    {
        $positions = [
            [
                'title' => ['np' => 'मुख्य कार्यकारी अधिकृत', 'eng' => 'Chief Executive Officer'],
                'slug' => generateSlug('Chief Executive Officer'),
                'status' => 1,
                'rank' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'उपाध्यक्ष', 'eng' => 'Vice President'],
                'slug' => generateSlug('Vice President'),
                'status' => 1,
                'rank' => 2,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'महाप्रबंधक', 'eng' => 'General Manager'],
                'slug' => generateSlug('General Manager'),
                'status' => 1,
                'rank' => 3,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'अध्यक्ष', 'eng' => 'Chairperson'],
                'slug' => generateSlug('Chairperson'),
                'status' => 1,
                'rank' => 4,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'संचालन प्रमुख', 'eng' => 'Operations Head'],
                'slug' => generateSlug('Operations Head'),
                'status' => 1,
                'rank' => 5,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => ['np' => 'सूचना अधिकारी', 'eng' => 'Nodal Officer'],
                'slug' => generateSlug('Nodal Officer'),
                'status' => 1,
                'rank' => 6,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        $this->model->truncate();

        foreach ($positions as $position) {
            // $titleArray = json_decode($position['title'], true);
            // $englishTitle = $titleArray['eng'] ?? '';
            // $slug = generateSlug($title['eng']);
            Position::updateOrCreate(
                // [
                //     'slug' => $slug,
                // ],
                $position
            );
        }
    }
}
