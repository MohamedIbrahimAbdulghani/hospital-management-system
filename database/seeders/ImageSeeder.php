<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Image;
use App\Models\Doctor;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Image::factory()->count(10)->create();
                // نمسح الصور الوهمية القديمة
        Image::truncate();

        // كل دكتور ياخد الصورة الافتراضية لحد ما يرفع صورته
        Doctor::all()->each(function ($doctor) {
            Image::create([
                'file_name'      => 'doctor_default.png',
                'imageable_id'   => $doctor->id,
                'imageable_type' => Doctor::class,
            ]);
        });
    }
}