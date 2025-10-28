<?php

namespace Database\Seeders;

use App\Models\System\Staff;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    protected $model;

    public function __construct(Staff $model)
    {
        $this->model = $model;
    }

    public function run()
    {
        $staffs = [
            [
                'name' => json_encode(['np' => 'ध्रुवराज भट्टराई डा', 'eng' => 'Dr. Dhruba R. Bhattarai']),
                'status' => 1,
                'position_id' => 1,
                'designation_id' => 1,
                'rank' => 1,
                'email' => 'ednarc@ntc.net.np',
                'joined_date' => json_encode(['np' => '2081-08-02', 'eng' => '2024-11-17']),
                'exited_date' => json_encode(['np' => '2081-08-02', 'eng' => '2024-11-17']),
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'रोशन बाबु ओझा डा', 'eng' => 'Dr. Roshan Babu Ojha']),
                'status' => 1,
                'position_id' => 2,
                'designation_id' => 2,
                'rank' => 2,
                'email' => 'roshan.ojha@ntc.net.np',
                'joined_date' => json_encode(['np' => '2081-07-15', 'eng' => '2024-09-10']),
                'exited_date' => json_encode(['np' => '2081-07-15', 'eng' => '2024-09-10']),
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'रमेश्वर रिमल', 'eng' => 'Mr. Rameshwar Rimal']),
                'status' => 1,
                'position_id' => 3,
                'designation_id' => 3,
                'rank' => 3,
                'email' => 'rameshwar.rimal@ntc.net.np',
                'joined_date' => json_encode(['np' => '2080-06-22', 'eng' => '2024-06-05']),
                'exited_date' => json_encode(['np' => '2080-06-22', 'eng' => '2024-06-05']),
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'कुमार मणी दाहाल', 'eng' => 'Mr. Kumar Mani Dahal']),
                'status' => 1,
                'position_id' => 4,
                'designation_id' => 4,
                'rank' => 4,
                'email' => 'kumar.dahal@ntc.net.np',
                'joined_date' => json_encode(['np' => '2082-01-01', 'eng' => '2025-01-01']),
                'exited_date' => json_encode(['np' => '2082-01-01', 'eng' => '2025-01-01']),
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'प्रदीप शाह डा', 'eng' => 'Dr. Pradeep Shah']),
                'status' => 1,
                'position_id' => 6,
                'designation_id' => 5,
                'rank' => 5,
                'email' => 'pradeep.shah@ntc.net.np',
                'joined_date' => json_encode(['np' => '2082-02-10', 'eng' => '2025-02-10']),
                'exited_date' => json_encode(['np' => '2082-02-10', 'eng' => '2025-02-10']),
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'हेमलाल भण्डारी', 'eng' => 'Mr. Hem Lal Bhandari']),
                'status' => 1,
                'position_id' => 2,
                'designation_id' => 2,
                'rank' => 6,
                'email' => 'hem.bhandari@ntc.net.np',
                'joined_date' => json_encode(['np' => '2081-12-05', 'eng' => '2025-05-12']),
                'exited_date' => json_encode(['np' => '2081-12-05', 'eng' => '2025-05-12']),
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($staffs as $staff) {
            DB::table('staffs')->updateOrInsert(
                ['email' => $staff['email']],
                $staff
            );
        }
    }
}
