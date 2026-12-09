<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\SectionTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        SectionTranslation::truncate();
        Section::truncate();
        Schema::enableForeignKeyConstraints();

        $sections = [
            [
                'ar' => [
                    'name' => 'قسم أمراض وجراحة القلب',
                    'description' => 'تشخيص وعلاج أمراض القلب والشرايين، وإجراء عمليات القلب المفتوح والقسطرة.',
                ],
                'en' => [
                    'name' => 'Cardiology & Cardiac Surgery',
                    'description' => 'Diagnosis and treatment of heart and vascular diseases, including open-heart surgery and catheterization.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم جراحة المخ والأعصاب',
                    'description' => 'علاج أمراض المخ والحبل الشوكي والأعصاب، وإجراء جراحات المخ الدقيقة.',
                ],
                'en' => [
                    'name' => 'Neurology & Neurosurgery',
                    'description' => 'Treatment of brain, spinal cord and nerve disorders, with advanced neurosurgical procedures.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم طب الأطفال وحديثي الولادة',
                    'description' => 'رعاية صحية متكاملة للأطفال منذ الولادة، مع وحدة عناية مركزة للمواليد.',
                ],
                'en' => [
                    'name' => 'Pediatrics & NICU',
                    'description' => 'Complete healthcare for children from birth, with a neonatal intensive care unit.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم جراحة العظام والمفاصل',
                    'description' => 'علاج الكسور وإصابات الملاعب وتبديل المفاصل وأمراض العمود الفقري.',
                ],
                'en' => [
                    'name' => 'Orthopedics & Spine Center',
                    'description' => 'Treatment of fractures, sports injuries, joint replacement and spine disorders.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم طب وجراحة العيون والليزر',
                    'description' => 'فحص وعلاج أمراض العيون، وتصحيح النظر بالليزر، وجراحات المياه البيضاء.',
                ],
                'en' => [
                    'name' => 'Ophthalmology & LASIK',
                    'description' => 'Eye examinations and treatment, laser vision correction and cataract surgery.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم الأمراض الجلدية والتجميل',
                    'description' => 'علاج الأمراض الجلدية والحساسية، مع خدمات التجميل والليزر.',
                ],
                'en' => [
                    'name' => 'Dermatology & Aesthetic Care',
                    'description' => 'Treatment of skin conditions and allergies, with cosmetic and laser services.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم طب وجراحة الفم والأسنان',
                    'description' => 'علاج وتجميل الأسنان، وزراعة الأسنان، وجراحات الفم والوجه والفكين.',
                ],
                'en' => [
                    'name' => 'Dentistry & Maxillofacial',
                    'description' => 'Dental treatment and cosmetics, implants, and oral and maxillofacial surgery.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم الباطنة العامة والجهاز الهضمي',
                    'description' => 'تشخيص وعلاج الأمراض الباطنية وأمراض المعدة والكبد والجهاز الهضمي.',
                ],
                'en' => [
                    'name' => 'Internal Medicine & Gastroenterology',
                    'description' => 'Diagnosis and treatment of internal diseases and disorders of the stomach, liver and digestive system.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم الجراحة العامة والمناظير',
                    'description' => 'إجراء الجراحات العامة والمناظير الجراحية بأحدث التقنيات وأقل فترة تعافي.',
                ],
                'en' => [
                    'name' => 'General & Laparoscopic Surgery',
                    'description' => 'General and minimally invasive surgery using modern techniques for faster recovery.',
                ],
            ],
            [
                'ar' => [
                    'name' => 'قسم النساء والتوليد وعلاج العقم',
                    'description' => 'متابعة الحمل والولادة، وعلاج أمراض النساء، وحالات تأخر الإنجاب والحقن المجهري.',
                ],
                'en' => [
                    'name' => 'Obstetrics, Gynecology & IVF',
                    'description' => 'Pregnancy and delivery care, women\'s health treatment, and fertility and IVF services.',
                ],
            ],
        ];

        foreach ($sections as $item) {
            $sec = new Section();

            foreach (['ar', 'en'] as $locale) {
                $sec->translateOrNew($locale)->name        = $item[$locale]['name'];
                $sec->translateOrNew($locale)->description = $item[$locale]['description'];
            }

            $sec->save();
        }
    }
}
