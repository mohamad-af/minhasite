<?php

namespace Database\Seeders;

use App\Models\JobListing;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'مهندس برمجيات Software Engineer',
                'excerpt' => 'فرصة عمل لمهندس برمجيات في شركة تقنية مع إمكانية العمل الهجين.',
                'description' => "تبحث الشركة عن مهندس برمجيات للانضمام إلى فريق تطوير المنتجات الرقمية. الدور يشمل بناء واجهات وخدمات خلفية، والمشاركة في مراجعة الكود وتحسين الأداء.",
                'requirements' => "خبرة لا تقل عن سنتين في تطوير الويب\nإجادة JavaScript أو PHP أو Python\nفهم قواعد البيانات وواجهات API\nالقدرة على العمل ضمن فريق\nمستوى جيد في اللغة الإنجليزية",
                'company' => 'شركات تقنية عبر لينكدإن',
                'location' => 'الإمارات',
                'workplace_type' => 'hybrid',
                'employment_type' => 'full_time',
                'experience_level' => 'mid',
                'salary' => 'حسب الخبرة',
                'deadline' => now()->addMonths(1)->toDateString(),
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=Software%20Engineer&location=United%20Arab%20Emirates',
                'image_url' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'محلل بيانات Data Analyst',
                'excerpt' => 'وظيفة تحليل بيانات لاستخراج الرؤى ودعم قرارات الأعمال.',
                'description' => "الدور مناسب لمن يجيد التعامل مع البيانات وإعداد التقارير ولوحات المتابعة. ستعمل مع فرق التسويق والمبيعات والإدارة لتحويل الأرقام إلى قرارات واضحة.",
                'requirements' => "خبرة في Excel وSQL\nمعرفة بأدوات التصور مثل Power BI أو Tableau\nقدرة على تفسير البيانات وكتابة ملخصات واضحة\nشهادة جامعية في تخصص ذي صلة",
                'company' => 'شركات في السعودية عبر لينكدإن',
                'location' => 'السعودية',
                'workplace_type' => 'onsite',
                'employment_type' => 'full_time',
                'experience_level' => 'entry',
                'salary' => 'يحدد بعد المقابلة',
                'deadline' => now()->addWeeks(5)->toDateString(),
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=Data%20Analyst&location=Saudi%20Arabia',
                'image_url' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'مصمم واجهات UI/UX Designer',
                'excerpt' => 'تصميم تجارب استخدام وواجهات رقمية لتطبيقات ومواقع حديثة.',
                'description' => "نبحث عن مصمم UI/UX يهتم بتفاصيل التجربة، ويجيد تحويل المتطلبات إلى شاشات واضحة وسهلة الاستخدام، مع التعاون مع فرق المنتج والتطوير.",
                'requirements' => "معرض أعمال يوضح مشاريع واجهات سابقة\nإجادة Figma\nفهم أساسيات تجربة المستخدم\nالقدرة على استقبال الملاحظات وتطوير التصميم",
                'company' => 'استوديوهات رقمية عبر لينكدإن',
                'location' => 'عن بُعد',
                'workplace_type' => 'remote',
                'employment_type' => 'full_time',
                'experience_level' => 'mid',
                'salary' => 'عن بُعد حسب الاتفاق',
                'deadline' => now()->addMonths(2)->toDateString(),
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=UI%20UX%20Designer&f_WT=2',
                'image_url' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'أخصائي تسويق رقمي Digital Marketing',
                'excerpt' => 'إدارة الحملات الإعلانية والمحتوى وقياس أداء القنوات الرقمية.',
                'description' => "الوظيفة تشمل تخطيط الحملات على المنصات الرقمية، متابعة النتائج، وتحسين المحتوى والإعلانات للوصول إلى الجمهور المناسب.",
                'requirements' => "خبرة في إدارة الحملات الإعلانية\nمعرفة بتحليلات Google ومنصات التواصل\nمهارات كتابة محتوى تسويقي\nالقدرة على إعداد تقارير أداء دورية",
                'company' => 'شركات تسويق عبر لينكدإن',
                'location' => 'الأردن',
                'workplace_type' => 'hybrid',
                'employment_type' => 'full_time',
                'experience_level' => 'mid',
                'salary' => null,
                'deadline' => now()->addMonths(1)->toDateString(),
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=Digital%20Marketing&location=Jordan',
                'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'محاسب Accountant',
                'excerpt' => 'فرصة محاسبية لمتابعة القيود والتقارير المالية اليومية.',
                'description' => "الدور مناسب لمحاسب منظم يتابع الفواتير والمصروفات والتسويات، ويساعد في إعداد التقارير المالية الدورية وفق الإجراءات المعتمدة.",
                'requirements' => "شهادة في المحاسبة أو المالية\nخبرة عملية لا تقل عن سنة\nإجادة برامج المحاسبة وExcel\nدقة عالية في التعامل مع الأرقام",
                'company' => 'شركات ومكاتب محاسبة عبر لينكدإن',
                'location' => 'قطر',
                'workplace_type' => 'onsite',
                'employment_type' => 'full_time',
                'experience_level' => 'entry',
                'salary' => null,
                'deadline' => now()->addWeeks(6)->toDateString(),
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=Accountant&location=Qatar',
                'image_url' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
            ],
            [
                'title' => 'تدريب تطوير برمجيات Software Internship',
                'excerpt' => 'تدريب عملي لحديثي التخرج والطلاب في فرق تطوير البرمجيات.',
                'description' => "برنامج تدريبي يتيح للمبتدئين العمل على مهام حقيقية تحت إشراف مطورين ذوي خبرة، مع فرصة للتعلم وبناء معرض أعمال.",
                'requirements' => "طالب أو حديث تخرج في علوم الحاسوب أو تخصص قريب\nمعرفة أساسية بلغة برمجة واحدة على الأقل\nرغبة واضحة في التعلم\nإمكانية الالتزام بساعات التدريب",
                'company' => 'شركات تقنية عبر لينكدإن',
                'location' => 'مصر',
                'workplace_type' => 'hybrid',
                'employment_type' => 'internship',
                'experience_level' => 'internship',
                'salary' => 'تدريب بمكافأة أو بدون حسب الشركة',
                'deadline' => now()->addMonths(2)->toDateString(),
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=Software%20Internship&location=Egypt',
                'image_url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
            ],
            [
                'title' => 'مدير مشاريع Project Manager',
                'excerpt' => 'قيادة المشاريع ومتابعة الجداول الزمنية والتنسيق بين الفرق.',
                'description' => "تبحث الجهات الموظفة عن مدير مشاريع ينظم المهام، يتابع التقدم، ويتواصل مع أصحاب المصلحة لضمان تسليم العمل في الوقت والجودة المطلوبين.",
                'requirements' => "خبرة في إدارة المشاريع\nمهارات تواصل وتنظيم عالية\nالقدرة على متابعة أكثر من مشروع\nيفضل وجود شهادة مثل PMP أو ما يعادلها",
                'company' => 'شركات متعددة عبر لينكدإن',
                'location' => 'الكويت',
                'workplace_type' => 'onsite',
                'employment_type' => 'full_time',
                'experience_level' => 'senior',
                'salary' => 'حسب الخبرة',
                'deadline' => now()->addMonths(1)->toDateString(),
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=Project%20Manager&location=Kuwait',
                'image_url' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
            ],
            [
                'title' => 'خدمة عملاء Customer Success',
                'excerpt' => 'دعم العملاء ومتابعة رضاهم وحل مشكلاتهم بسرعة واحتراف.',
                'description' => "الدور يجمع بين خدمة العملاء ومتابعة الحسابات، بهدف تحسين التجربة وزيادة رضا المستخدمين عن المنتج أو الخدمة.",
                'requirements' => "مهارات تواصل ممتازة بالعربية والإنجليزية\nصبر وقدرة على حل المشكلات\nخبرة سابقة في خدمة العملاء ميزة\nالقدرة على استخدام أدوات التذاكر والبريد",
                'company' => 'شركات ناشئة عبر لينكدإن',
                'location' => 'عن بُعد',
                'workplace_type' => 'remote',
                'employment_type' => 'full_time',
                'experience_level' => 'entry',
                'salary' => null,
                'deadline' => null,
                'linkedin_url' => 'https://www.linkedin.com/jobs/search/?keywords=Customer%20Success&f_WT=2',
                'image_url' => 'https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
            ],
        ];

        foreach ($items as $item) {
            $existing = JobListing::query()->where('title', $item['title'])->first();
            $item['slug'] = $existing?->slug ?? JobListing::uniqueSlug($item['title']);
            $item['is_published'] = true;

            JobListing::query()->updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
