<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\System\Config;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ConfigSeeder extends Seeder
{
    protected $model;

    public function __construct(Config $model)
    {
        $this->model = $model;
    }

    public function run()
    {
        Config::truncate();

        $directory = public_path() . '/uploads/configs';
        if (is_dir($directory) != true) {
            File::makeDirectory($directory, $mode = 0755, true);
        }

        File::copy(public_path('images/cms_logo.png'), public_path('uploads/configs/cms_logo.png'));
        File::copy(public_path('images/fav_icon.png'), public_path('uploads/configs/fav_icon.png'));

        $configs = [
            [
                'label' => 'CMS Title',
                'slug' => 'cms-title',
                'type' => 'text',
                'value_en' => 'NAERC',
                'value_np' => 'एनएईआरसी',
            ],
            [
                'label' => 'CMS Logo',
                'slug' => 'cms-logo',
                'type' => 'file',
                'value_en' => 'cms_logo.png',
                'value_np' => '',
            ],
            [
                'label' => 'Fav-Icon',
                'slug' => 'fav-icon',
                'type' => 'file',
                'value_en' => 'fav_icon.png',
                'value_np' => '',

            ],
            [
                'label' => 'Company Name',
                'slug' => 'company-name',
                'type' => 'text',
                'value_en' => 'Nepal Agriculture Environment Research Center',
                'value_np' => 'राष्ट्रिय कृषि वातावरण अनुसन्धान केन्द्र',
            ],
            [
                'label' => 'Google Location',
                'slug' => 'google-location',
                'type' => 'text',
                'value_en' => 'M8H7+VC Lalitpur',
                'value_np' => '',

            ],
            [
                'label' => 'Contact Number',
                'slug' => 'contact-number',
                'type' => 'text',
                'value_en' => '+977-1-5423041',
                'value_np' => '+९७७-१-५४२३०४१',
            ],
            [
                'label' => 'Email',
                'slug' => 'email',
                'type' => 'text',
                'value_en' => 'env.narc@gov.np',
                'value_np' => '',

            ],
            [
                'label' => 'Organization Name',
                'slug' => 'organization-name',
                'type' => 'text',
                'value_en' => 'Nepal Agriculture Environment Research Center',
                'value_np' => 'राष्ट्रिय कृषि वातावरण अनुसन्धान केन्द्र',

            ],
            [
                'label' => 'Location',
                'slug' => 'location',
                'type' => 'text',
                'value_en' => 'Khumaltar, Lalitpur, Nepal',
                'value_np' => 'खुमलटार, ललितपुर, नेपाल',
            ],
            [
                'label' => 'Iframe',
                'slug' => 'iframe',
                'type' => 'text',
                'value_en' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.999287524881!2d85.3145638150614!3d27.705598032142205!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb191b2c9b07e7%3A0x317dbcb275521b68!2sNational%20Agriculture%20Research%20Council!5e0!3m2!1sen!2snp!4v123456789',
                'value_np' => '',

            ],
            [
                'label' => 'Slogan',
                'slug' => 'slogan',
                'type' => 'text',
                'value_en' => 'Achieving sustainability through better management and climate resilient agriculture',
                'value_np' => 'दिगो कृषि का लागि जलवायु मैत्री कृषि प्रविधि',
            ],
            [
                'label' => 'Summer Date Range',
                'slug' => 'summer-date-range',
                'type' => 'text',
                'value_en' => 'Magh 16 to Kartik 15',
                'value_np' => 'माघ १६ देखि कात्तिक १५ सम्म',

            ],
            [
                'label' => 'Summer Hours (Sun - Thu)',
                'slug' => 'summer-hours-sun---thu',
                'type' => 'text',
                'value_en' => '10:00 A.M. - 5:00 P.M.',
                'value_np' => '१०:०० ए.एम. - ५:०० पी.एम.',

            ],
            [
                'label' => 'Summer Hours (Fri)',
                'slug' => 'summer-hours-fri',
                'type' => 'text',
                'value_en' => '10:00 A.M. - 3:00 P.M.',
                'value_np' => '१०:०० ए.एम. - ३:०० पी.एम.',

            ],
            [
                'label' => 'Winter Date Range',
                'slug' => 'winter-date-range',
                'type' => 'text',
                'value_en' => 'Kartik 16 to Magh 15',
                'value_np' => 'कात्तिक १६ देखि माघ १५ सम्म',

            ],
            [
                'label' => 'Winter Hours (Sun - Thu)',
                'slug' => 'winter-hours-sun---thu',
                'type' => 'text',
                'value_en' => '10:00 A.M. - 4:00 P.M.',
                'value_np' => '१०:०० ए.एम. - ४:०० पी.एम.',

            ],
            [
                'label' => 'Winter Hours (Fri)',
                'slug' => 'winter-hours-fri',
                'type' => 'text',
                'value_en' => '10:00 A.M. - 3:00 P.M.',
                'value_np' => '१०:०० ए.एम. - ३:०० पी.एम.',

            ],

        ];

        $this->model->truncate();

        foreach ($configs as $config) {
            $this->model->updateOrCreate([
                'label' => $config['label'],
                'slug' => $config['slug'],
                'type' => $config['type'],
                'value_en' => $config['value_en'],
                'value_np' => $config['value_np'] ?? null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
