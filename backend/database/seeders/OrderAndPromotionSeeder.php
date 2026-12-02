<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderAndPromotionSeeder extends Seeder
{
    /**
     * Seed coupons, carts, cart items, orders, and order items.
     */
    public function run(): void
    {
        $now = now();

        $coupons = [
            [
                'code' => 'NOITHAT10',
                'name' => 'Giảm 10% đơn nội thất từ 3 triệu',
                'description' => 'Áp dụng giảm 10% tối đa 1.500.000đ cho đơn hàng từ 3.000.000đ trở lên.',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'max_discount_amount' => 1500000,
                'min_order_amount' => 3000000,
                'usage_limit' => 200,
                'used_count' => 12,
                'starts_at' => $now->copy()->subDays(10),
                'ends_at' => $now->copy()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'CHAOBAN500K',
                'name' => 'Giảm ngay 500.000đ cho đơn từ 5 triệu',
                'description' => 'Ưu đãi khách hàng mới mua sắm nội thất từ 5.000.000đ.',
                'discount_type' => 'fixed',
                'discount_value' => 500000,
                'max_discount_amount' => null,
                'min_order_amount' => 5000000,
                'usage_limit' => 100,
                'used_count' => 8,
                'starts_at' => $now->copy()->subDays(5),
                'ends_at' => $now->copy()->addMonths(2),
                'is_active' => true,
            ],
            [
                'code' => 'FREESHIP200',
                'name' => 'Hỗ trợ vận chuyển 200.000đ',
                'description' => 'Giảm 200.000đ phí giao hàng cho đơn từ 2.000.000đ.',
                'discount_type' => 'fixed',
                'discount_value' => 200000,
                'max_discount_amount' => null,
                'min_order_amount' => 2000000,
                'usage_limit' => null,
                'used_count' => 25,
                'starts_at' => $now->copy()->subDays(20),
                'ends_at' => $now->copy()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'HETHAN2025',
                'name' => 'Mã khuyến mãi cũ đã hết hạn',
                'description' => 'Mã dùng để kiểm thử điều kiện hết hạn.',
                'discount_type' => 'fixed',
                'discount_value' => 300000,
                'max_discount_amount' => null,
                'min_order_amount' => 1000000,
                'usage_limit' => 50,
                'used_count' => 50,
                'starts_at' => $now->copy()->subMonths(6),
                'ends_at' => $now->copy()->subDays(10),
                'is_active' => false,
            ],
        ];

        $couponIds = [];
        foreach ($coupons as $coupon) {
            DB::table('coupons')->updateOrInsert(
                ['code' => $coupon['code']],
                array_merge($coupon, ['created_at' => $now, 'updated_at' => $now])
            );
            $couponIds[$coupon['code']] = DB::table('coupons')->where('code', $coupon['code'])->value('id');
        }

        $users = DB::table('users')->pluck('id', 'email');
        $products = DB::table('products')->get()->keyBy('slug');

        // Seed active carts for 2 members
        $cartData = [
            [
                'email' => 'phat@noithat.vn',
                'coupon_code' => 'NOITHAT10',
                'items' => [
                    ['slug' => 'ban-tra-tron-mat-da-ceramic-chan-sat', 'quantity' => 1],
                    ['slug' => 'ghe-armchair-thu-gian-go-soi-aarhus', 'quantity' => 2],
                ],
            ],
            [
                'email' => 'kha@noithat.vn',
                'coupon_code' => null,
                'items' => [
                    ['slug' => 'ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2', 'quantity' => 1],
                ],
            ],
        ];

        foreach ($cartData as $cartDef) {
            $userId = $users[$cartDef['email']] ?? null;
            if (!$userId) {
                continue;
            }

            $couponId = $cartDef['coupon_code'] ? ($couponIds[$cartDef['coupon_code']] ?? null) : null;

            DB::table('carts')->updateOrInsert(
                ['user_id' => $userId],
                [
                    'session_id' => null,
                    'coupon_id' => $couponId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $cartId = DB::table('carts')->where('user_id', $userId)->value('id');

            foreach ($cartDef['items'] as $item) {
                $product = $products[$item['slug']] ?? null;
                if (!$product) {
                    continue;
                }

                $unitPrice = $product->sale_price ?? $product->price;
                DB::table('cart_items')->updateOrInsert(
                    ['cart_id' => $cartId, 'product_id' => $product->id],
                    [
                        'quantity' => $item['quantity'],
                        'unit_price' => $unitPrice,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        // Seed 5 realistic orders across all order statuses
        $orders = [
            [
                'order_code' => 'ORD-20261201-0001',
                'email' => 'phat@noithat.vn',
                'coupon_code' => 'CHAOBAN500K',
                'customer_name' => 'Đặng Vũ Thành Phát',
                'customer_email' => 'phat@noithat.vn',
                'customer_phone' => '0912345678',
                'shipping_address' => '45 Lê Văn Việt, TP. Thủ Đức, TP.HCM',
                'note' => 'Giao giờ hành chính, gọi trước 30 phút.',
                'payment_method' => 'bank_transfer',
                'payment_status' => 'paid',
                'status' => 'completed',
                'discount_amount' => 500000,
                'shipping_fee' => 0,
                'cancel_reason' => null,
                'cancelled_at' => null,
                'days_ago' => 14,
                'items' => [
                    ['slug' => 'sofa-goc-l-vai-ni-bac-au-oslo-2m6', 'quantity' => 1],
                    ['slug' => 'ban-tra-tron-mat-da-ceramic-chan-sat', 'quantity' => 1],
                ],
            ],
            [
                'order_code' => 'ORD-20261201-0002',
                'email' => 'kha@noithat.vn',
                'coupon_code' => null,
                'customer_name' => 'Lê Duy Kha',
                'customer_email' => 'kha@noithat.vn',
                'customer_phone' => '0923456789',
                'shipping_address' => '88 Võ Văn Ngân, TP. Thủ Đức, TP.HCM',
                'note' => 'Lắp đặt tận phòng giúp mình.',
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'status' => 'shipping',
                'discount_amount' => 0,
                'shipping_fee' => 150000,
                'cancel_reason' => null,
                'cancelled_at' => null,
                'days_ago' => 5,
                'items' => [
                    ['slug' => 'ban-lam-viec-nang-ha-dien-thong-minh-dual-motor', 'quantity' => 1],
                    ['slug' => 'ghe-cong-thai-hoc-luoi-thoang-khi-aeropro-v2', 'quantity' => 1],
                ],
            ],
            [
                'order_code' => 'ORD-20261201-0003',
                'email' => 'minhanh@gmail.com',
                'coupon_code' => 'NOITHAT10',
                'customer_name' => 'Nguyễn Minh Anh',
                'customer_email' => 'minhanh@gmail.com',
                'customer_phone' => '0934567890',
                'shipping_address' => '210 Hai Bà Trưng, Quận 1, TP.HCM',
                'note' => null,
                'payment_method' => 'vnpay',
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'discount_amount' => 1050000,
                'shipping_fee' => 0,
                'cancel_reason' => null,
                'cancelled_at' => null,
                'days_ago' => 2,
                'items' => [
                    ['slug' => 'bo-ban-an-6-ghe-go-cao-su-tu-nhien-dalat', 'quantity' => 1],
                ],
            ],
            [
                'order_code' => 'ORD-20261201-0004',
                'email' => 'phat@noithat.vn',
                'coupon_code' => 'FREESHIP200',
                'customer_name' => 'Đặng Vũ Thành Phát',
                'customer_email' => 'phat@noithat.vn',
                'customer_phone' => '0912345678',
                'shipping_address' => '45 Lê Văn Việt, TP. Thủ Đức, TP.HCM',
                'note' => 'Đơn chờ xác nhận để kiểm thử hủy đơn.',
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'discount_amount' => 200000,
                'shipping_fee' => 200000,
                'cancel_reason' => null,
                'cancelled_at' => null,
                'days_ago' => 1,
                'items' => [
                    ['slug' => 'giuong-ngu-go-soi-tu-nhien-vline-1m8x2m', 'quantity' => 1],
                    ['slug' => 'ban-trang-diem-kem-guong-den-led-cam-ung', 'quantity' => 1],
                ],
            ],
            [
                'order_code' => 'ORD-20261201-0005',
                'email' => 'hoangnam@gmail.com',
                'coupon_code' => null,
                'customer_name' => 'Trần Hoàng Nam',
                'customer_email' => 'hoangnam@gmail.com',
                'customer_phone' => '0945678901',
                'shipping_address' => '15 Phan Xích Long, Phú Nhuận, TP.HCM',
                'note' => null,
                'payment_method' => 'momo',
                'payment_status' => 'refunded',
                'status' => 'cancelled',
                'discount_amount' => 0,
                'shipping_fee' => 50000,
                'cancel_reason' => 'Khách đổi sang kích thước tủ lớn hơn.',
                'cancelled_at' => $now->copy()->subDays(6),
                'days_ago' => 7,
                'items' => [
                    ['slug' => 'ke-sach-5-tang-khung-thep-phoi-go-skagen', 'quantity' => 2],
                ],
            ],
        ];

        foreach ($orders as $orderDef) {
            $subtotal = 0;
            $resolvedItems = [];

            foreach ($orderDef['items'] as $item) {
                $product = $products[$item['slug']] ?? null;
                if (!$product) {
                    continue;
                }
                $unitPrice = (float) ($product->sale_price ?? $product->price);
                $lineTotal = $unitPrice * $item['quantity'];
                $subtotal += $lineTotal;

                $resolvedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_thumbnail' => $product->thumbnail,
                    'unit_price' => $unitPrice,
                    'quantity' => $item['quantity'],
                    'total_price' => $lineTotal,
                ];
            }

            $totalAmount = max(0, $subtotal - $orderDef['discount_amount'] + $orderDef['shipping_fee']);
            $createdAt = $now->copy()->subDays($orderDef['days_ago']);

            DB::table('orders')->updateOrInsert(
                ['order_code' => $orderDef['order_code']],
                [
                    'user_id' => $users[$orderDef['email']] ?? null,
                    'coupon_id' => $orderDef['coupon_code'] ? ($couponIds[$orderDef['coupon_code']] ?? null) : null,
                    'coupon_code' => $orderDef['coupon_code'],
                    'customer_name' => $orderDef['customer_name'],
                    'customer_email' => $orderDef['customer_email'],
                    'customer_phone' => $orderDef['customer_phone'],
                    'shipping_address' => $orderDef['shipping_address'],
                    'note' => $orderDef['note'],
                    'payment_method' => $orderDef['payment_method'],
                    'payment_status' => $orderDef['payment_status'],
                    'status' => $orderDef['status'],
                    'subtotal' => $subtotal,
                    'discount_amount' => $orderDef['discount_amount'],
                    'shipping_fee' => $orderDef['shipping_fee'],
                    'total_amount' => $totalAmount,
                    'cancel_reason' => $orderDef['cancel_reason'],
                    'cancelled_at' => $orderDef['cancelled_at'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );

            $orderId = DB::table('orders')->where('order_code', $orderDef['order_code'])->value('id');

            foreach ($resolvedItems as $line) {
                DB::table('order_items')->updateOrInsert(
                    ['order_id' => $orderId, 'product_id' => $line['product_id']],
                    array_merge($line, ['created_at' => $createdAt, 'updated_at' => $createdAt])
                );
            }
        }
    }
}
