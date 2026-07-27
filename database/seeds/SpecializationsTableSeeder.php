<?php

use App\Models\Specialization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecializationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('specializations')->delete();

        DB::table('specializations')->insert([
            ['name' => json_encode(['en' => 'Mathematics', 'ar' => 'رياضيات'])],
            ['name' => json_encode(['en' => 'Science', 'ar' => 'علوم'])],
            ['name' => json_encode(['en' => 'English', 'ar' => 'انجليزي'])],
            ['name' => json_encode(['en' => 'Physics', 'ar' => 'فيزياء'])],
            ['name' => json_encode(['en' => 'Chemistry', 'ar' => 'كيمياء'])],
            ['name' => json_encode(['en' => 'Arabic', 'ar' => 'اللغة العربية'])],
            ['name' => json_encode(['en' => 'Computer Science', 'ar' => 'المعلوماتية'])],
            ['name' => json_encode(['en' => 'French', 'ar' => 'اللغة الفرنسية'])],
            ['name' => json_encode(['en' => 'History', 'ar' => 'تاريخ'])],
            ['name' => json_encode(['en' => 'Geography', 'ar' => 'جغرافيا'])],
            ['name' => json_encode(['en' => 'Religion', 'ar' => 'ديانة'])],
            ['name' => json_encode(['en' => 'Philosophy', 'ar' => 'فلسفة'])],
        ]);
    }
}
