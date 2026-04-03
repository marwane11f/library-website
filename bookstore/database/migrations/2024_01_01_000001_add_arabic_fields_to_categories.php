<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('name');
            $table->string('description_ar')->nullable()->after('description');
        });

        // Update categories with Arabic names
        $categoryTranslations = [
            'classic-literature' => ['name_ar' => 'الأدب الكلاسيكي', 'description_ar' => 'تحف أدبية خالدة اختبرت مرور الزمن'],
            'mystery-detective' => ['name_ar' => 'الغموض والجريمة', 'description_ar' => 'غموض وتحقيق وجرائم'],
            'science-fiction' => ['name_ar' => 'الخيال العلمي', 'description_ar' => 'قصص مستقبلية وتكنولوجيا متطورة'],
            'fantasy' => ['name_ar' => 'الخيال', 'description_ar' => 'ممالك سحرية ومخلوقات خرافية ومغامرات'],
            'romance' => ['name_ar' => 'الرومانسية', 'description_ar' => 'قصص حب ومشاعر القلب'],
            'adventure' => ['name_ar' => 'المغامرات', 'description_ar' => 'رحلات مثيرة ومغامرات مشوقة'],
            'philosophy' => ['name_ar' => 'الفلسفة', 'description_ar' => 'أفكار عميقة حول الوجود والأخلاق والمعنى'],
            'poetry' => ['name_ar' => 'الشعر', 'description_ar' => 'شعر وتعبيرات شعرية للعواطف'],
            'horror' => ['name_ar' => 'الرعب', 'description_ar' => 'قصص رعب وتوتر وخارقة للطبيعة'],
            'childrens-literature' => ['name_ar' => 'الأدب للأطفال', 'description_ar' => 'قصص للقراء الصغار'],
        ];

        foreach ($categoryTranslations as $slug => $translations) {
            \App\Models\Category::where('slug', $slug)->update($translations);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name_ar', 'description_ar']);
        });
    }
};
