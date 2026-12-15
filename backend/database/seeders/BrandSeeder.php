<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Seed furniture brands.
     */
    public function run(): void
    {
        $brands = [
            ['name' => 'Nhà Xinh', 'slug' => 'nha-xinh', 'logo' => '/images/brands/nha-xinh.png', 'description' => 'Thương hiệu nội thất Việt Nam cao cấp với thiết kế tinh tế.', 'is_active' => true],
            ['name' => 'MOHO', 'slug' => 'moho', 'logo' => '/images/brands/moho.png', 'description' => 'Nội thất gỗ chuẩn xuất khẩu, an toàn cho sức khỏe.', 'is_active' => true],
            ['name' => 'JYSK', 'slug' => 'jysk', 'logo' => '/images/brands/jysk.png', 'description' => 'Phong cách sống và nội thất Bắc Âu đến từ Đan Mạch.', 'is_active' => true],
            ['name' => 'Baya', 'slug' => 'baya', 'logo' => '/images/brands/baya.png', 'description' => 'Giải pháp nội thất hiện đại, tối ưu cho căn hộ đô thị.', 'is_active' => true],
            ['name' => 'Index Living Mall', 'slug' => 'index-living-mall', 'logo' => '/images/brands/index.png', 'description' => 'Nội thất thông minh đa năng phong cách châu Á.', 'is_active' => true],
            ['name' => 'Ergolife', 'slug' => 'ergolife', 'logo' => '/images/brands/ergolife.png', 'description' => 'Chuyên gia bàn nâng hạ và ghế công thái học văn phòng.', 'is_active' => true],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(['slug' => $brand['slug']], $brand);
        }
    }
}
