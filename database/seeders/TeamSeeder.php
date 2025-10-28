<?php

namespace Database\Seeders;

use App\Models\System\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    protected $model;

    public function __construct(Staff $model)
    {
        $this->model = $model;
    }

    public function run()
    {
        $teams = [
            [
                'name' => json_encode(['np' => 'ध्रुवराज भट्टराई डा', 'eng' => 'Dr. Dhruba R. Bhattarai']),
                'status' => 1,
                'designation' => 'Scientist',
                'rank' => 1,
                'email' => 'ednarc@ntc.net.np',
                'description_eng' => 'Biography: Dr. Dhruba Raj Bhattarai is a Senior Scientist and Chief at the National Agricultural Environment Research Centre, Nepal Agricultural Research Council (NARC). He earned his B.Sc. in Agriculture from CCS University, Meerut, India in 1998, his M.Sc. in Horticulture from TU/Institute of Agriculture and Animal Science (IAAS) in 2003, and his PhD in Vegetable Science from Dr. Y. S. Parmar University of Horticulture & Forestry, Solan, Himachal, India in 2010 under a SAARC Scholarship. Dr. Bhattarai has served NARC in various capacities, including as Chief of the National Outreach Research Centre, Director of Crop & Horticulture, and led the organization as the Executive Director. With over 25 years of experience in climate-smart horticulture, vegetable breeding, and postharvest technology, he has released two varieties of cauliflower and turnip and researched real-ground farmers’ issues of post-harvest loss and climate-resilient technologies. He has led numerous research projects funded by the Nepal government, USAID, SDC, World Vegetable Centre, and DFID. In the course of time, he has visited 23 countries and collaborated with various international organizations. Additionally, he has worked as a consultant for Oxfam International, Winrock International, GIZ, SNV/ANSAB, and UMN (United Mission to Nepal). Dr. Bhattarai has participated in and presented papers at numerous national and international symposia, conferences, workshops, and seminars. He has over 150 publications, including 14 books.
                Research Gate: https://www.researchgate.net/profile/Dhruba-Bhattarai
                Research Interest: Climate-smart horticulture, post-harvest technology, and vegetable breeding',
                'description_np' => '',
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'रोशन बाबु ओझा डा', 'eng' => 'Dr. Roshan Babu Ojha']),
                'status' => 1,
                'designation' => 'Scientist',
                'rank' => 2,
                'email' => 'roshan.ojha@ntc.net.np',
                'description_eng' => 'Biography: Dr. Dhruba Raj Bhattarai is a Senior Scientist and Chief at the National Agricultural Environment Research Centre, Nepal Agricultural Research Council (NARC). He earned his B.Sc. in Agriculture from CCS University, Meerut, India in 1998, his M.Sc. in Horticulture from TU/Institute of Agriculture and Animal Science (IAAS) in 2003, and his PhD in Vegetable Science from Dr. Y. S. Parmar University of Horticulture & Forestry, Solan, Himachal, India in 2010 under a SAARC Scholarship. Dr. Bhattarai has served NARC in various capacities, including as Chief of the National Outreach Research Centre, Director of Crop & Horticulture, and led the organization as the Executive Director. With over 25 years of experience in climate-smart horticulture, vegetable breeding, and postharvest technology, he has released two varieties of cauliflower and turnip and researched real-ground farmers’ issues of post-harvest loss and climate-resilient technologies. He has led numerous research projects funded by the Nepal government, USAID, SDC, World Vegetable Centre, and DFID. In the course of time, he has visited 23 countries and collaborated with various international organizations. Additionally, he has worked as a consultant for Oxfam International, Winrock International, GIZ, SNV/ANSAB, and UMN (United Mission to Nepal). Dr. Bhattarai has participated in and presented papers at numerous national and international symposia, conferences, workshops, and seminars. He has over 150 publications, including 14 books.
                Research Gate: https://www.researchgate.net/profile/Dhruba-Bhattarai
                Research Interest: Climate-smart horticulture, post-harvest technology, and vegetable breeding',
                'description_np' => '',
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'रमेश्वर रिमल', 'eng' => 'Mr. Rameshwar Rimal']),
                'status' => 1,
                'designation' => 'Scientist',
                'rank' => 3,
                'email' => 'rameshwar.rimal@ntc.net.np',
                'description_eng' => 'Biography: Dr. Dhruba Raj Bhattarai is a Senior Scientist and Chief at the National Agricultural Environment Research Centre, Nepal Agricultural Research Council (NARC). He earned his B.Sc. in Agriculture from CCS University, Meerut, India in 1998, his M.Sc. in Horticulture from TU/Institute of Agriculture and Animal Science (IAAS) in 2003, and his PhD in Vegetable Science from Dr. Y. S. Parmar University of Horticulture & Forestry, Solan, Himachal, India in 2010 under a SAARC Scholarship. Dr. Bhattarai has served NARC in various capacities, including as Chief of the National Outreach Research Centre, Director of Crop & Horticulture, and led the organization as the Executive Director. With over 25 years of experience in climate-smart horticulture, vegetable breeding, and postharvest technology, he has released two varieties of cauliflower and turnip and researched real-ground farmers’ issues of post-harvest loss and climate-resilient technologies. He has led numerous research projects funded by the Nepal government, USAID, SDC, World Vegetable Centre, and DFID. In the course of time, he has visited 23 countries and collaborated with various international organizations. Additionally, he has worked as a consultant for Oxfam International, Winrock International, GIZ, SNV/ANSAB, and UMN (United Mission to Nepal). Dr. Bhattarai has participated in and presented papers at numerous national and international symposia, conferences, workshops, and seminars. He has over 150 publications, including 14 books.
                Research Gate: https://www.researchgate.net/profile/Dhruba-Bhattarai
                Research Interest: Climate-smart horticulture, post-harvest technology, and vegetable breeding',
                'description_np' => '',
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'कुमार मणी दाहाल', 'eng' => 'Mr. Kumar Mani Dahal']),
                'status' => 1,
                'designation' => 'Scientist',
                'rank' => 4,
                'email' => 'kumar.dahal@ntc.net.np',
                'description_eng' => 'Biography: Dr. Dhruba Raj Bhattarai is a Senior Scientist and Chief at the National Agricultural Environment Research Centre, Nepal Agricultural Research Council (NARC). He earned his B.Sc. in Agriculture from CCS University, Meerut, India in 1998, his M.Sc. in Horticulture from TU/Institute of Agriculture and Animal Science (IAAS) in 2003, and his PhD in Vegetable Science from Dr. Y. S. Parmar University of Horticulture & Forestry, Solan, Himachal, India in 2010 under a SAARC Scholarship. Dr. Bhattarai has served NARC in various capacities, including as Chief of the National Outreach Research Centre, Director of Crop & Horticulture, and led the organization as the Executive Director. With over 25 years of experience in climate-smart horticulture, vegetable breeding, and postharvest technology, he has released two varieties of cauliflower and turnip and researched real-ground farmers’ issues of post-harvest loss and climate-resilient technologies. He has led numerous research projects funded by the Nepal government, USAID, SDC, World Vegetable Centre, and DFID. In the course of time, he has visited 23 countries and collaborated with various international organizations. Additionally, he has worked as a consultant for Oxfam International, Winrock International, GIZ, SNV/ANSAB, and UMN (United Mission to Nepal). Dr. Bhattarai has participated in and presented papers at numerous national and international symposia, conferences, workshops, and seminars. He has over 150 publications, including 14 books.
                Research Gate: https://www.researchgate.net/profile/Dhruba-Bhattarai
                Research Interest: Climate-smart horticulture, post-harvest technology, and vegetable breeding',
                'description_np' => '',
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'प्रदीप शाह डा', 'eng' => 'Dr. Pradeep Shah']),
                'status' => 1,
                'designation' => 'Scientist',
                'rank' => 5,
                'email' => 'pradeep.shah@ntc.net.np',
                'description_eng' => 'Biography: Dr. Dhruba Raj Bhattarai is a Senior Scientist and Chief at the National Agricultural Environment Research Centre, Nepal Agricultural Research Council (NARC). He earned his B.Sc. in Agriculture from CCS University, Meerut, India in 1998, his M.Sc. in Horticulture from TU/Institute of Agriculture and Animal Science (IAAS) in 2003, and his PhD in Vegetable Science from Dr. Y. S. Parmar University of Horticulture & Forestry, Solan, Himachal, India in 2010 under a SAARC Scholarship. Dr. Bhattarai has served NARC in various capacities, including as Chief of the National Outreach Research Centre, Director of Crop & Horticulture, and led the organization as the Executive Director. With over 25 years of experience in climate-smart horticulture, vegetable breeding, and postharvest technology, he has released two varieties of cauliflower and turnip and researched real-ground farmers’ issues of post-harvest loss and climate-resilient technologies. He has led numerous research projects funded by the Nepal government, USAID, SDC, World Vegetable Centre, and DFID. In the course of time, he has visited 23 countries and collaborated with various international organizations. Additionally, he has worked as a consultant for Oxfam International, Winrock International, GIZ, SNV/ANSAB, and UMN (United Mission to Nepal). Dr. Bhattarai has participated in and presented papers at numerous national and international symposia, conferences, workshops, and seminars. He has over 150 publications, including 14 books.
                Research Gate: https://www.researchgate.net/profile/Dhruba-Bhattarai
                Research Interest: Climate-smart horticulture, post-harvest technology, and vegetable breeding',
                'description_np' => '',
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => json_encode(['np' => 'हेमलाल भण्डारी', 'eng' => 'Mr. Hem Lal Bhandari']),
                'status' => 1,
                'designation' => 'Scientist',
                'rank' => 6,
                'email' => 'hem.bhandari@ntc.net.np',
                'description_eng' => 'Biography: Dr. Dhruba Raj Bhattarai is a Senior Scientist and Chief at the National Agricultural Environment Research Centre, Nepal Agricultural Research Council (NARC). He earned his B.Sc. in Agriculture from CCS University, Meerut, India in 1998, his M.Sc. in Horticulture from TU/Institute of Agriculture and Animal Science (IAAS) in 2003, and his PhD in Vegetable Science from Dr. Y. S. Parmar University of Horticulture & Forestry, Solan, Himachal, India in 2010 under a SAARC Scholarship. Dr. Bhattarai has served NARC in various capacities, including as Chief of the National Outreach Research Centre, Director of Crop & Horticulture, and led the organization as the Executive Director. With over 25 years of experience in climate-smart horticulture, vegetable breeding, and postharvest technology, he has released two varieties of cauliflower and turnip and researched real-ground farmers’ issues of post-harvest loss and climate-resilient technologies. He has led numerous research projects funded by the Nepal government, USAID, SDC, World Vegetable Centre, and DFID. In the course of time, he has visited 23 countries and collaborated with various international organizations. Additionally, he has worked as a consultant for Oxfam International, Winrock International, GIZ, SNV/ANSAB, and UMN (United Mission to Nepal). Dr. Bhattarai has participated in and presented papers at numerous national and international symposia, conferences, workshops, and seminars. He has over 150 publications, including 14 books.
                Research Gate: https://www.researchgate.net/profile/Dhruba-Bhattarai
                Research Interest: Climate-smart horticulture, post-harvest technology, and vegetable breeding',
                'description_np' => '',
                'created_by' => null,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($teams as $team) {
            DB::table('teams')->updateOrInsert(
                ['email' => $team['email']],
                $team
            );
        }
    }
}
