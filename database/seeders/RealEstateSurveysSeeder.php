<?php

namespace Database\Seeders;

use App\Models\Survey;
use Illuminate\Database\Seeder;

class RealEstateSurveysSeeder extends Seeder
{
    public function run()
    {
        Survey::seedRecommended(false);
    }
}
