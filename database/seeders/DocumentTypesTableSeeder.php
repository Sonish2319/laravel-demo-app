<?php

namespace Database\Seeders;

use App\Models\System\DocumentType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected $model;

    public function __construct(DocumentType $model)
    {
        $this->model = $model;
    }

    public function run(): void
    {
        // DB::table('document_types')->insert([
        $documents = [
            [
                'title' => json_encode(['eng' => 'News', 'np' => 'समाचार']),
                'slug' => 'news',
                'parent_id' => null,
                'rank' => 1,
                'status' => true,
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['eng' => 'Notice', 'np' => 'सूचना']),
                'slug' => 'notice',
                'parent_id' => null,
                'rank' => 1,
                'status' => true,
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // [
            //     'title' => json_encode(['eng' => 'Recruitment', 'np' => 'भर्ती']),
            //     'slug' => 'recruitment',
            //     'parent_id' => null,
            //     'rank' => 1,
            //     'status' => true,
            //     'created_by' => 1,
            //     'updated_by' => null,
            //     'created_at' => now(),
            //     'updated_at' => now(),
            // ],
            [
                'title' => json_encode(['eng' => 'Syllabus', 'np' => 'पाठ्यक्रम']),
                'slug' => 'syllabus',
                'parent_id' => 3,
                'rank' => 1,
                'status' => true,
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['eng' => 'Result', 'np' => 'नतिजा']),
                'slug' => 'result',
                'parent_id' => 3,
                'rank' => 1,
                'status' => true,
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['eng' => 'Form', 'np' => 'फारम']),
                'slug' => 'form',
                'parent_id' => 3,
                'rank' => 1,
                'status' => true,
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['eng' => 'Press Release', 'np' => 'प्रेस विज्ञप्ति']),
                'slug' => 'press-release',
                'parent_id' => null,
                'rank' => 1,
                'status' => true,
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => json_encode(['eng' => 'Bulletin', 'np' => 'बुलेटिन']),
                'slug' => 'bulletin',
                'parent_id' => null,
                'rank' => 1,
                'status' => true,
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        $this->model->truncate();

        foreach ($documents as $document) {
            DocumentType::updateOrCreate(
                ['slug' => $document['slug']], // Use slug as the unique key
                $document
            );
        }
    }
}
