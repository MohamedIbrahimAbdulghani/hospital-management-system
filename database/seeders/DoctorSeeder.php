<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Appointment;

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
                'rating' => 5.00,
                'license_number' => 'DOC-9982',
                'sort_order' => 1,
                'ar' => [
                    'name' => 'د. محمد يوسف',
                    'title' => 'استشاري أول أمراض القلب والأوعية الدموية',
                    'bio' => 'استشاري أمراض القلب والأوعية الدموية بخبرة تزيد عن 15 عاماً، متخصص في القسطرة التداخلية وعلاج أمراض الشرايين التاجية.',
                ],
                'en' => [
                    'name' => 'Dr. Mohamed Youssef',
                    'title' => 'Senior Consultant Cardiologist',
                    'bio' => 'Senior Consultant in Cardiovascular Medicine with over 15 years of experience in interventional cardiology and coronary care.',
                ],
            ],
            [
                'email' => 'dr.ahmed@hospital.com',
                'password' => '123',
                'section_en' => 'Cardiology & Cardiac Surgery',
                'experience_years' => 18,
                'rating' => 4.95,
                'license_number' => 'DOC-9983',
                'sort_order' => 1,
                'ar' => [
                    'name' => 'د. أحمد مصطفى الكردي',
                    'title' => 'استشاري أول جراحة القلب المفتوح',
                    'bio' => 'زميل الكلية الملكية للجراحين في إنجلترا، خبير جراحات القلب المفتوح وتبديل الصمامات وزراعة الشرايين.',
                ],
                'en' => [
                    'name' => 'Dr. Ahmed Mustafa',
                    'title' => 'Senior Consultant Cardiothoracic Surgeon',
                    'bio' => 'Fellow of the Royal College of Surgeons (FRCS), specialist in open-heart surgery, valve replacements, and coronary bypass.',
                ],
            ],
            [
                'email' => 'dr.sara@hospital.com',
                'password' => '123',
                'section_en' => 'Ophthalmology & LASIK',
                'experience_years' => 14,
                'rating' => 4.90,
                'license_number' => 'DOC-9984',
                'sort_order' => 2,
                'ar' => [
                    'name' => 'د. سارة خالد المنصوري',
                    'title' => 'استشارية طب وجراحة العيون والليزك',
                    'bio' => 'استشارية جراحات القرنية وتصحيح عيوب الإبصار بالفيمتو-ليزك وزمالة البورد الأوروبي لطب العيون.',
                ],
                'en' => [
                    'name' => 'Dr. Sara Al-Mansoor',
                    'title' => 'Consultant Ophthalmologist & Refractive Surgeon',
                    'bio' => 'Specialist in cornea surgery, Femto-LASIK vision correction, and Fellow of the European Board of Ophthalmology (FEBO).',
                ],
            ],
            [
                'email' => 'dr.mahmoud@hospital.com',
                'password' => '123',
                'section_en' => 'Orthopedics & Spine Center',
                'experience_years' => 20,
                'rating' => 4.98,
                'license_number' => 'DOC-9985',
                'sort_order' => 3,
                'ar' => [
                    'name' => 'د. محمود حسن الهواري',
                    'title' => 'استشاري جراحة العظام والمفاصل والعمود الفقري',
                    'bio' => 'متخصص في تبديل المفاصل الصناعية بالتقنية الروبوتية وعلاج الكسور المعقدة وإصابات الرباط الصليبي.',
                ],
                'en' => [
                    'name' => 'Dr. Mahmoud El-Hawary',
                    'title' => 'Senior Orthopedic & Robotic Joint Surgeon',
                    'bio' => 'Pioneer in robotic-assisted joint arthroplasty, complex trauma management, and sports knee ligament reconstruction.',
                ],
            ],
            [
                'email' => 'dr.mona@hospital.com',
                'password' => '123',
                'section_en' => 'Pediatrics & NICU',
                'experience_years' => 16,
                'rating' => 4.88,
                'license_number' => 'DOC-9986',
                'sort_order' => 4,
                'ar' => [
                    'name' => 'د. منى عبد الرحمن زكي',
                    'title' => 'استشارية طب الأطفال وحديثي الولادة',
                    'bio' => 'رئيسة وحدة المبتسرين والعناية الفائقة لحديثي الولادة، البورد الأمريكي في طب الأطفال والرعاية الحرجة.',
                ],
                'en' => [
                    'name' => 'Dr. Mona Abdulrahman',
                    'title' => 'Consultant Pediatrician & Neonatologist',
                    'bio' => 'Head of NICU & Pediatric Intensive Care, American Board Certified in Pediatrics and Neonatal-Perinatal Medicine.',
                ],
            ],
            [
                'email' => 'dr.karim@hospital.com',
                'password' => '123',
                'section_en' => 'Neurology & Neurosurgery',
                'experience_years' => 19,
                'rating' => 4.96,
                'license_number' => 'DOC-9987',
                'sort_order' => 5,
                'ar' => [
                    'name' => 'د. كريم عبد العزيز الشناوي',
                    'title' => 'استشاري جراحة المخ والأعصاب والميكروسكوب',
                    'bio' => 'عضو الجمعية الدولية لجراحة المخ والأعصاب، رائد عمليات استئصال الأورام الدقيقة تحت المراقبة العصبية اللحظية.',
                ],
                'en' => [
                    'name' => 'Dr. Karim El-Shennawy',
                    'title' => 'Senior Consultant Neurosurgeon',
                    'bio' => 'Member of the World Federation of Neurosurgical Societies, leading specialist in microscopic tumor resections and spinal navigation.',
                ],
            ],
            [
                'email' => 'dr.rania@hospital.com',
                'password' => '123',
                'section_en' => 'Dermatology & Aesthetic Care',
                'experience_years' => 12,
                'rating' => 4.85,
                'license_number' => 'DOC-9988',
                'sort_order' => 6,
                'ar' => [
                    'name' => 'د. رانيا إبراهيم الدسوقي',
                    'title' => 'استشارية الأمراض الجلدية والعلاج بالليزر',
                    'bio' => 'خبرة واسعة في استخدام تقنيات الفراكشنال ليزر وحقن الميزوثيرابي وتجديد نضارة البشرة وعلاج الحالات المستعصية.',
                ],
                'en' => [
                    'name' => 'Dr. Rania El-Desouky',
                    'title' => 'Consultant Dermatologist & Laser Specialist',
                    'bio' => 'Extensive expertise in fractional laser technologies, cosmetic anti-aging injectables, and advanced chronic dermatitis therapies.',
                ],
            ],
            [
                'email' => 'dr.tarek@hospital.com',
                'password' => '123',
                'section_en' => 'General & Laparoscopic Surgery',
                'experience_years' => 17,
                'rating' => 4.92,
                'license_number' => 'DOC-9989',
                'sort_order' => 7,
                'ar' => [
                    'name' => 'د. طارق سامي الفقي',
                    'title' => 'استشاري الجراحة العامة وجراحات السمنة بالمناظير',
                    'bio' => 'عضو الفيدرالية الدولية لجراحة السمنة ومناظير الجهاز الهضمي، أجرى أكثر من 3000 عملية ناجحة بالمناظير المتطورة.',
                ],
                'en' => [
                    'name' => 'Dr. Tarek El-Feqy',
                    'title' => 'Senior Consultant Laparoscopic & Bariatric Surgeon',
                    'bio' => 'Member of IFSO, with over 3,000 successful minimally invasive laparoscopic and advanced metabolic procedures.',
                ],
            ],
            [
                'email' => 'dr.noha@hospital.com',
                'password' => '123',
                'section_en' => 'Obstetrics, Gynecology & IVF',
                'experience_years' => 15,
                'rating' => 4.94,
                'license_number' => 'DOC-9990',
                'sort_order' => 8,
                'ar' => [
                    'name' => 'د. نهى فاروق الباز',
                    'title' => 'استشارية النساء والتوليد وعلاج العقم وأطفال الأنابيب',
                    'bio' => 'متخصصة في متابعة حالات الحمل الحرجة، الولادات الطبيعية بدون ألم، وتقنيات الإخصاب المساعد المجهري الحديثة.',
                ],
                'en' => [
                    'name' => 'Dr. Noha El-Baz',
                    'title' => 'Consultant Obstetrician, Gynecologist & IVF Specialist',
                    'bio' => 'Expert in high-risk pregnancy monitoring, painless physiological labor, and modern assisted reproduction technologies.',
                ],
            ],
        ];


        $appointments = Appointment::all();

        foreach ($doctorsData as $doc) {
            $user = User::firstOrNew([
                'email' => $doc['email'],
            ]);

            $user->name = $doc['ar']['name'];
            $user->password = Hash::make($doc['password'] ?? '123');
            $user->role = 'doctor';
            $user->status = true;

            // Generate phone using UserFactory if missing
            if (blank($user->phone)) {
                $user->phone = User::factory()->make()->phone;
            }

            $user->save();

            // Assign role if spatie/permission is used
            if (method_exists($user, 'assignRole')) {
                try {
                    $user->assignRole('doctor');
                } catch (\Throwable $e) {
                    // Ignore if role already assigned or missing
                }
            }

            $section = Section::whereTranslation('name', $doc['section_en'], 'en')->first()
                ?? Section::first();

            $doctor = Doctor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'section_id' => $section?->id,
                    'license_number' => $doc['license_number'] ?? ('DOC-' . rand(1000, 9999)),
                    'experience_years' => $doc['experience_years'],
                    'rating' => $doc['rating'],
                    'status' => true,
                    'sort_order' => $doc['sort_order'],
                    'ar' => $doc['ar'],
                    'en' => $doc['en'],
                ]
            );

            if ($appointments->isNotEmpty()) {
                $days = $appointments->random(min(rand(2, 4), $appointments->count()));
                $doctor->appointments()->sync($days->pluck('id'));
            }
        }
    }
}