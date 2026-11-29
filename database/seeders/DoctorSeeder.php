<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctorsData = [
            [
                'email' => 'doctor@hospital.com',
                'password' => '123',
                'section_en' => 'Cardiology & Cardiac Surgery',
                'experience_years' => 15,
                'consultation_fee' => 300.00,
                'rating' => 5.00,
                '' => 'Dashboard/img/faces/1.jpg',
                'license_number' => 'DOC-9982',
                'sort_order' => 1,
                'ar' => [
                    'name' => 'د. محمد يوسف',
                    'title' => 'استشاري أول أمراض القلب والأوعية الدموية',
                    'bio' => 'استشاري أمراض القلب والأوعية الدموية بخبرة تزيد عن 15 عاماً، متخصص في القسطرة التداخلية وعلاج أمراض الشرايين التاجية.',
                    'appointments' => 'السبت - الأربعاء (09:00 ص - 03:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Mohamed Youssef',
                    'title' => 'Senior Consultant Cardiologist',
                    'bio' => 'Senior Consultant in Cardiovascular Medicine with over 15 years of experience in interventional cardiology and coronary care.',
                    'appointments' => 'Sat - Wed (09:00 AM - 03:00 PM)',
                ],
            ],
            [
                'email' => 'dr.ahmed@hospital.com',
                'password' => '123',
                'section_en' => 'Cardiology & Cardiac Surgery',
                'experience_years' => 18,
                'consultation_fee' => 450.00,
                'rating' => 4.95,
                'license_number' => 'DOC-9983',
                'sort_order' => 1,
                'ar' => [
                    'name' => 'د. أحمد مصطفى الكردي',
                    'title' => 'استشاري أول جراحة القلب المفتوح',
                    'bio' => 'زميل الكلية الملكية للجراحين في إنجلترا، خبير جراحات القلب المفتوح وتبديل الصمامات وزراعة الشرايين.',
                    'appointments' => 'الأحد - الخميس (10:00 ص - 04:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Ahmed Mustafa',
                    'title' => 'Senior Consultant Cardiothoracic Surgeon',
                    'bio' => 'Fellow of the Royal College of Surgeons (FRCS), specialist in open-heart surgery, valve replacements, and coronary bypass.',
                    'appointments' => 'Sun - Thu (10:00 AM - 04:00 PM)',
                ],
            ],
            [
                'email' => 'dr.sara@hospital.com',
                'password' => '123',
                'section_en' => 'Ophthalmology & LASIK',
                'experience_years' => 14,
                'consultation_fee' => 380.00,
                'rating' => 4.90,
                'license_number' => 'DOC-9984',
                'sort_order' => 2,
                'ar' => [
                    'name' => 'د. سارة خالد المنصوري',
                    'title' => 'استشارية طب وجراحة العيون والليزك',
                    'bio' => 'استشارية جراحات القرنية وتصحيح عيوب الإبصار بالفيمتو-ليزك وزمالة البورد الأوروبي لطب العيون.',
                    'appointments' => 'السبت، الإثنين، الأربعاء (12:00 م - 06:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Sara Al-Mansoor',
                    'title' => 'Consultant Ophthalmologist & Refractive Surgeon',
                    'bio' => 'Specialist in cornea surgery, Femto-LASIK vision correction, and Fellow of the European Board of Ophthalmology (FEBO).',
                    'appointments' => 'Sat, Mon, Wed (12:00 PM - 06:00 PM)',
                ],
            ],
            [
                'email' => 'dr.mahmoud@hospital.com',
                'password' => '123',
                'section_en' => 'Orthopedics & Spine Center',
                'experience_years' => 20,
                'consultation_fee' => 500.00,
                'rating' => 4.98,
                'license_number' => 'DOC-9985',
                'sort_order' => 3,
                'ar' => [
                    'name' => 'د. محمود حسن الهواري',
                    'title' => 'استشاري جراحة العظام والمفاصل والعمود الفقري',
                    'bio' => 'متخصص في تبديل المفاصل الصناعية بالتقنية الروبوتية وعلاج الكسور المعقدة وإصابات الرباط الصليبي.',
                    'appointments' => 'السبت - الخميس (01:00 م - 08:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Mahmoud El-Hawary',
                    'title' => 'Senior Orthopedic & Robotic Joint Surgeon',
                    'bio' => 'Pioneer in robotic-assisted joint arthroplasty, complex trauma management, and sports knee ligament reconstruction.',
                    'appointments' => 'Sat - Thu (01:00 PM - 08:00 PM)',
                ],
            ],
            [
                'email' => 'dr.mona@hospital.com',
                'password' => '123',
                'section_en' => 'Pediatrics & NICU',
                'experience_years' => 16,
                'consultation_fee' => 350.00,
                'rating' => 4.88,
                'license_number' => 'DOC-9986',
                'sort_order' => 4,
                'ar' => [
                    'name' => 'د. منى عبد الرحمن زكي',
                    'title' => 'استشارية طب الأطفال وحديثي الولادة',
                    'bio' => 'رئيسة وحدة المبتسرين والعناية الفائقة لحديثي الولادة، البورد الأمريكي في طب الأطفال والرعاية الحرجة.',
                    'appointments' => 'طوال أيام الأسبوع عدا الجمعة (08:00 ص - 02:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Mona Abdulrahman',
                    'title' => 'Consultant Pediatrician & Neonatologist',
                    'bio' => 'Head of NICU & Pediatric Intensive Care, American Board Certified in Pediatrics and Neonatal-Perinatal Medicine.',
                    'appointments' => 'Daily except Friday (08:00 AM - 02:00 PM)',
                ],
            ],
            [
                'email' => 'dr.karim@hospital.com',
                'password' => '123',
                'section_en' => 'Neurology & Neurosurgery',
                'experience_years' => 19,
                'consultation_fee' => 550.00,
                'rating' => 4.96,
                'license_number' => 'DOC-9987',
                'sort_order' => 5,
                'ar' => [
                    'name' => 'د. كريم عبد العزيز الشناوي',
                    'title' => 'استشاري جراحة المخ والأعصاب والميكروسكوب',
                    'bio' => 'عضو الجمعية الدولية لجراحة المخ والأعصاب، رائد عمليات استئصال الأورام الدقيقة تحت المراقبة العصبية اللحظية.',
                    'appointments' => 'الأحد، الثلاثاء، الخميس (02:00 م - 09:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Karim El-Shennawy',
                    'title' => 'Senior Consultant Neurosurgeon',
                    'bio' => 'Member of the World Federation of Neurosurgical Societies, leading specialist in microscopic tumor resections and spinal navigation.',
                    'appointments' => 'Sun, Tue, Thu (02:00 PM - 09:00 PM)',
                ],
            ],
            [
                'email' => 'dr.rania@hospital.com',
                'password' => '123',
                'section_en' => 'Dermatology & Aesthetic Care',
                'experience_years' => 12,
                'consultation_fee' => 320.00,
                'rating' => 4.85,
                'license_number' => 'DOC-9988',
                'sort_order' => 6,
                'ar' => [
                    'name' => 'د. رانيا إبراهيم الدسوقي',
                    'title' => 'استشارية الأمراض الجلدية والعلاج بالليزر',
                    'bio' => 'خبرة واسعة في استخدام تقنيات الفراكشنال ليزر وحقن الميزوثيرابي وتجديد نضارة البشرة وعلاج الحالات المستعصية.',
                    'appointments' => 'السبت - الأربعاء (11:00 ص - 07:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Rania El-Desouky',
                    'title' => 'Consultant Dermatologist & Laser Specialist',
                    'bio' => 'Extensive expertise in fractional laser technologies, cosmetic anti-aging injectables, and advanced chronic dermatitis therapies.',
                    'appointments' => 'Sat - Wed (11:00 AM - 07:00 PM)',
                ],
            ],
            [
                'email' => 'dr.tarek@hospital.com',
                'password' => '123',
                'section_en' => 'General & Laparoscopic Surgery',
                'experience_years' => 17,
                'consultation_fee' => 420.00,
                'rating' => 4.92,
                'license_number' => 'DOC-9989',
                'sort_order' => 7,
                'ar' => [
                    'name' => 'د. طارق سامي الفقي',
                    'title' => 'استشاري الجراحة العامة وجراحات السمنة بالمناظير',
                    'bio' => 'عضو الفيدرالية الدولية لجراحة السمنة ومناظير الجهاز الهضمي، أجرى أكثر من 3000 عملية ناجحة بالمناظير المتطورة.',
                    'appointments' => 'السبت، الإثنين، الخميس (09:00 ص - 03:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Tarek El-Feqy',
                    'title' => 'Senior Consultant Laparoscopic & Bariatric Surgeon',
                    'bio' => 'Member of IFSO, with over 3,000 successful minimally invasive laparoscopic and advanced metabolic procedures.',
                    'appointments' => 'Sat, Mon, Thu (09:00 AM - 03:00 PM)',
                ],
            ],
            [
                'email' => 'dr.noha@hospital.com',
                'password' => '123',
                'section_en' => 'Obstetrics, Gynecology & IVF',
                'experience_years' => 15,
                'consultation_fee' => 400.00,
                'rating' => 4.94,
                'license_number' => 'DOC-9990',
                'sort_order' => 8,
                'ar' => [
                    'name' => 'د. نهى فاروق الباز',
                    'title' => 'استشارية النساء والتوليد وعلاج العقم وأطفال الأنابيب',
                    'bio' => 'متخصصة في متابعة حالات الحمل الحرجة، الولادات الطبيعية بدون ألم، وتقنيات الإخصاب المساعد المجهري الحديثة.',
                    'appointments' => 'الأحد - الخميس (10:00 ص - 05:00 م)',
                ],
                'en' => [
                    'name' => 'Dr. Noha El-Baz',
                    'title' => 'Consultant Obstetrician, Gynecologist & IVF Specialist',
                    'bio' => 'Expert in high-risk pregnancy monitoring, painless physiological labor, and modern assisted reproduction technologies.',
                    'appointments' => 'Sun - Thu (10:00 AM - 05:00 PM)',
                ],
            ],
        ];

        foreach ($doctorsData as $doc) {
            $user = User::updateOrCreate(
                ['email' => $doc['email']],
                [
                    'name' => $doc['ar']['name'],
                    'password' => Hash::make($doc['password'] ?? '123'),
                    'role' => 'doctor',
                    'is_active' => true,
                ]
            );

            // Assign role if spatie/permission is used
            if (method_exists($user, 'assignRole')) {
                try {
                    $user->assignRole('doctor');
                } catch (\Throwable $e) {
                    // Ignore if role already assigned or missing
                }
            }

            $section = Section::whereTranslation('name', $doc['section_en'] ?? $doc['section_en'], 'en')->first()
                ?? Section::first();

            $doctor = Doctor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'section_id' => $section?->id,
                    'license_number' => $doc['license_number'] ?? ('DOC-' . rand(1000, 9999)),
                    'experience_years' => $doc['experience_years'],
                    'consultation_fee' => $doc['consultation_fee'],
                    'rating' => $doc['rating'],
                    'is_available' => true,
                    'appointments_per_day' => 20,
                    'sort_order' => $doc['sort_order'],
                    'ar' => $doc['ar'],
                    'en' => $doc['en'],
                ]
            );
        }
    }
}
