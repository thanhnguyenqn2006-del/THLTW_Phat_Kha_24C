<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSeeder extends Seeder
{
    /**
     * Seed website settings, navigation menus, order status histories, and stock vouchers.
     */
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('role', 'admin')->value('id');

        $settings = [
            ['key' => 'site_name', 'value' => 'Nội Thất PhatKha', 'group' => 'general'],
            ['key' => 'logo', 'value' => '/images/logo.png', 'group' => 'general'],
            ['key' => 'favicon', 'value' => '/favicon.ico', 'group' => 'general'],
            ['key' => 'hotline', 'value' => '1900 6868', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'cskh@noithat.vn', 'group' => 'contact'],
            ['key' => 'address', 'value' => '120 Nguyễn Thị Minh Khai, Quận 3, TP.HCM', 'group' => 'contact'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/noithatphatkha', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/noithatphatkha', 'group' => 'social'],
            ['key' => 'youtube_url', 'value' => 'https://youtube.com/@noithatphatkha', 'group' => 'social'],
            ['key' => 'seo_title', 'value' => 'Nội Thất PhatKha - Đồ Nội Thất Hiện Đại & Gỗ Tự Nhiên', 'group' => 'seo'],
            ['key' => 'seo_description', 'value' => 'Cửa hàng nội thất phòng khách, phòng ngủ, phòng ăn và văn phòng chất lượng cao.', 'group' => 'seo'],
            ['key' => 'seo_keywords', 'value' => 'nội thất, sofa, bàn trà, giường ngủ, bàn ăn, ghế công thái học', 'group' => 'seo'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $menus = [
            ['name' => 'Trang chủ', 'link' => '/', 'position' => 'header', 'sort_order' => 1],
            ['name' => 'Sản phẩm', 'link' => '/products', 'position' => 'header', 'sort_order' => 2],
            ['name' => 'Phòng khách', 'link' => '/products?category=phong-khach', 'position' => 'header', 'sort_order' => 3],
            ['name' => 'Phòng ngủ', 'link' => '/products?category=phong-ngu', 'position' => 'header', 'sort_order' => 4],
            ['name' => 'Bài viết', 'link' => '/posts', 'position' => 'header', 'sort_order' => 5],
            ['name' => 'Liên hệ', 'link' => '/contact', 'position' => 'header', 'sort_order' => 6],
            ['name' => 'Giới thiệu', 'link' => '/pages/gioi-thieu', 'position' => 'footer', 'sort_order' => 1],
            ['name' => 'Chính sách đổi trả', 'link' => '/pages/chinh-sach-doi-tra', 'position' => 'footer', 'sort_order' => 2],
            ['name' => 'Hướng dẫn mua hàng', 'link' => '/pages/huong-dan-mua-hang', 'position' => 'footer', 'sort_order' => 3],
            ['name' => 'Chính sách giao hàng', 'link' => '/pages/chinh-sach-giao-hang', 'position' => 'footer', 'sort_order' => 4],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->updateOrInsert(
                ['name' => $menu['name'], 'position' => $menu['position']],
                array_merge($menu, ['parent_id' => null, 'target' => '_self', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        // Seed initial status histories for existing orders if empty
        $orders = DB::table('orders')->get();
        foreach ($orders as $order) {
            $exists = DB::table('order_status_histories')->where('order_id', $order->id)->exists();
            if ($exists) {
                continue;
            }

            DB::table('order_status_histories')->insert([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'from_status' => null,
                'to_status' => 'pending',
                'note' => 'Khách hàng khởi tạo đơn hàng',
                'created_at' => $order->created_at,
                'updated_at' => $order->created_at,
            ]);

            if ($order->status !== 'pending') {
                DB::table('order_status_histories')->insert([
                    'order_id' => $order->id,
                    'user_id' => $adminId,
                    'from_status' => 'pending',
                    'to_status' => $order->status,
                    'note' => $order->cancel_reason ?? 'Cập nhật trạng thái xử lý đơn hàng',
                    'created_at' => $order->updated_at,
                    'updated_at' => $order->updated_at,
                ]);
            }
        }

        // Seed 2 stock vouchers (1 import, 1 export) without altering already-seeded stock counts
        $products = DB::table('products')->pluck('id', 'slug');
        $sofaId = $products['sofa-goc-l-vai-ni-bac-au-oslo-2m6'] ?? null;
        $chairId = $products['ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2'] ?? null;
        $shelfId = $products['ke-sach-5-tang-khung-thep-phoi-go-skagen'] ?? null;

        if ($sofaId && $chairId) {
            DB::table('stock_vouchers')->updateOrInsert(
                ['code' => 'PN-20261201-001'],
                [
                    'type' => 'import',
                    'reason' => 'Nhập hàng định kỳ đầu tháng',
                    'partner_name' => 'Xưởng Nội Thất Bình Dương',
                    'note' => 'Đã kiểm tra đủ số lượng và chất lượng gỗ sồi.',
                    'created_by' => $adminId,
                    'total_quantity' => 15,
                    'total_amount' => 145000000,
                    'created_at' => $now->copy()->subDays(10),
                    'updated_at' => $now->copy()->subDays(10),
                ]
            );
            $importId = DB::table('stock_vouchers')->where('code', 'PN-20261201-001')->value('id');
            DB::table('stock_voucher_items')->updateOrInsert(
                ['stock_voucher_id' => $importId, 'product_id' => $sofaId],
                ['quantity' => 5, 'unit_cost' => 11500000, 'total_cost' => 57500000, 'created_at' => $now, 'updated_at' => $now]
            );
            DB::table('stock_voucher_items')->updateOrInsert(
                ['stock_voucher_id' => $importId, 'product_id' => $chairId],
                ['quantity' => 10, 'unit_cost' => 3500000, 'total_cost' => 35000000, 'created_at' => $now, 'updated_at' => $now]
            );
        }

        if ($shelfId) {
            DB::table('stock_vouchers')->updateOrInsert(
                ['code' => 'PX-20261201-001'],
                [
                    'type' => 'export',
                    'reason' => 'Xuất trả nhà cung cấp do trầy xước khung thép',
                    'partner_name' => 'Kho Nhà Cung Cấp JYSK',
                    'note' => 'Biên bản lỗi vận chuyển 2 kệ Skagen.',
                    'created_by' => $adminId,
                    'total_quantity' => 2,
                    'total_amount' => 2800000,
                    'created_at' => $now->copy()->subDays(4),
                    'updated_at' => $now->copy()->subDays(4),
                ]
            );
            $exportId = DB::table('stock_vouchers')->where('code', 'PX-20261201-001')->value('id');
            DB::table('stock_voucher_items')->updateOrInsert(
                ['stock_voucher_id' => $exportId, 'product_id' => $shelfId],
                ['quantity' => 2, 'unit_cost' => 1400000, 'total_cost' => 2800000, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
