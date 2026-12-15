<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed furniture products and their variants.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id', 'slug');
        $brandIds = Brand::pluck('id', 'slug');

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
                'description' => 'Kích thước: D260 x R165 x C82 cm. Khung gỗ sồi Nga đã qua tẩm sấy chống mối mọt, chân gỗ tiện tròn thanh thoát.',
                'variants' => [
                    ['sku' => 'SF-OSLO-260-XAM', 'name' => 'Xám khói / 2m6', 'color' => 'Xám khói', 'size' => '260 x 165 cm', 'material' => 'Gỗ sồi + Vải nỉ', 'price' => 18500000, 'sale_price' => 15900000, 'stock' => 7, 'is_default' => true],
                    ['sku' => 'SF-OSLO-260-BE', 'name' => 'Be kem / 2m6', 'color' => 'Be kem', 'size' => '260 x 165 cm', 'material' => 'Gỗ sồi + Vải nỉ', 'price' => 18500000, 'sale_price' => 16200000, 'stock' => 5, 'is_default' => false],
                ],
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
                'description' => 'Kích thước: D220 x R95 x C85 cm. Da bò tiếp xúc mềm mại thoáng khí, khung gỗ dầu kết hợp lò xo túi độc lập.',
                'variants' => [
                    ['sku' => 'SF-MILAN-3S-NAU', 'name' => 'Nâu bò / 2m2', 'color' => 'Nâu bò', 'size' => '220 x 95 cm', 'material' => 'Da bò Ý', 'price' => 28900000, 'sale_price' => 25500000, 'stock' => 4, 'is_default' => true],
                    ['sku' => 'SF-MILAN-3S-DEN', 'name' => 'Đen tuyền / 2m2', 'color' => 'Đen', 'size' => '220 x 95 cm', 'material' => 'Da bò Ý', 'price' => 29500000, 'sale_price' => 26000000, 'stock' => 2, 'is_default' => false],
                ],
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
                'description' => 'Kích thước: R68 x S75 x C78 cm. Độ ngả lưng 105 độ ôm sát cột sống.',
                'variants' => [
                    ['sku' => 'AC-AARHUS-01-XANH', 'name' => 'Xanh rêu / Gỗ sồi', 'color' => 'Xanh rêu', 'size' => '68 x 75 cm', 'material' => 'Gỗ sồi + Nỉ', 'price' => 5400000, 'sale_price' => 4650000, 'stock' => 10, 'is_default' => true],
                    ['sku' => 'AC-AARHUS-01-XAM', 'name' => 'Xám nhạt / Gỗ sồi', 'color' => 'Xám nhạt', 'size' => '68 x 75 cm', 'material' => 'Gỗ sồi + Nỉ', 'price' => 5400000, 'sale_price' => 4650000, 'stock' => 8, 'is_default' => false],
                ],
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
                'description' => 'Đường kính 80cm, cao 42cm. Chống ố cà phê, lau chùi dễ dàng.',
                'variants' => [
                    ['sku' => 'BT-CER-80-TRANG', 'name' => 'Trắng vân mây / 80cm', 'color' => 'Trắng vân mây', 'size' => 'D80 x C42 cm', 'material' => 'Đá Ceramic + Thép', 'price' => 3800000, 'sale_price' => 3190000, 'stock' => 15, 'is_default' => true],
                    ['sku' => 'BT-CER-80-DEN', 'name' => 'Đen tia chớp / 80cm', 'color' => 'Đen tia chớp', 'size' => 'D80 x C42 cm', 'material' => 'Đá Ceramic + Thép', 'price' => 3950000, 'sale_price' => 3350000, 'stock' => 10, 'is_default' => false],
                ],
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
                'description' => 'Kích thước: D180 x R40 x C48 cm. Chất liệu gỗ cao su kết hợp veneer sồi đạt chuẩn CARB-P2.',
                'variants' => [
                    ['sku' => 'KT-VIENNA-180-SOI', 'name' => 'Màu sồi tự nhiên / 1m8', 'color' => 'Sồi tự nhiên', 'size' => '180 x 40 cm', 'material' => 'Gỗ sồi', 'price' => 6900000, 'sale_price' => 5950000, 'stock' => 10, 'is_default' => true],
                ],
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
                'description' => 'Kích thước lọt lòng 180 x 200 cm. Thang giường thép hộp chịu lực đến 400kg.',
                'variants' => [
                    ['sku' => 'GN-VLINE-160-SOI', 'name' => 'Sồi tự nhiên / 1m6x2m', 'color' => 'Sồi tự nhiên', 'size' => '160 x 200 cm', 'material' => 'Gỗ sồi', 'price' => 10400000, 'sale_price' => 8890000, 'stock' => 4, 'is_default' => false],
                    ['sku' => 'GN-VLINE-180-SOI', 'name' => 'Sồi tự nhiên / 1m8x2m', 'color' => 'Sồi tự nhiên', 'size' => '180 x 200 cm', 'material' => 'Gỗ sồi', 'price' => 11200000, 'sale_price' => 9490000, 'stock' => 5, 'is_default' => true],
                ],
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
                'description' => 'Tối ưu diện tích cho căn hộ chung cư với 2 hộc kéo lớn dưới gầm giường.',
                'variants' => [
                    ['sku' => 'GN-COZY-160-XAM', 'name' => 'Xám trung tính / 1m6x2m', 'color' => 'Xám', 'size' => '160 x 200 cm', 'material' => 'Gỗ + Vải bố', 'price' => 9800000, 'sale_price' => null, 'stock' => 7, 'is_default' => true],
                ],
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
                'description' => 'Kích thước: R180 x S60 x C220 cm. Thùng tủ MDF lõi xanh chống ẩm, bản lề giảm chấn.',
                'variants' => [
                    ['sku' => 'TQ-LUX-4D-TRA', 'name' => 'Kính trà / Khung đen 1m8', 'color' => 'Trà - Đen', 'size' => '180 x 60 x 220 cm', 'material' => 'MDF + Kính cường lực', 'price' => 16800000, 'sale_price' => 14900000, 'stock' => 4, 'is_default' => true],
                ],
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
                'description' => 'Gồm 2 ngăn kéo chia ô đựng mỹ phẩm, mặt bàn phủ Melamine chống trầy.',
                'variants' => [
                    ['sku' => 'BTD-LED-100-TRANG', 'name' => 'Trắng kem / 100cm', 'color' => 'Trắng kem', 'size' => '100 x 40 cm', 'material' => 'MDF Melamine', 'price' => 4200000, 'sale_price' => 3590000, 'stock' => 14, 'is_default' => true],
                ],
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
                'description' => 'Kích thước bàn: D160 x R80 x C75 cm. Cạnh bàn bo tròn an toàn.',
                'variants' => [
                    ['sku' => 'BA-DALAT-4G', 'name' => 'Nâu óc chó / 4 ghế (1m2)', 'color' => 'Nâu óc chó', 'size' => '120 x 75 cm', 'material' => 'Gỗ cao su', 'price' => 9800000, 'sale_price' => 8400000, 'stock' => 5, 'is_default' => false],
                    ['sku' => 'BA-DALAT-6G-OC', 'name' => 'Nâu óc chó / 6 ghế (1m6)', 'color' => 'Nâu óc chó', 'size' => '160 x 80 cm', 'material' => 'Gỗ cao su', 'price' => 12400000, 'sale_price' => 10500000, 'stock' => 6, 'is_default' => true],
                ],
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
                'description' => 'Trọng lượng nhẹ 4.5kg nhưng chịu tải lên tới 130kg.',
                'variants' => [
                    ['sku' => 'GA-WISH-01-TANBI', 'name' => 'Gỗ tần bì tự nhiên', 'color' => 'Vàng gỗ', 'size' => '55 x 52 x 76 cm', 'material' => 'Gỗ tần bì', 'price' => 1850000, 'sale_price' => 1550000, 'stock' => 18, 'is_default' => true],
                    ['sku' => 'GA-WISH-01-DEN', 'name' => 'Đen mờ Scandinavian', 'color' => 'Đen', 'size' => '55 x 52 x 76 cm', 'material' => 'Gỗ tần bì sơn đen', 'price' => 1950000, 'sale_price' => 1650000, 'stock' => 12, 'is_default' => false],
                ],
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
                'variants' => [
                    ['sku' => 'BLV-SMART-140-DEN', 'name' => 'Khung đen / Mặt tre 1m4', 'color' => 'Đen - Gỗ tre', 'size' => '140 x 70 cm', 'material' => 'Gỗ tre + Thép', 'price' => 8900000, 'sale_price' => 7690000, 'stock' => 5, 'is_default' => true],
                    ['sku' => 'BLV-SMART-160-TRANG', 'name' => 'Khung trắng / Mặt sồi 1m6', 'color' => 'Trắng - Sồi', 'size' => '160 x 75 cm', 'material' => 'MDF sồi + Thép', 'price' => 9600000, 'sale_price' => 8290000, 'stock' => 3, 'is_default' => false],
                ],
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
                'variants' => [
                    ['sku' => 'KS-SKAGEN-5T-DEN', 'name' => 'Khung đen / 5 tầng', 'color' => 'Đen - Nâu gỗ', 'size' => '80 x 32 x 175 cm', 'material' => 'Gỗ công nghiệp + Thép', 'price' => 2450000, 'sale_price' => 1990000, 'stock' => 2, 'is_default' => true],
                ],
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
                'description' => 'Lưới Wintex Hàn Quốc đàn hồi cao không bí nóng, piston Class-4 đạt chuẩn BIFMA.',
                'variants' => [
                    ['sku' => 'GCTH-AERO-V2-DEN', 'name' => 'Đen toàn phần / Có gác chân', 'color' => 'Đen', 'size' => 'Tiêu chuẩn Ergonomic', 'material' => 'Lưới Wintex + Hợp kim nhôm', 'price' => 5600000, 'sale_price' => 4890000, 'stock' => 9, 'is_default' => true],
                    ['sku' => 'GCTH-AERO-V2-XAM', 'name' => 'Xám bạc / Có gác chân', 'color' => 'Xám bạc', 'size' => 'Tiêu chuẩn Ergonomic', 'material' => 'Lưới Wintex + Hợp kim nhôm', 'price' => 5800000, 'sale_price' => 4990000, 'stock' => 6, 'is_default' => false],
                ],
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
                'description' => 'Thân gỗ sồi tự nhiên kết hợp chao vải linen tản sáng dịu mắt.',
                'variants' => [
                    ['sku' => 'DC-MINIMAL-01-BE', 'name' => 'Chao kem / Chân sồi 1m55', 'color' => 'Kem - Gỗ sồi', 'size' => 'Cao 155 cm', 'material' => 'Gỗ sồi + Vải Linen', 'price' => 1650000, 'sale_price' => 1290000, 'stock' => 0, 'is_default' => true],
                ],
            ],
        ];

        foreach ($products as $item) {
            $slug = $item['slug'];
            $thumbnail = "/images/products/{$slug}-1.jpg";
            $variants = $item['variants'] ?? [];

            $product = Product::withTrashed()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryIds[$item['category_slug']],
                    'brand_id' => $brandIds[$item['brand_slug']],
                    'name' => $item['name'],
                    'sku' => $item['sku'],
                    'thumbnail' => $thumbnail,
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'sale_price' => $item['sale_price'],
                    'stock' => $item['stock'],
                    'sold_count' => $item['sold_count'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                    'deleted_at' => null,
                ]
            );

            foreach ($variants as $variant) {
                ProductVariant::updateOrCreate(
                    ['sku' => $variant['sku']],
                    array_merge($variant, [
                        'product_id' => $product->id,
                        'image' => $thumbnail,
                        'is_active' => true,
                    ])
                );
            }
        }
    }
}
