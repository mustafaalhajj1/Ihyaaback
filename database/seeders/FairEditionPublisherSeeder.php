<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FairEdition;
use App\Models\Publisher;
use App\Models\FairEditionPublisher;

class FairEditionPublisherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. جلب أول دورة معرض (التي أنشأها السيدر الخاص بكِ)
        $edition = FairEdition::first();

        // 2. جلب أول ناشر موجود في القاعدة
        $publisher = Publisher::first();

        // 3. التحقق من وجودهما قبل عملية الربط لتجنب الأخطاء
        if ($edition && $publisher) {
            FairEditionPublisher::create([
                'fair_edition_id' => $edition->id,
                'publisher_id'    => $publisher->id,
                // أضيفي أي حقول إضافية موجودة في جدول الكسر عندك
                // 'status' => 'confirmed', 
            ]);
        }
    }
}