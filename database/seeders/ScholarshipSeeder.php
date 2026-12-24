<?php

namespace Database\Seeders;

use App\Models\Scholarship;
use Illuminate\Database\Seeder;

class ScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'منحة الحكومة التركية Türkiye Bursları',
                'excerpt' => 'منحة ممولة بالكامل للدراسة في الجامعات التركية تشمل الرسوم والسكن والراتب الشهري.',
                'description' => "منحة Türkiye Bursları من أشهر المنح الحكومية للطلاب الدوليين. تغطي الدراسة في مختلف التخصصات والمراحل، مع سنة لغة تركية عند الحاجة، وتوفر دعماً مالياً طوال فترة الدراسة.",
                'conditions' => "أن يكون المتقدم من غير المواطنين الأتراك\nألا يتجاوز العمر 21 سنة للبكالوريوس و30 للماجستير و35 للدكتوراه\nمعدل لا يقل عن 70% للبكالوريوس و75% للدراسات العليا\nتقديم الشهادات وكشف العلامات وجواز السفر\nاجتياز المقابلة عند الترشيح",
                'benefits' => "رسوم دراسية كاملة\nراتب شهري\nسكن جامعي أو بدل سكن\nتأمين صحي\nتذكرة سفر ذهاب وعودة\nسنة تحضيرية للغة التركية",
                'country' => 'تركيا',
                'organization' => 'رئاسة الأتراك في الخارج والمجتمعات ذات الصلة',
                'degree_level' => 'any',
                'funding_type' => 'full',
                'language' => 'التركية / الإنجليزية',
                'deadline' => now()->addMonths(2)->toDateString(),
                'registration_url' => 'https://www.turkiyeburslari.gov.tr/',
                'image_url' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'منحة تشيفنينغ البريطانية Chevening',
                'excerpt' => 'منحة حكومة المملكة المتحدة لدراسة الماجستير لمدة سنة في الجامعات البريطانية.',
                'description' => "تشيفنينغ برنامج منح دراسية دولي تموله الحكومة البريطانية ويستهدف القادة المستقبليين. المنحة مخصصة لدرجة الماجستير لمدة عام واحد في أي جامعة بريطانية معتمدة.",
                'conditions' => "أن يكون المتقدم من دولة مؤهلة لتشيفنينغ\nخبرة عمل لا تقل عن سنتين\nشهادة بكالوريوس تؤهل لدراسة الماجستير في بريطانيا\nالعودة إلى بلد الإقامة لمدة سنتين بعد انتهاء المنحة\nالتقديم على ثلاث جامعات بريطانية على الأقل",
                'benefits' => "رسوم دراسية كاملة\nراتب معيشي شهري\nتذاكر سفر\nتكاليف التأشيرة\nبدل وصول ومغادرة",
                'country' => 'المملكة المتحدة',
                'organization' => 'وزارة الخارجية البريطانية',
                'degree_level' => 'master',
                'funding_type' => 'full',
                'language' => 'الإنجليزية',
                'deadline' => now()->addMonths(3)->toDateString(),
                'registration_url' => 'https://www.chevening.org/apply/',
                'image_url' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'منحة داد الألمانية DAAD',
                'excerpt' => 'منح الهيئة الألمانية للتبادل العلمي للدراسات العليا والبحث في ألمانيا.',
                'description' => "تقدم DAAD برامج منح متعددة للطلاب الدوليين، خاصة في مرحلتي الماجستير والدكتوراه. تختلف التغطية حسب البرنامج، وتشمل غالباً راتباً شهرياً ودعماً للتأمين والسفر.",
                'conditions' => "شهادة جامعية مناسبة للبرنامج المتقدم إليه\nمستوى لغة ألمانية أو إنجليزية حسب لغة الدراسة\nسيرة ذاتية أكاديمية قوية\nخطة دراسة أو بحث واضحة\nخطابات توصية حسب متطلبات البرنامج",
                'benefits' => "راتب شهري\nتأمين صحي\nبدل سفر في بعض البرامج\nدورات لغة ألمانية\nدعم أكاديمي ومتابعة",
                'country' => 'ألمانيا',
                'organization' => 'الهيئة الألمانية للتبادل العلمي DAAD',
                'degree_level' => 'master',
                'funding_type' => 'full',
                'language' => 'الألمانية / الإنجليزية',
                'deadline' => now()->addMonths(4)->toDateString(),
                'registration_url' => 'https://www.daad.de/en/studying-in-germany/scholarships/',
                'image_url' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'منحة الحكومة الصينية CSC',
                'excerpt' => 'منحة المجلس الصيني للمنح الدراسية للدراسة في الجامعات الصينية بمراحل متعددة.',
                'description' => "برنامج المنح الدراسية للحكومة الصينية يتيح للطلاب الدوليين الدراسة في جامعات صينية معتمدة. تتوفر برامج باللغة الصينية والإنجليزية في تخصصات واسعة.",
                'conditions' => "صحة جيدة وفق الفحص الطبي المعتمد\nشهادة المرحلة السابقة بتقدير جيد\nعدم تجاوز العمر المحدد لكل مرحلة\nتقديم خطة دراسية أو بحثية\nاستيفاء متطلبات الجامعة والبرنامج",
                'benefits' => "إعفاء من الرسوم الدراسية\nسكن جامعي أو بدل سكن\nراتب شهري\nتأمين طبي شامل",
                'country' => 'الصين',
                'organization' => 'المجلس الصيني للمنح الدراسية',
                'degree_level' => 'any',
                'funding_type' => 'full',
                'language' => 'الصينية / الإنجليزية',
                'deadline' => now()->addMonths(2)->toDateString(),
                'registration_url' => 'https://www.campuschina.org/',
                'image_url' => 'https://images.unsplash.com/photo-1508804185872-d7badad00f7d?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'منحة الحكومة اليابانية MEXT',
                'excerpt' => 'منحة وزارة التعليم اليابانية للدراسة الجامعية والعليا والبحث في اليابان.',
                'description' => "منحة MEXT من أقوى المنح الحكومية للدراسة في اليابان. تشمل برامج البكالوريوس والماجستير والدكتوراه، مع سنة لغة يابانية للطلاب الذين يحتاجون إليها.",
                'conditions' => "جنسية دولة لديها علاقات دبلوماسية مع اليابان\nالعمر حسب المرحلة الدراسية المعلن عنها\nمؤهل أكاديمي يعادل المرحلة المطلوبة في اليابان\nالاستعداد لدراسة اللغة اليابانية\nاجتياز الاختبارات والمقابلة في السفارة",
                'benefits' => "رسوم دراسية كاملة\nراتب شهري\nتذاكر طيران\nسنة تحضيرية للغة اليابانية",
                'country' => 'اليابان',
                'organization' => 'وزارة التعليم اليابانية MEXT',
                'degree_level' => 'any',
                'funding_type' => 'full',
                'language' => 'اليابانية / الإنجليزية',
                'deadline' => now()->addMonths(5)->toDateString(),
                'registration_url' => 'https://www.studyinjapan.go.jp/en/planning/scholarships/mext-scholarships/',
                'image_url' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'منحة فولبرايت Fulbright',
                'excerpt' => 'برنامج التبادل الأمريكي الأشهر لدراسة الماجستير والدكتوراه والبحث في الولايات المتحدة.',
                'description' => "فولبرايت برنامج دولي للتبادل التعليمي والثقافي. يتيح للطلاب والباحثين الدراسة أو إجراء بحث في الجامعات الأمريكية، مع تركيز على التميز الأكاديمي والقيادة.",
                'conditions' => "جنسية أو إقامة في دولة مشاركة بالبرنامج\nشهادة بكالوريوس للمتقدمين للماجستير\nمستوى لغة إنجليزية قوي وغالباً TOEFL أو IELTS\nخطة دراسية أو بحثية واضحة\nالتزام بالعودة بعد انتهاء البرنامج حسب شروط الدولة",
                'benefits' => "رسوم دراسية\nراتب معيشي\nتأمين صحي\nتذاكر سفر\nدعم للتأشيرة والأنشطة الثقافية",
                'country' => 'الولايات المتحدة',
                'organization' => 'برنامج فولبرايت',
                'degree_level' => 'master',
                'funding_type' => 'full',
                'language' => 'الإنجليزية',
                'deadline' => now()->addMonths(3)->toDateString(),
                'registration_url' => 'https://foreign.fulbrightonline.org/',
                'image_url' => 'https://images.unsplash.com/photo-1485738422979-f5c462d49f74?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => true,
            ],
            [
                'title' => 'منحة إيراسموس موندوس Erasmus Mundus',
                'excerpt' => 'منح ماجستير مشتركة للدراسة في أكثر من جامعة أوروبية ضمن برنامج واحد.',
                'description' => "إيراسموس موندوس يقدم برامج ماجستير مشتركة عالية التنافسية، يدرس فيها الطالب في جامعتين أوروبيتين على الأقل. المنحة ممولة بالكامل للمتفوقين من مختلف دول العالم.",
                'conditions' => "شهادة بكالوريوس أو ما يعادلها\nاستيفاء شروط البرنامج المختار\nمستوى لغة يناسب لغة التدريس\nسيرة ذاتية ورسالة دافع قوية\nالتقديم مباشرة على البرنامج قبل الموعد النهائي",
                'benefits' => "رسوم دراسية كاملة\nراتب شهري\nبدل سفر وتنقل\nتأمين صحي\nفرصة الدراسة في أكثر من دولة أوروبية",
                'country' => 'أوروبا',
                'organization' => 'الاتحاد الأوروبي',
                'degree_level' => 'master',
                'funding_type' => 'full',
                'language' => 'الإنجليزية غالباً',
                'deadline' => now()->addMonths(1)->toDateString(),
                'registration_url' => 'https://www.eacea.ec.europa.eu/scholarships/erasmus-mundus-catalogue_en',
                'image_url' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
            ],
            [
                'title' => 'منحة الحكومة المجرية Stipendium Hungaricum',
                'excerpt' => 'منحة حكومية للدراسة في الجامعات المجرية بمراحل البكالوريوس والماجستير والدكتوراه.',
                'description' => "Stipendium Hungaricum برنامج منح حكومي مجري يستقبل طلاباً من دول شريكة. يوفر الدراسة في تخصصات متعددة مع دعم للسكن والمعيشة والتأمين.",
                'conditions' => "أن يكون المتقدم من دولة شريكة في البرنامج\nاستيفاء شروط القبول في الجامعة المجرية\nإجادة لغة الدراسة المطلوبة\nتقديم الوثائق الأكاديمية مترجمة عند الحاجة\nاجتياز إجراءات الترشيح حسب الدولة",
                'benefits' => "إعفاء من الرسوم الدراسية\nراتب شهري\nسكن أو بدل سكن\nتأمين صحي",
                'country' => 'المجر',
                'organization' => 'Tempus Public Foundation',
                'degree_level' => 'any',
                'funding_type' => 'full',
                'language' => 'الإنجليزية / المجرية',
                'deadline' => now()->addWeeks(6)->toDateString(),
                'registration_url' => 'https://stipendiumhungaricum.hu/',
                'image_url' => 'https://images.unsplash.com/photo-1541849546-216549ae216d?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
            ],
            [
                'title' => 'منحة الحكومة الكورية GKS',
                'excerpt' => 'منحة المنح الدراسية العالمية الكورية للدراسة الجامعية والعليا في كوريا الجنوبية.',
                'description' => "Global Korea Scholarship برنامج حكومي يهدف إلى دعم الطلاب الدوليين للدراسة في الجامعات الكورية، مع سنة لغة كورية وراتب شهري طوال فترة المنحة.",
                'conditions' => "جنسية غير كورية للمتقدم ووالديه حسب شروط البرنامج\nمعدل أكاديمي لا يقل عن الحد المعلن\nالعمر حسب المرحلة الدراسية\nصحة جيدة\nالتقديم عبر السفارة أو الجامعة حسب المسار",
                'benefits' => "رسوم دراسية كاملة\nراتب شهري\nسنة لغة كورية\nتذاكر طيران\nتأمين صحي\nبدل استقرار",
                'country' => 'كوريا الجنوبية',
                'organization' => 'المعهد الوطني للتعليم الدولي NIIED',
                'degree_level' => 'any',
                'funding_type' => 'full',
                'language' => 'الكورية / الإنجليزية',
                'deadline' => now()->addMonths(2)->toDateString(),
                'registration_url' => 'https://www.studyinkorea.go.kr/',
                'image_url' => 'https://images.unsplash.com/photo-1517154421773-0529f29ea451?auto=format&fit=crop&w=1400&q=80',
                'is_featured' => false,
            ],
        ];

        foreach ($items as $item) {
            $existing = Scholarship::query()->where('title', $item['title'])->first();
            $item['slug'] = $existing?->slug ?? Scholarship::uniqueSlug($item['title']);
            $item['is_published'] = true;

            Scholarship::query()->updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
