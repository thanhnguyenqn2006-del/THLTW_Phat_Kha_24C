<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Seed sample furniture categories, brands, and products matching thltw_shop.sql.
     */
    public function run(): void
    {
        $living = Category::updateOrCreate(
            ['slug' => 'phong-khach'],
            [
                'parent_id' => null,
                'name' => 'Phòng khách',
                'image' => '/images/categories/phong-khach.jpg',
                'description' => 'Sofa, bàn trà, kệ tivi và ghế thư giãn cho không gian tiếp khách.',
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $bedroom = Category::updateOrCreate(
            ['slug' => 'phong-ngu'],
            [
                'parent_id' => null,
                'name' => 'Phòng ngủ',
                'image' => '/images/categories/phong-ngu.jpg',
                'description' => 'Giường ngủ, tủ quần áo, tab đầu giường và bàn trang điểm.',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $dining = Category::updateOrCreate(
            ['slug' => 'phong-an-bep'],
            [
                'parent_id' => null,
                'name' => 'Phòng ăn & Bếp',
                'image' => '/images/categories/phong-an-bep.jpg',
                'description' => 'Bộ bàn ăn gỗ tự nhiên, ghế ăn và tủ bếp tiện nghi.',
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $office = Category::updateOrCreate(
            ['slug' => 'phong-lam-viec'],
            [
                'parent_id' => null,
                'name' => 'Phòng làm việc',
                'image' => '/images/categories/phong-lam-viec.jpg',
                'description' => 'Bàn làm việc, ghế công thái học và kệ sách hiện đại.',
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $decor = Category::updateOrCreate(
            ['slug' => 'den-trang-tri'],
            [
                'parent_id' => null,
                'name' => 'Đèn & Trang trí',
                'image' => '/images/categories/den-trang-tri.jpg',
                'description' => 'Đèn cây, đèn thả trần, gương đứng và thảm trải sàn.',
                'sort_order' => 5,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $sofa = Category::updateOrCreate(
            ['slug' => 'sofa-ghe-thu-gian'],
            [
                'parent_id' => $living->id,
                'name' => 'Sofa & Ghế thư giãn',
                'image' => '/images/categories/sofa-ghe-thu-gian.jpg',
                'description' => 'Sofa & Ghế thư giãn',
                'sort_order' => 1,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $coffeeTable = Category::updateOrCreate(
            ['slug' => 'ban-tra-ke-tivi'],
            [
                'parent_id' => $living->id,
                'name' => 'Bàn trà & Kệ tivi',
                'image' => '/images/categories/ban-tra-ke-tivi.jpg',
                'description' => 'Bàn trà & Kệ tivi',
                'sort_order' => 2,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $bed = Category::updateOrCreate(
            ['slug' => 'giuong-ngu'],
            [
                'parent_id' => $bedroom->id,
                'name' => 'Giường ngủ',
                'image' => '/images/categories/giuong-ngu.jpg',
                'description' => 'Giường ngủ',
                'sort_order' => 1,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $wardrobe = Category::updateOrCreate(
            ['slug' => 'tu-quan-ao-ban-trang-diem'],
            [
                'parent_id' => $bedroom->id,
                'name' => 'Tủ quần áo & Bàn trang điểm',
                'image' => '/images/categories/tu-quan-ao-ban-trang-diem.jpg',
                'description' => 'Tủ quần áo & Bàn trang điểm',
                'sort_order' => 2,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $diningSet = Category::updateOrCreate(
            ['slug' => 'bo-ban-an'],
            [
                'parent_id' => $dining->id,
                'name' => 'Bộ bàn ăn',
                'image' => '/images/categories/bo-ban-an.jpg',
                'description' => 'Bộ bàn ăn',
                'sort_order' => 1,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $diningChair = Category::updateOrCreate(
            ['slug' => 'ghe-an'],
            [
                'parent_id' => $dining->id,
                'name' => 'Ghế ăn',
                'image' => '/images/categories/ghe-an.jpg',
                'description' => 'Ghế ăn',
                'sort_order' => 2,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $desk = Category::updateOrCreate(
            ['slug' => 'ban-lam-viec-ke-sach'],
            [
                'parent_id' => $office->id,
                'name' => 'Bàn làm việc & Kệ sách',
                'image' => '/images/categories/ban-lam-viec-ke-sach.jpg',
                'description' => 'Bàn làm việc & Kệ sách',
                'sort_order' => 1,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $ergoChair = Category::updateOrCreate(
            ['slug' => 'ghe-cong-thai-hoc'],
            [
                'parent_id' => $office->id,
                'name' => 'Ghế công thái học',
                'image' => '/images/categories/ghe-cong-thai-hoc.jpg',
                'description' => 'Ghế công thái học',
                'sort_order' => 2,
                'is_featured' => false,
                'is_active' => true,
            ]
        );

        $nhaXinh = Brand::updateOrCreate(
            ['slug' => 'nha-xinh'],
            ['name' => 'Nhà Xinh', 'logo' => '/images/brands/nha-xinh.png', 'description' => 'Thương hiệu nội thất Việt Nam cao cấp với thiết kế tinh tế.', 'is_active' => true]
        );
        $moho = Brand::updateOrCreate(
            ['slug' => 'moho'],
            ['name' => 'MOHO', 'logo' => '/images/brands/moho.png', 'description' => 'Nội thất gỗ chuẩn xuất khẩu, an toàn cho sức khỏe.', 'is_active' => true]
        );
        $jysk = Brand::updateOrCreate(
            ['slug' => 'jysk'],
            ['name' => 'JYSK', 'logo' => '/images/brands/jysk.png', 'description' => 'Phong cách sống và nội thất Bắc Âu đến từ Đan Mạch.', 'is_active' => true]
        );
        $baya = Brand::updateOrCreate(
            ['slug' => 'baya'],
            ['name' => 'Baya', 'logo' => '/images/brands/baya.png', 'description' => 'Giải pháp nội thất hiện đại, tối ưu cho căn hộ đô thị.', 'is_active' => true]
        );
        $index = Brand::updateOrCreate(
            ['slug' => 'index-living-mall'],
            ['name' => 'Index Living Mall', 'logo' => '/images/brands/index.png', 'description' => 'Nội thất thông minh đa năng phong cách châu Á.', 'is_active' => true]
        );
        $ergolife = Brand::updateOrCreate(
            ['slug' => 'ergolife'],
            ['name' => 'Ergolife', 'logo' => '/images/brands/ergolife.png', 'description' => 'Chuyên gia bàn nâng hạ và ghế công thái học văn phòng.', 'is_active' => true]
        );

        $products = [
            ['name' => 'Sofa Góc L Vải Nỉ Bắc Âu Oslo 2m6', 'slug' => 'sofa-goc-l-vai-ni-bac-au-oslo-2m6', 'sku' => 'SF-OSLO-260', 'category_id' => $sofa->id, 'brand_id' => $nhaXinh->id, 'price' => 18500000, 'sale_price' => 15900000, 'stock' => 12, 'sold_count' => 48, 'is_featured' => true],
            ['name' => 'Sofa Băng Da Bò Ý 3 Chỗ Milan', 'slug' => 'sofa-bang-da-bo-y-3-cho-milan', 'sku' => 'SF-MILAN-3S', 'category_id' => $sofa->id, 'brand_id' => $nhaXinh->id, 'price' => 28900000, 'sale_price' => 25500000, 'stock' => 6, 'sold_count' => 22, 'is_featured' => true],
            ['name' => 'Ghế Armchair Thư Giãn Gỗ Sồi Aarhus', 'slug' => 'ghe-armchair-thu-gian-go-soi-aarhus', 'sku' => 'AC-AARHUS-01', 'category_id' => $sofa->id, 'brand_id' => $jysk->id, 'price' => 5400000, 'sale_price' => 4650000, 'stock' => 18, 'sold_count' => 65, 'is_featured' => true],
            ['name' => 'Bàn Trà Tròn Mặt Đá Ceramic Chân Sắt', 'slug' => 'ban-tra-tron-mat-da-ceramic-chan-sat', 'sku' => 'BT-CER-80', 'category_id' => $coffeeTable->id, 'brand_id' => $moho->id, 'price' => 3800000, 'sale_price' => 3190000, 'stock' => 25, 'sold_count' => 92, 'is_featured' => true],
            ['name' => 'Kệ Tivi Gỗ Sồi Tự Nhiên Vienna 1m8', 'slug' => 'ke-tivi-go-soi-tu-nhien-vienna-1m8', 'sku' => 'KT-VIENNA-180', 'category_id' => $coffeeTable->id, 'brand_id' => $moho->id, 'price' => 6900000, 'sale_price' => 5950000, 'stock' => 10, 'sold_count' => 37, 'is_featured' => false],
            ['name' => 'Giường Ngủ Gỗ Sồi Tự Nhiên Vline 1m8x2m', 'slug' => 'giuong-ngu-go-soi-tu-nhien-vline-1m8x2m', 'sku' => 'GN-VLINE-180', 'category_id' => $bed->id, 'brand_id' => $moho->id, 'price' => 11200000, 'sale_price' => 9490000, 'stock' => 9, 'sold_count' => 54, 'is_featured' => true],
            ['name' => 'Giường Bọc Nỉ Đầu Giường Nệm Êm Cozy 1m6', 'slug' => 'giuong-boc-ni-dau-giuong-nem-em-cozy-1m6', 'sku' => 'GN-COZY-160', 'category_id' => $bed->id, 'brand_id' => $baya->id, 'price' => 9800000, 'sale_price' => null, 'stock' => 7, 'sold_count' => 19, 'is_featured' => false],
            ['name' => 'Tủ Quần Áo 4 Cánh Kính Khung Nhôm Sang Trọng', 'slug' => 'tu-quan-ao-4-canh-kinh-khung-nhom-sang-trong', 'sku' => 'TQ-LUX-4D', 'category_id' => $wardrobe->id, 'brand_id' => $index->id, 'price' => 16800000, 'sale_price' => 14900000, 'stock' => 4, 'sold_count' => 15, 'is_featured' => true],
            ['name' => 'Bàn Trang Điểm Kèm Gương Đèn LED Cảm Ứng', 'slug' => 'ban-trang-diem-kem-guong-den-led-cam-ung', 'sku' => 'BTD-LED-100', 'category_id' => $wardrobe->id, 'brand_id' => $baya->id, 'price' => 4200000, 'sale_price' => 3590000, 'stock' => 14, 'sold_count' => 41, 'is_featured' => false],
            ['name' => 'Bộ Bàn Ăn 6 Ghế Gỗ Cao Su Tự Nhiên Dalat', 'slug' => 'bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat', 'sku' => 'BA-DALAT-6G', 'category_id' => $diningSet->id, 'brand_id' => $moho->id, 'price' => 12400000, 'sale_price' => 10500000, 'stock' => 11, 'sold_count' => 63, 'is_featured' => true],
            ['name' => 'Ghế Ăn Gỗ Tần Bì Lưng Cong Wishbone', 'slug' => 'ghe-an-go-tan-bi-lung-cong-wishbone', 'sku' => 'GA-WISH-01', 'category_id' => $diningChair->id, 'brand_id' => $jysk->id, 'price' => 1850000, 'sale_price' => 1550000, 'stock' => 30, 'sold_count' => 120, 'is_featured' => false],
            ['name' => 'Bàn Làm Việc Nâng Hạ Điện Thông Minh Dual Motor', 'slug' => 'ban-lam-viec-nang-ha-dien-thong-minh-dual-motor', 'sku' => 'BLV-SMART-140', 'category_id' => $desk->id, 'brand_id' => $ergolife->id, 'price' => 8900000, 'sale_price' => 7690000, 'stock' => 8, 'sold_count' => 34, 'is_featured' => true],
            ['name' => 'Kệ Sách 5 Tầng Khung Thép Phối Gỗ Skagen', 'slug' => 'ke-sach-5-tang-khung-thep-phoi-go-skagen', 'sku' => 'KS-SKAGEN-5T', 'category_id' => $desk->id, 'brand_id' => $jysk->id, 'price' => 2450000, 'sale_price' => 1990000, 'stock' => 2, 'sold_count' => 57, 'is_featured' => false],
            ['name' => 'Ghế Công Thái Học Lưới Thoáng Khí AeroPro V2', 'slug' => 'ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2', 'sku' => 'GCTH-AERO-V2', 'category_id' => $ergoChair->id, 'brand_id' => $ergolife->id, 'price' => 5600000, 'sale_price' => 4890000, 'stock' => 15, 'sold_count' => 84, 'is_featured' => true],
            ['name' => 'Đèn Cây Đứng Chao Vải Chân Gỗ Sồi Minimal', 'slug' => 'den-cay-dung-chao-vai-chan-go-soi-minimal', 'sku' => 'DC-MINIMAL-01', 'category_id' => $decor->id, 'brand_id' => $baya->id, 'price' => 1650000, 'sale_price' => 1290000, 'stock' => 0, 'sold_count' => 73, 'is_featured' => false],
        ];

        foreach ($products as $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'thumbnail' => '/images/products/'.$item['slug'].'-1.jpg',
                    'short_description' => 'Sản phẩm nội thất '.$item['name'],
                    'description' => 'Mô tả chi tiết cho sản phẩm '.$item['name'].'.',
                    'is_active' => true,
                ])
            );

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 1],
                [
                    'image_path' => '/images/products/'.$item['slug'].'-1.jpg',
                    'alt_text' => $item['name'].' - Góc nhìn 1',
                    'is_primary' => true,
                ]
            );
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'sort_order' => 2],
                [
                    'image_path' => '/images/products/'.$item['slug'].'-2.jpg',
                    'alt_text' => $item['name'].' - Góc nhìn 2',
                    'is_primary' => false,
                ]
            );
        }
    }
}
