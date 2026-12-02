<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContentSeeder extends Seeder
{
    /**
     * Seed topics, posts, static pages, and customer contacts.
     */
    public function run(): void
    {
        $now = now();
        $adminId = DB::table('users')->where('role', 'admin')->value('id');
        $memberId = DB::table('users')->where('email', 'phat@noithat.vn')->value('id');

        $topics = [
            [
                'name' => 'Kinh nghiệm chọn nội thất',
                'slug' => 'kinh-nghiem-chon-noi-that',
                'description' => 'Hướng dẫn chọn kích thước, chất liệu và bố trí đồ nội thất hợp lý.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Xu hướng thiết kế 2026',
                'slug' => 'xu-huong-thiet-ke-2026',
                'description' => 'Cập nhật phong cách Scandinavian, Japandi và tối giản hiện đại.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Bảo quản & Chăm sóc gỗ',
                'slug' => 'bao-quan-cham-soc-go',
                'description' => 'Mẹo vệ sinh sofa vải nỉ, da bò và giữ độ bền cho đồ gỗ tự nhiên.',
                'sort_order' => 3,
            ],
        ];

        $topicIds = [];
        foreach ($topics as $topic) {
            DB::table('topics')->updateOrInsert(
                ['slug' => $topic['slug']],
                array_merge($topic, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
            $topicIds[$topic['slug']] = DB::table('topics')->where('slug', $topic['slug'])->value('id');
        }

        $posts = [
            [
                'topic_slug' => 'kinh-nghiem-chon-noi-that',
                'title' => '5 Kinh Nghiệm Chọn Sofa Góc Chữ L Chuẩn Cho Căn Hộ Chung Cư',
                'slug' => '5-kinh-nghiem-chon-sofa-goc-chu-l-cho-chung-cu',
                'excerpt' => 'Cách đo đạc diện tích phòng khách, chọn chất liệu vải nỉ hay da và kiểm tra khung gỗ sồi trước khi đặt mua.',
                'content' => '<p>Sofa chữ L là lựa chọn hàng đầu giúp tối ưu góc chết trong phòng khách chung cư. Trước khi mua, bạn cần đo chiều dài tường, chừa lối đi tối thiểu 75cm và kiểm tra thang máy khi vận chuyển.</p><p>Ngoài ra, nên ưu tiên đệm mút D40 có độ đàn hồi cao và vải nỉ chống thấm nếu nhà có trẻ nhỏ.</p>',
                'days_ago' => 12,
            ],
            [
                'topic_slug' => 'xu-huong-thiet-ke-2026',
                'title' => 'Phong Cách Japandi 2026: Sự Giao Thoa Giữa Tối Giản Nhật Và Bắc Âu',
                'slug' => 'phong-cach-japandi-2026-giao-thoa-nhat-bac-au',
                'excerpt' => 'Tông gỗ sáng ấm áp kết hợp đường nét thanh mảnh đang trở thành xu hướng nội thất được yêu thích nhất.',
                'content' => '<p>Japandi kết hợp tính công năng gọn gàng của Scandinavian với sự tĩnh tại mộc mạc của Wabi-Sabi Nhật Bản. Các món đồ đặc trưng gồm sofa chân gỗ thấp, bàn trà tròn đá tự nhiên và đèn cây linen ánh sáng ấm.</p>',
                'days_ago' => 8,
            ],
            [
                'topic_slug' => 'kinh-nghiem-chon-noi-that',
                'title' => 'Cách Chọn Bàn Nâng Hạ & Ghế Công Thái Học Bảo Vệ Cột Sống',
                'slug' => 'cach-chon-ban-nang-ha-va-ghe-cong-thai-hoc',
                'excerpt' => 'Gợi ý thông số chiều cao bàn, độ tựa lưng lumbar và khoảng cách màn hình cho dân văn phòng làm việc tại nhà.',
                'content' => '<p>Ngồi liên tục nhiều giờ dễ gây đau mỏi thắt lưng và cổ vai gáy. Việc luân phiên đứng - ngồi mỗi 45 phút trên bàn nâng hạ Dual Motor kết hợp ghế lưới công thái học có tựa đầu 3D giúp giảm áp lực cột sống đáng kể.</p>',
                'days_ago' => 5,
            ],
            [
                'topic_slug' => 'bao-quan-cham-soc-go',
                'title' => 'Hướng Dẫn Vệ Sinh Và Bảo Quản Nội Thất Gỗ Sồi Luôn Bền Đẹp',
                'slug' => 'huong-dan-ve-sinh-noi-that-go-soi-ben-dep',
                'excerpt' => 'Những lưu ý về độ ẩm, ánh nắng trực tiếp và dung dịch lau chùi an toàn cho bề mặt gỗ phủ PU.',
                'content' => '<p>Tránh đặt giường hoặc kệ tivi gỗ sồi sát cửa sổ nắng gắt trực tiếp trong thời gian dài. Chỉ cần dùng khăn microfiber ẩm vắt ráo để lau bụi định kỳ và dùng lót ly khi đặt đồ uống nóng lên mặt bàn.</p>',
                'days_ago' => 3,
            ],
            [
                'topic_slug' => 'xu-huong-thiet-ke-2026',
                'title' => 'Gợi Ý Phối Màu Bàn Ăn Gỗ Cho Không Gian Bếp Ấm Cúng',
                'slug' => 'goi-y-phoi-mau-ban-an-go-cho-khong-gian-bep',
                'excerpt' => 'Chọn bàn ăn gỗ tự nhiên 4 ghế hay 6 ghế và cách kết hợp đèn thả trần tạo điểm nhấn.',
                'content' => '<p>Với gia đình 4-6 thành viên, bộ bàn ăn 1m6 gỗ cao su màu nâu óc chó phối cùng ghế nệm màu kem hoặc xám nhạt giúp không gian bếp vừa sạch sẽ vừa sang trọng.</p>',
                'days_ago' => 1,
            ],
        ];

        foreach ($posts as $post) {
            $publishedAt = $now->copy()->subDays($post['days_ago']);
            DB::table('posts')->updateOrInsert(
                ['slug' => $post['slug']],
                [
                    'topic_id' => $topicIds[$post['topic_slug']],
                    'author_id' => $adminId,
                    'title' => $post['title'],
                    'slug' => $post['slug'],
                    'thumbnail' => '/images/posts/' . $post['slug'] . '.jpg',
                    'excerpt' => $post['excerpt'],
                    'content' => $post['content'],
                    'is_published' => true,
                    'published_at' => $publishedAt,
                    'created_at' => $publishedAt,
                    'updated_at' => $publishedAt,
                ]
            );
        }

        $pages = [
            [
                'title' => 'Giới thiệu về Nội Thất PhatKha',
                'slug' => 'gioi-thieu',
                'content' => '<h2>Nội Thất PhatKha - Kiến Tạo Không Gian Sống Hiện Đại</h2><p>Chúng tôi cung cấp các sản phẩm nội thất phòng khách, phòng ngủ, phòng ăn và góc làm việc với chất liệu gỗ tự nhiên chuẩn xuất khẩu, bảo hành từ 24 đến 36 tháng.</p><p>Showroom: 120 Nguyễn Thị Minh Khai, Quận 3, TP.HCM.</p>',
            ],
            [
                'title' => 'Chính sách đổi trả & Bảo hành',
                'slug' => 'chinh-sach-doi-tra',
                'content' => '<h2>Chính sách đổi trả trong 7 ngày</h2><p>Khách hàng được hỗ trợ đổi trả miễn phí trong vòng 7 ngày nếu sản phẩm bị lỗi kỹ thuật từ nhà sản xuất, nứt vỡ do vận chuyển hoặc giao sai mẫu.</p><p>Bảo hành kết cấu khung gỗ 24 tháng, phụ kiện ray trượt và piston nâng hạ 36 tháng.</p>',
            ],
            [
                'title' => 'Hướng dẫn mua hàng & Thanh toán',
                'slug' => 'huong-dan-mua-hang',
                'content' => '<h2>Quy trình đặt hàng trực tuyến</h2><ol><li>Tìm kiếm và chọn sản phẩm nội thất phù hợp.</li><li>Kiểm tra tồn kho và thêm vào giỏ hàng.</li><li>Nhập thông tin giao nhận, áp dụng mã giảm giá (nếu có).</li><li>Chọn thanh toán COD, chuyển khoản ngân hàng hoặc ví điện tử.</li></ol>',
            ],
            [
                'title' => 'Chính sách giao hàng & Lắp đặt',
                'slug' => 'chinh-sach-giao-hang',
                'content' => '<h2>Giao hàng và lắp đặt tận nơi</h2><p>Miễn phí giao hàng và lắp đặt nội thành TP.HCM cho đơn hàng từ 5.000.000đ. Thời gian giao hàng từ 1 - 3 ngày làm việc.</p>',
            ],
        ];

        foreach ($pages as $page) {
            DB::table('pages')->updateOrInsert(
                ['slug' => $page['slug']],
                array_merge($page, ['is_active' => true, 'created_at' => $now, 'updated_at' => $now])
            );
        }

        $contacts = [
            [
                'user_id' => $memberId,
                'name' => 'Đặng Vũ Thành Phát',
                'email' => 'phat@noithat.vn',
                'phone' => '0912345678',
                'subject' => 'Tư vấn kích thước Sofa Oslo cho phòng khách 18m2',
                'message' => 'Nhờ shop tư vấn giúp mẫu Sofa Oslo 2m6 có thể đổi góc chữ L sang bên trái không ạ?',
                'status' => 'resolved',
                'admin_note' => 'Đã gọi điện tư vấn khách chọn góc trái, hỗ trợ đặt hàng mẫu SF-OSLO-260.',
                'replied_at' => $now->copy()->subDays(2),
            ],
            [
                'user_id' => null,
                'name' => 'Lê Thảo Vy',
                'email' => 'thaovy@gmail.com',
                'phone' => '0987654321',
                'subject' => 'Báo giá combo nội thất căn hộ 2 phòng ngủ',
                'message' => 'Mình cần báo giá trọn bộ giường ngủ, tủ áo và bộ bàn ăn 6 ghế giao về Bình Thạnh.',
                'status' => 'processing',
                'admin_note' => 'Đang lên bảng báo giá chi tiết kèm mã giảm 10%.',
                'replied_at' => null,
            ],
            [
                'user_id' => null,
                'name' => 'Phạm Quốc Bảo',
                'email' => 'quocbao@gmail.com',
                'phone' => '0977112233',
                'subject' => 'Hỏi thời gian nhập lại hàng Đèn Cây Minimal',
                'message' => 'Cho mình hỏi mẫu Đèn Cây Đứng Chao Vải Minimal khi nào có hàng lại vậy shop?',
                'status' => 'new',
                'admin_note' => null,
                'replied_at' => null,
            ],
        ];

        foreach ($contacts as $contact) {
            DB::table('contacts')->updateOrInsert(
                ['email' => $contact['email'], 'subject' => $contact['subject']],
                array_merge($contact, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
