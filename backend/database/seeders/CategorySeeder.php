<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed parent and child furniture categories.
     */
    public function run(): void
    {
        $parentCategories = [
            [
                'name' => 'Phòng khách',
                'slug' => 'phong-khach',
                'image' => '/images/categories/phong-khach.jpg',
                'description' => 'Sofa, bàn trà, kệ tivi và ghế thư giãn cho không gian tiếp khách.',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Phòng ngủ',
                'slug' => 'phong-ngu',
                'image' => '/images/categories/phong-ngu.jpg',
                'description' => 'Giường ngủ, tủ quần áo, tab đầu giường và bàn trang điểm.',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Phòng ăn & Bếp',
                'slug' => 'phong-an-bep',
                'image' => '/images/categories/phong-an-bep.jpg',
                'description' => 'Bộ bàn ăn gỗ tự nhiên, ghế ăn và tủ bếp tiện nghi.',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Phòng làm việc',
                'slug' => 'phong-lam-viec',
                'image' => '/images/categories/phong-lam-viec.jpg',
                'description' => 'Bàn làm việc, ghế công thái học và kệ sách hiện đại.',
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Đèn & Trang trí',
                'slug' => 'den-trang-tri',
                'image' => '/images/categories/den-trang-tri.jpg',
                'description' => 'Đèn cây, đèn thả trần, gương đứng và thảm trải sàn.',
                'sort_order' => 5,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        $categoryIds = [];
        foreach ($parentCategories as $cat) {
            $record = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['parent_id' => null])
            );
            $categoryIds[$cat['slug']] = $record->id;
        }

        $childCategories = [
            ['parent_slug' => 'phong-khach', 'name' => 'Sofa & Ghế thư giãn', 'slug' => 'sofa-ghe-thu-gian', 'sort_order' => 1],
            ['parent_slug' => 'phong-khach', 'name' => 'Bàn trà & Kệ tivi', 'slug' => 'ban-tra-ke-tivi', 'sort_order' => 2],
            ['parent_slug' => 'phong-ngu', 'name' => 'Giường ngủ', 'slug' => 'giuong-ngu', 'sort_order' => 1],
            ['parent_slug' => 'phong-ngu', 'name' => 'Tủ quần áo & Bàn trang điểm', 'slug' => 'tu-quan-ao-ban-trang-diem', 'sort_order' => 2],
            ['parent_slug' => 'phong-an-bep', 'name' => 'Bộ bàn ăn', 'slug' => 'bo-ban-an', 'sort_order' => 1],
            ['parent_slug' => 'phong-an-bep', 'name' => 'Ghế ăn', 'slug' => 'ghe-an', 'sort_order' => 2],
            ['parent_slug' => 'phong-lam-viec', 'name' => 'Bàn làm việc & Kệ sách', 'slug' => 'ban-lam-viec-ke-sach', 'sort_order' => 1],
            ['parent_slug' => 'phong-lam-viec', 'name' => 'Ghế công thái học', 'slug' => 'ghe-cong-thai-hoc', 'sort_order' => 2],
        ];

        foreach ($childCategories as $child) {
            Category::updateOrCreate(
                ['slug' => $child['slug']],
                [
                    'parent_id' => $categoryIds[$child['parent_slug']],
                    'name' => $child['name'],
                    'image' => '/images/categories/' . $child['slug'] . '.jpg',
                    'description' => $child['name'],
                    'sort_order' => $child['sort_order'],
                    'is_featured' => false,
                    'is_active' => true,
                ]
            );
        }
    }
}
