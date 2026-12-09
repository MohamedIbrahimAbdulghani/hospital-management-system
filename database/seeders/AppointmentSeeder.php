<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        AppointmentTranslation::truncate();
        Appointment::truncate();
        Schema::enableForeignKeyConstraints();

        $days = [
            ['ar' => 'السبت',    'en' => 'Saturday'],
            ['ar' => 'الأحد',    'en' => 'Sunday'],
            ['ar' => 'الاثنين',  'en' => 'Monday'],
            ['ar' => 'الثلاثاء', 'en' => 'Tuesday'],
            ['ar' => 'الأربعاء', 'en' => 'Wednesday'],
            ['ar' => 'الخميس',   'en' => 'Thursday'],
            ['ar' => 'الجمعة',   'en' => 'Friday'],
        ];

        foreach ($days as $day) {
            $item = new Appointment();
            $item->translateOrNew('ar')->name = $day['ar'];
            $item->translateOrNew('en')->name = $day['en'];
            $item->save();
        }
    }
}
