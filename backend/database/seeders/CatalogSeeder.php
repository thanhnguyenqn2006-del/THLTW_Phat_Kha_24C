<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogSeeder extends Seeder
{
    /**
     * Seed banners, categories, brands, products, and product images for the furniture store.
     */
    public function run(): void
    {
        $now = now();

        $banners = [
            [
                'title' => 'Bộ Sưu Tập Phòng Khách Bắc Âu 2026',
                'subtitle' => 'Giảm đến 20% cho dòng Sofa gỗ sồi & vải nỉ cao cấp',
                'image' => '/images/banners/banner-phong-khach-bac-au.jpg',
                'link' => '/products?category=phong-khach',
                'position' => 'home_slider',
                'sort_order' => 1,
                'is_active' => true,
                'starts_at' => $now->copy()->subDays(15),
                'ends_at' => $now->copy()->addMonths(3),
            ],
            [
                'title' => 'Không Gian Ngủ Chuẩn Resort',
                'subtitle' => 'Giường gỗ óc chó & tủ quần áo thiết kế tối giản',
                'image' => '/images/banners/banner-phong-ngu.jpg',
                'link' => '/products?category=phong-ngu',
                'position' => 'home_slider',
                'sort_order' => 2,
                'is_active' => true,
                'starts_at' => $now->copy()->subDays(10),
                'ends_at' => $now->copy()->addMonths(3),
            ],
            [
                'title' => 'Góc Làm Việc Chuẩn Công Thái Học',
                'subtitle' => 'Bàn nâng hạ thông minh & ghế Ergonomic bảo hành 3 năm',
                'image' => '/images/banners/banner-phong-lam-viec.jpg',
                'link' => '/products?category=phong-lam-viec',
                'position' => 'home_slider',
                'sort_order' => 3,
                'is_active' => true,
                'starts_at' => $now->copy()->subDays(5),
                'ends_at' => $now->copy()->addMonths(2),
            ],
            [
                'title' => 'Ưu Đãi Bàn Ăn Gia Đình Cuối Tuần',
                'subtitle' => 'Nhập mã CHAOBAN500K giảm ngay 500.000đ',
                'image' => '/images/banners/banner-phong-an-promo.jpg',
                'link' => '/products?category=phong-an-bep',
                'position' => 'home_promo',
                'sort_order' => 1,
                'is_active' => true,
                'starts_at' => $now->copy()->subDays(3),
                'ends_at' => $now->copy()->addMonths(1),
            ],
        ];

        foreach ($banners as $banner) {
            DB::table('banners')->updateOrInsert(
                ['title' => $banner['title']],
                array_merge($banner, ['created_at' => $now, 'updated_at' => $now])
            );
        }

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
            DB::table('categories')->updateOrInsert(
                ['slug' => $cat['slug']],
                array_merge($cat, ['parent_id' => null, 'created_at' => $now, 'updated_at' => $now])
            );
            $categoryIds[$cat['slug']] = DB::table('categories')->where('slug', $cat['slug'])->value('id');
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
            DB::table('categories')->updateOrInsert(
                ['slug' => $child['slug']],
                [
                    'parent_id' => $categoryIds[$child['parent_slug']],
                    'name' => $child['name'],
                    'slug' => $child['slug'],
                    'image' => '/images/categories/' . $child['slug'] . '.jpg',
                    'description' => $child['name'],
                    'sort_order' => $child['sort_order'],
                    'is_featured' => false,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $categoryIds[$child['slug']] = DB::table('categories')->where('slug', $child['slug'])->value('id');
        }

        $brands = [
            ['name' => 'Nhà Xinh', 'slug' => 'nha-xinh', 'logo' => '/images/brands/nha-xinh.png', 'description' => 'Thương hiệu nội thất Việt Nam cao cấp với thiết kế tinh tế.'],
            ['name' => 'MOHO', 'slug' => 'moho', 'logo' => '/images/brands/moho.png', 'description' => 'Nội thất gỗ chuẩn xuất khẩu, an toàn cho sức khỏe.'],
            ['name' => 'JYSK', 'slug' => 'jysk', 'logo' => '/images/brands/jysk.png', 'description' => 'Phong cách sống và nội thất Bắc Âu đến từ Đan Mạch.'],
            ['name' => 'Baya', 'slug' => 'baya', 'logo' => '/images/brands/baya.png', 'description' => 'Giải pháp nội thất hiện đại, tối ưu cho căn hộ đô thị.'],
            ['name' => 'Index Living Mall', 'slug' => 'index-living-mall', 'logo' => '/images/brands/index.png', 'description' => 'Nội thất thông minh đa năng phong cách châu Á.'],
            ['name' => 'Ergolife', 'slug' => 'ergolife', 'logo' => '/images/brands/ergolife.png', 'description' => 'Chuyên gia bàn nâng hạ và ghế công thái học văn phòng.'],
        ];

        $brandIds = [];
        foreach ($brands as $brand) {
            DB::table('brands')->updateOrInsert(
                ['slug' => $brand['slug']],
                array_merge($brand, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
            $brandIds[$brand['slug']] = DB::table('brands')->where('slug', $brand['slug'])->value('id');
        }

        $products = [
            [
                'category_slug' => 'sofa-ghe-thu-gian',
                'brand_slug' => 'nha-xinh',
                'name' => 'Sofa Góc L Vải Nỉ Bắc Âu Oslo 2m6',
                'slug' => 'sofa-goc-l-vai-ni-bac-au-oslo-2m6',
                'sku' => 'SF-OSLO-260',
                'price' => 18500000,
                'sale_price' => 15900000,
                'stock' => 12,
                'sold_count' => 48,
                'is_featured' => true,
                'short_description' => 'Sofa góc chữ L khung gỗ sồi tự nhiên kết hợp nệm mút D40 bọc vải nỉ chống thấm.',
                'description' => 'Kích thước: D260 x R165 x C82 cm. Khung gỗ sồi Nga đã qua tẩm sấy chống mối mọt, chân gỗ tiện tròn thanh thoát. Nệm ngồi đàn hồi cao không xẹp lún, vỏ gối tựa có khóa kéo dễ tháo giặt.',
            ],
            [
                'category_slug' => 'sofa-ghe-thu-gian',
                'brand_slug' => 'nha-xinh',
                'name' => 'Sofa Băng Da Bò Ý 3 Chỗ Milan',
                'slug' => 'sofa-bang-da-bo-y-3-cho-milan',
                'sku' => 'SF-MILAN-3S',
                'price' => 28900000,
                'sale_price' => 25500000,
                'stock' => 6,
                'sold_count' => 22,
                'is_featured' => true,
                'short_description' => 'Sofa băng 3 chỗ bọc da bò thật nhập khẩu, tay vịn bo tròn sang trọng.',
                'description' => 'Kích thước: D220 x R95 x C85 cm. Da bò tiếp xúc mềm mại thoáng khí, khung gỗ dầu kết hợp lò xo túi độc lập mang lại cảm giác êm ái tối đa.',
            ],
            [
                'category_slug' => 'sofa-ghe-thu-gian',
                'brand_slug' => 'jysk',
                'name' => 'Ghế Armchair Thư Giãn Gỗ Sồi Aarhus',
                'slug' => 'ghe-armchair-thu-gian-go-soi-aarhus',
                'sku' => 'AC-AARHUS-01',
                'price' => 5400000,
                'sale_price' => 4650000,
                'stock' => 18,
                'sold_count' => 65,
                'is_featured' => true,
                'short_description' => 'Ghế bành đọc sách phong cách Đan Mạch, khung gỗ sồi nguyên khối.',
                'description' => 'Kích thước: R68 x S75 x C78 cm. Độ ngả lưng 105 độ ôm sát cột sống, phù hợp đặt phòng khách hoặc góc ban công phòng ngủ.',
            ],
            [
                'category_slug' => 'ban-tra-ke-tivi',
                'brand_slug' => 'moho',
                'name' => 'Bàn Trà Tròn Mặt Đá Ceramic Chân Sắt',
                'slug' => 'ban-tra-tron-mat-da-ceramic-chan-sat',
                'sku' => 'BT-CER-80',
                'price' => 3800000,
                'sale_price' => 3190000,
                'stock' => 25,
                'sold_count' => 92,
                'is_featured' => true,
                'short_description' => 'Mặt đá Ceramic vân mây chống trầy xước, chịu nhiệt tốt, chân thép sơn tĩnh điện.',
                'description' => 'Đường kính 80cm, cao 42cm. Chống ố cà phê, lau chùi dễ dàng. Thiết kế 2 tầng tiện lợi để sách báo và điều khiển tivi.',
            ],
            [
                'category_slug' => 'ban-tra-ke-tivi',
                'brand_slug' => 'moho',
                'name' => 'Kệ Tivi Gỗ Sồi Tự Nhiên Vienna 1m8',
                'slug' => 'ke-tivi-go-soi-tu-nhien-vienna-1m8',
                'sku' => 'KT-VIENNA-180',
                'price' => 6900000,
                'sale_price' => 5950000,
                'stock' => 10,
                'sold_count' => 37,
                'is_featured' => false,
                'short_description' => 'Kệ tivi 1m8 với 2 ngăn kéo ray giảm chấn và khoang giữa rộng rãi.',
                'description' => 'Kích thước: D180 x R40 x C48 cm. Chất liệu gỗ cao su kết hợp veneer sồi đạt chuẩn CARB-P2 an toàn, mặt sau có lỗ đi dây gọn gàng.',
            ],
            [
                'category_slug' => 'giuong-ngu',
                'brand_slug' => 'moho',
                'name' => 'Giường Ngủ Gỗ Sồi Tự Nhiên Vline 1m8x2m',
                'slug' => 'giuong-ngu-go-soi-tu-nhien-vline-1m8x2m',
                'sku' => 'GN-VLINE-180',
                'price' => 11200000,
                'sale_price' => 9490000,
                'stock' => 9,
                'sold_count' => 54,
                'is_featured' => true,
                'short_description' => 'Giường ngủ kích thước King 1m8x2m chắc chắn, đầu giường nghiêng êm khi tựa lưng.',
                'description' => 'Kích thước lọt lòng 180 x 200 cm. Thang giường thép hộp chịu lực đến 400kg, sơn PU 5 lớp giữ vân gỗ tự nhiên bền màu.',
            ],
            [
                'category_slug' => 'giuong-ngu',
                'brand_slug' => 'baya',
                'name' => 'Giường Bọc Nỉ Đầu Giường Nệm Êm Cozy 1m6',
                'slug' => 'giuong-boc-ni-dau-giuong-nem-em-cozy-1m6',
                'sku' => 'GN-COZY-160',
                'price' => 9800000,
                'sale_price' => null,
                'stock' => 7,
                'sold_count' => 19,
                'is_featured' => false,
                'short_description' => 'Giường Queen 1m6x2m bọc vải bố xám trung tính, có hộc kéo chứa đồ gầm giường.',
                'description' => 'Tối ưu diện tích cho căn hộ chung cư với 2 hộc kéo lớn dưới gầm giường để chăn ga gối mùa đông.',
            ],
            [
                'category_slug' => 'tu-quan-ao-ban-trang-diem',
                'brand_slug' => 'index-living-mall',
                'name' => 'Tủ Quần Áo 4 Cánh Kính Khung Nhôm Sang Trọng',
                'slug' => 'tu-quan-ao-4-canh-kinh-khung-nhom-sang-trong',
                'sku' => 'TQ-LUX-4D',
                'price' => 16800000,
                'sale_price' => 14900000,
                'stock' => 4,
                'sold_count' => 15,
                'is_featured' => true,
                'short_description' => 'Tủ áo cao cấp rộng 1m8 với cánh kính cường lực màu trà và đèn LED cảm biến.',
                'description' => 'Kích thước: R180 x S60 x C220 cm. Thùng tủ MDF lõi xanh chống ẩm An Cường, bản lề giảm chấn Hafele.',
            ],
            [
                'category_slug' => 'tu-quan-ao-ban-trang-diem',
                'brand_slug' => 'baya',
                'name' => 'Bàn Trang Điểm Kèm Gương Đèn LED Cảm Ứng',
                'slug' => 'ban-trang-diem-kem-guong-den-led-cam-ung',
                'sku' => 'BTD-LED-100',
                'price' => 4200000,
                'sale_price' => 3590000,
                'stock' => 14,
                'sold_count' => 41,
                'is_featured' => false,
                'short_description' => 'Bàn trang điểm rộng 100cm, gương tròn LED 3 chế độ ánh sáng kèm đôn ngồi.',
                'description' => 'Gồm 2 ngăn kéo chia ô đựng mỹ phẩm, mặt bàn phủ Melamine chống trầy, tặng kèm ghế đôn bọc nhung.',
            ],
            [
                'category_slug' => 'bo-ban-an',
                'brand_slug' => 'moho',
                'name' => 'Bộ Bàn Ăn 6 Ghế Gỗ Cao Su Tự Nhiên Dalat',
                'slug' => 'bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat',
                'sku' => 'BA-DALAT-6G',
                'price' => 12400000,
                'sale_price' => 10500000,
                'stock' => 11,
                'sold_count' => 63,
                'is_featured' => true,
                'short_description' => 'Bộ bàn ăn 1m6 gồm 1 bàn và 6 ghế nệm simili êm ái, tông màu nâu óc chó ấm cúng.',
                'description' => 'Kích thước bàn: D160 x R80 x C75 cm. Cạnh bàn bo tròn an toàn cho gia đình có trẻ nhỏ.',
            ],
            [
                'category_slug' => 'ghe-an',
                'brand_slug' => 'jysk',
                'name' => 'Ghế Ăn Gỗ Tần Bì Lưng Cong Wishbone',
                'slug' => 'ghe-an-go-tan-bi-lung-cong-wishbone',
                'sku' => 'GA-WISH-01',
                'price' => 1850000,
                'sale_price' => 1550000,
                'stock' => 30,
                'sold_count' => 120,
                'is_featured' => false,
                'short_description' => 'Ghế ăn chữ Y biểu tượng Bắc Âu, mặt ngồi đan dây cói giấy bền bỉ.',
                'description' => 'Trọng lượng nhẹ 4.5kg nhưng chịu tải lên tới 130kg, phù hợp cả bàn ăn gia đình lẫn quán cafe.',
            ],
            [
                'category_slug' => 'ban-lam-viec-ke-sach',
                'brand_slug' => 'ergolife',
                'name' => 'Bàn Làm Việc Nâng Hạ Điện Thông Minh Dual Motor',
                'slug' => 'ban-lam-viec-nang-ha-dien-thong-minh-dual-motor',
                'sku' => 'BLV-SMART-140',
                'price' => 8900000,
                'sale_price' => 7690000,
                'stock' => 8,
                'sold_count' => 34,
                'is_featured' => true,
                'short_description' => 'Bàn nâng hạ 2 động cơ êm ái, nhớ 4 vị trí độ cao từ 65cm đến 128cm.',
                'description' => 'Mặt bàn gỗ tre ép 140x70 cm, cảm biến chống va chạm an toàn, tải trọng nâng 120kg.',
            ],
            [
                'category_slug' => 'ban-lam-viec-ke-sach',
                'brand_slug' => 'jysk',
                'name' => 'Kệ Sách 5 Tầng Khung Thép Phối Gỗ Skagen',
                'slug' => 'ke-sach-5-tang-khung-thep-phoi-go-skagen',
                'sku' => 'KS-SKAGEN-5T',
                'price' => 2450000,
                'sale_price' => 1990000,
                'stock' => 2,
                'sold_count' => 57,
                'is_featured' => false,
                'short_description' => 'Kệ trang trí và để sách 5 tầng phong cách Industrial, lắp ráp nhanh trong 15 phút.',
                'description' => 'Kích thước: R80 x S32 x C175 cm. Khung sắt hộp 20x20 sơn tĩnh điện mờ chống gỉ.',
            ],
            [
                'category_slug' => 'ghe-cong-thai-hoc',
                'brand_slug' => 'ergolife',
                'name' => 'Ghế Công Thái Học Lưới Thoáng Khí AeroPro V2',
                'slug' => 'ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2',
                'sku' => 'GCTH-AERO-V2',
                'price' => 5600000,
                'sale_price' => 4890000,
                'stock' => 15,
                'sold_count' => 84,
                'is_featured' => true,
                'short_description' => 'Tựa lưng 2 mảnh tự động đỡ thắt lưng, kê tay 4D, ngả lưng 135 độ kèm gác chân.',
                'description' => 'Lưới Wintex Hàn Quốc đàn hồi cao không bí nóng, piston Class-4 đạt chuẩn BIFMA, chân hợp kim nhôm đúc.',
            ],
            [
                'category_slug' => 'den-trang-tri',
                'brand_slug' => 'baya',
                'name' => 'Đèn Cây Đứng Chao Vải Chân Gỗ Sồi Minimal',
                'slug' => 'den-cay-dung-chao-vai-chan-go-soi-minimal',
                'sku' => 'DC-MINIMAL-01',
                'price' => 1650000,
                'sale_price' => 1290000,
                'stock' => 0,
                'sold_count' => 73,
                'is_featured' => false,
                'short_description' => 'Đèn cây đứng cao 1m55 ánh sáng vàng ấm 3000K, công tắc đạp chân tiện lợi.',
                'description' => 'Thân gỗ sồi tự nhiên kết hợp chao vải linen tản sáng dịu mắt cho phòng khách và phòng ngủ.',
            ],
        ];

        foreach ($products as $product) {
            $slug = $product['slug'];
            $thumbnail = '/images/products/' . $slug . '-1.jpg';

            DB::table('products')->updateOrInsert(
                ['slug' => $slug],
                [
                    'category_id' => $categoryIds[$product['category_slug']],
                    'brand_id' => $brandIds[$product['brand_slug']],
                    'name' => $product['name'],
                    'slug' => $slug,
                    'sku' => $product['sku'],
                    'thumbnail' => $thumbnail,
                    'short_description' => $product['short_description'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'sale_price' => $product['sale_price'],
                    'stock' => $product['stock'],
                    'sold_count' => $product['sold_count'],
                    'is_featured' => $product['is_featured'],
                    'is_active' => true,
                    'deleted_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $productId = DB::table('products')->where('slug', $slug)->value('id');

            for ($i = 1; $i <= 3; $i++) {
                $imagePath = "/images/products/{$slug}-{$i}.jpg";
                DB::table('product_images')->updateOrInsert(
                    ['product_id' => $productId, 'image_path' => $imagePath],
                    [
                        'alt_text' => $product['name'] . ' - Góc nhìn ' . $i,
                        'is_primary' => $i === 1,
                        'sort_order' => $i,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
