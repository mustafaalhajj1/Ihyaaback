<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'روايات وأدب',
                'description' => 'أعمال أدبية سردية ومؤلفات روائية كلاسيكية وحديثة',
                'icon_path' => 'icons/novels.png'
            ],
            [
                'name' => 'فكر وعلم نفس',
                'description' => 'كتب تبحث في السلوك البشري، تطوير الذات، والأفكار الفلسفية',
                'icon_path' => 'icons/psychology.png'
            ],
            [
                'name' => 'تاريخ وحضارة',
                'description' => 'دراسات وتوثيقات للأحداث التاريخية والشخصيات والحضارات عبر الزمن',
                'icon_path' => 'icons/history.png'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}