<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'price' => 500.00,
                'status' => true,

                'ar' => [
                    'name' => 'العيادات الخارجية التخصصية',
                    'description' => 'حجز مسبق مع كبار الاستشاريين في كافة التخصصات الدقيقة مع تنظيم ذكي للمواعيد وتقليل فترات الانتظار.',
                ],

                'en' => [
                    'name' => 'Specialist Outpatient Clinics',
                    'description' => 'Seamless consultations with renowned senior consultants across medical subspecialties with smart appointment scheduling and reduced waiting times.',
                ],
            ],

            [
                'price' => 350.00,
                'status' => true,

                'ar' => [
                    'name' => 'المختبرات والتحاليل الفورية',
                    'description' => 'فحوصات مخبرية وجينية دقيقة تصدر نتائجها رقمياً في ملف المريض فور اعتمادها مع تنبيه فوري.',
                ],

                'en' => [
                    'name' => 'Point-of-Care Laboratory',
                    'description' => 'Accurate laboratory and genetic tests with results published directly to the patient digital medical record as soon as they are approved.',
                ],
            ],

            [
                'price' => 5000.00,
                'status' => true,

                'ar' => [
                    'name' => 'العناية المركزة ICU و CCU',
                    'description' => 'أسرّة مجهزة بأحدث أجهزة دعم ومراقبة المؤشرات الحيوية تحت إشراف أطباء العناية الحرجة على مدار الساعة.',
                ],

                'en' => [
                    'name' => 'Intensive & Critical Care',
                    'description' => 'Fully equipped beds with advanced life-support systems and vital signs monitoring, supervised by critical care specialists around the clock.',
                ],
            ],

            [
                'price' => 1200.00,
                'status' => true,

                'ar' => [
                    'name' => 'الأشعة والتصوير التشخيصي الرقمي',
                    'description' => 'أجهزة رنين مغناطيسي 3T وأشعة مقطعية عالية السرعة وموجات فوق صوتية لتشخيص أدق التفاصيل بأمان.',
                ],

                'en' => [
                    'name' => 'Diagnostic Imaging & Radiology',
                    'description' => 'Advanced 3T MRI scanners, high-speed CT scanners, and ultrasound systems for accurate and safe diagnosis.',
                ],
            ],

            [
                'price' => 8000.00,
                'status' => true,

                'ar' => [
                    'name' => 'جراحة اليوم الواحد والمناظير',
                    'description' => 'عمليات جراحية دقيقة بأحدث تقنيات المناظير تتيح للمريض التعافي ومغادرة المستشفى في نفس اليوم بأمان.',
                ],

                'en' => [
                    'name' => 'Day Surgery & Laparoscopy',
                    'description' => 'Advanced minimally invasive laparoscopic procedures that allow patients to recover and safely return home on the same day.',
                ],
            ],

            [
                'price' => 2500.00,
                'status' => true,

                'ar' => [
                    'name' => 'طوارئ وإسعاف القلب (24/7)',
                    'description' => 'استجابة فائقة السرعة للحوادث والأزمات القلبية مع قسطرة طارئة وأسطول سيارات إسعاف مجهزة بأحدث المعدات.',
                ],

                'en' => [
                    'name' => 'Emergency & Trauma Care (24/7)',
                    'description' => 'Rapid emergency response for accidents and cardiac emergencies, with emergency catheterization facilities and fully equipped ambulance units.',
                ],
            ],
        ];

        foreach ($services as $serviceData) {
            $service = Service::create([
                'price' => $serviceData['price'],
                'status' => $serviceData['status'],
            ]);

            $service->translateOrNew('ar')->fill($serviceData['ar']);
            $service->translateOrNew('en')->fill($serviceData['en']);

            $service->save();
        }
    }
}