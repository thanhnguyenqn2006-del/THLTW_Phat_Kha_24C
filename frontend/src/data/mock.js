// Dữ liệu tĩnh cho giao diện demo Admin (Sweet Cake - Admin Panel).
// Tên trường bám theo cấu trúc CSDL để dễ chuyển sang gọi API Laravel.

export const categories = [
  { id: 1, parent_id: null, name: "Bánh kem", slug: "banh-kem", status: 1 },
  { id: 2, parent_id: null, name: "Bánh mousse", slug: "banh-mousse", status: 1 },
  { id: 3, parent_id: null, name: "Bánh cupcake", slug: "banh-cupcake", status: 1 },
  { id: 4, parent_id: null, name: "Cookies & Macaron", slug: "cookies-macaron", status: 1 },
  { id: 5, parent_id: 1, name: "Bánh kem dâu tây", slug: "banh-kem-dau-tay", status: 1 },
  { id: 6, parent_id: 1, name: "Bánh kem Chocolate", slug: "banh-kem-chocolate", status: 1 },
];

export const brands = [
  { id: 1, name: "Sweet Cake House", slug: "sweet-cake-house", status: 1 },
  { id: 2, name: "Le Petit Paris", slug: "le-petit-paris", status: 1 },
  { id: 3, name: "Matcha Kyoto Lab", slug: "matcha-kyoto-lab", status: 1 },
  { id: 4, name: "Artisan Oven", slug: "artisan-oven", status: 1 },
  { id: 5, name: "Gluten-Free Corner", slug: "gluten-free-corner", status: 0 },
];

export const products = [
  {
    id: 1,
    category_id: 6,
    brand_id: 1,
    sku: "SC-CH01",
    name: "Bánh Chocolate",
    slug: "banh-chocolate",
    price: 420000,
    sale_price: 380000,
    quantity: 28,
    sold_count: 1250,
    accent: "chocolate",
    thumbnail: "/images/cakes/chocolate.png",
    short_description: "Cốt bánh cacao Bỉ 70% đậm đà phủ ganache mềm mịn.",
    is_featured: 1,
    status: 1,
  },
  {
    id: 2,
    category_id: 1,
    brand_id: 1,
    sku: "SC-RV02",
    name: "Bánh Red Velvet",
    slug: "banh-red-velvet",
    price: 450000,
    sale_price: 420000,
    quantity: 19,
    sold_count: 980,
    accent: "redvelvet",
    thumbnail: "/images/cakes/red-velvet.jpg",
    short_description: "Bánh nhung đỏ cổ điển kết hợp kem phô mai cream cheese béo dịu.",
    is_featured: 1,
    status: 1,
  },
  {
    id: 3,
    category_id: 2,
    brand_id: 2,
    sku: "SC-CS03",
    name: "Bánh Cheesecake",
    slug: "banh-cheesecake",
    price: 310000,
    sale_price: 285000,
    quantity: 22,
    sold_count: 720,
    accent: "cheese",
    thumbnail: "/images/cakes/cheesecake.jpg",
    short_description: "Cheesecake nướng New York mềm tan kết hợp sốt chanh dây tươi.",
    is_featured: 1,
    status: 1,
  },
  {
    id: 4,
    category_id: 2,
    brand_id: 3,
    sku: "SC-MC04",
    name: "Bánh Matcha",
    slug: "banh-matcha",
    price: 290000,
    sale_price: 250000,
    quantity: 15,
    sold_count: 610,
    accent: "matcha",
    thumbnail: "/images/cakes/matcha.png",
    short_description: "Mousse trà xanh Uji Nhật Bản thơm dịu, ít ngọt.",
    is_featured: 1,
    status: 1,
  },
  {
    id: 5,
    category_id: 5,
    brand_id: 1,
    sku: "SC-DT05",
    name: "Bánh Dâu Tây",
    slug: "banh-dau-tay",
    price: 390000,
    sale_price: 350000,
    quantity: 18,
    sold_count: 540,
    accent: "strawberry",
    thumbnail: "/images/cakes/hero-slice.png",
    short_description: "Kem tươi whipping Pháp phủ dâu tây Đà Lạt hái mới mỗi ngày.",
    is_featured: 1,
    status: 1,
  },
  {
    id: 6,
    category_id: 3,
    brand_id: 4,
    sku: "SC-CP06",
    name: "Cupcake Vani Dâu (Hộp 6 cái)",
    slug: "cupcake-vani-dau-hop-6",
    price: 180000,
    sale_price: null,
    quantity: 30,
    sold_count: 430,
    accent: "strawberry",
    thumbnail: "/images/cakes/hero-slice.png",
    short_description: "Cupcake kem bơ hoa hồng trang trí dâu tây tươi.",
    is_featured: 1,
    status: 1,
  },
  {
    id: 7,
    category_id: 2,
    brand_id: 2,
    sku: "SC-TR07",
    name: "Tiramisu Mascarpone Ý",
    slug: "tiramisu-mascarpone-y",
    price: 340000,
    sale_price: 310000,
    quantity: 12,
    sold_count: 390,
    accent: "chocolate",
    thumbnail: "/images/cakes/chocolate.png",
    short_description: "Phô mai Mascarpone Ý hòa quyện cà phê Espresso rang xay.",
    is_featured: 1,
    status: 1,
  },
  {
    id: 8,
    category_id: 4,
    brand_id: 2,
    sku: "SC-MA08",
    name: "Hộp Macaron Pháp 12 vị Pastel",
    slug: "hop-macaron-phap-12-vi-pastel",
    price: 320000,
    sale_price: 289000,
    quantity: 14,
    sold_count: 310,
    accent: "strawberry",
    thumbnail: "/images/cakes/hero-slice.png",
    short_description: "12 hương vị mâm xôi, hạt dẻ cười, socola và caramel muối.",
    is_featured: 0,
    status: 1,
  },
  {
    id: 9,
    category_id: 3,
    brand_id: 4,
    sku: "SC-CP09",
    name: "Cupcake Socola Hạt Phỉ",
    slug: "cupcake-socola-hat-phi",
    price: 195000,
    sale_price: null,
    quantity: 0,
    sold_count: 260,
    accent: "chocolate",
    thumbnail: "/images/cakes/chocolate.png",
    short_description: "Nhân sốt Nutella tan chảy bên trong cốt bánh cacao.",
    is_featured: 0,
    status: 1,
  },
  {
    id: 10,
    category_id: 4,
    brand_id: 1,
    sku: "SC-CK10",
    name: "Cookies Bơ Hạnh Nhân Hộp Thiếc",
    slug: "cookies-bo-hanh-nhan",
    price: 150000,
    sale_price: 135000,
    quantity: 40,
    sold_count: 225,
    accent: "cheese",
    thumbnail: "/images/cakes/cheesecake.jpg",
    short_description: "Bánh quy bơ giòn thơm kết hợp hạnh nhân lát rang vàng.",
    is_featured: 0,
    status: 1,
  },
  {
    id: 11,
    category_id: 2,
    brand_id: 3,
    sku: "SC-MS11",
    name: "Mousse Chanh Dây Nhiệt Đới",
    slug: "mousse-chanh-day-nhiet-doi",
    price: 240000,
    sale_price: null,
    quantity: 9,
    sold_count: 195,
    accent: "cheese",
    thumbnail: "/images/cakes/cheesecake.jpg",
    short_description: "Vị chua thanh mát dịu nhẹ kết hợp đế bánh quy bơ.",
    is_featured: 0,
    status: 1,
  },
  {
    id: 12,
    category_id: 1,
    brand_id: 2,
    sku: "SC-OP12",
    name: "Bánh Opera Socola Vàng 24K",
    slug: "banh-opera-socola-vang-24k",
    price: 580000,
    sale_price: null,
    quantity: 0,
    sold_count: 110,
    accent: "chocolate",
    thumbnail: "/images/cakes/chocolate.png",
    short_description: "Phiên bản đặc biệt nhận đặt trước theo mùa lễ hội.",
    is_featured: 0,
    status: 0,
  },
];

export const members = [
  { id: 1, full_name: "Nguyễn Văn A", email: "vana.nguyen@gmail.com", phone: "0901234567", status: 1, created_at: "2026-08-01T08:00:00" },
  { id: 2, full_name: "Trần Thị B", email: "thib.tran@gmail.com", phone: "0912345678", status: 1, created_at: "2026-08-05T10:30:00" },
  { id: 3, full_name: "Lê Thị C", email: "thic.le@gmail.com", phone: "0923456789", status: 1, created_at: "2026-08-12T14:15:00" },
  { id: 4, full_name: "Phạm Văn D", email: "vand.pham@gmail.com", phone: "0934567890", status: 1, created_at: "2026-09-02T09:45:00" },
  { id: 5, full_name: "Hoàng Thị E", email: "thie.hoang@gmail.com", phone: "0945678901", status: 1, created_at: "2026-09-10T16:20:00" },
  { id: 6, full_name: "Đặng Gia Huy", email: "huy.dang@gmail.com", phone: "0956789012", status: 0, created_at: "2026-09-18T11:05:00" },
];

// status đơn hàng: 0 Đang xử lý, 1 Đã xác nhận, 2 Đang giao, 3 Đã giao, 4 Đã hủy
export const ORDER_STATUS = ["Đang xử lý", "Đã xác nhận", "Đang giao", "Đã giao", "Đã hủy"];

export const orders = [
  { id: 6, member_id: 1, order_code: "DH1258", receiver_name: "Nguyễn Văn A", receiver_phone: "0901234567", receiver_address: "128 Nguyễn Thị Minh Khai, Q.3, TP.HCM", payment_status: "paid", total: 285000, payment_method: "banking", status: 0, created_at: "2026-12-02T14:35:00" },
  { id: 5, member_id: 2, order_code: "DH1257", receiver_name: "Trần Thị B", receiver_phone: "0912345678", receiver_address: "45 Lê Lợi, Q.1, TP.HCM", payment_status: "paid", total: 420000, payment_method: "COD", status: 3, created_at: "2026-12-02T13:32:00" },
  { id: 4, member_id: 3, order_code: "DH1256", receiver_name: "Lê Thị C", receiver_phone: "0923456789", receiver_address: "88 Phan Xích Long, Phú Nhuận, TP.HCM", payment_status: "unpaid", total: 180000, payment_method: "momo", status: 0, created_at: "2026-12-02T12:50:00" },
  { id: 3, member_id: 4, order_code: "DH1255", receiver_name: "Phạm Văn D", receiver_phone: "0934567890", receiver_address: "210 Cộng Hòa, Tân Bình, TP.HCM", payment_status: "paid", total: 310000, payment_method: "COD", status: 3, created_at: "2026-12-02T11:20:00" },
  { id: 2, member_id: 5, order_code: "DH1254", receiver_name: "Hoàng Thị E", receiver_phone: "0945678901", receiver_address: "19 Võ Văn Ngân, Thủ Đức, TP.HCM", payment_status: "unpaid", total: 250000, payment_method: "COD", status: 2, created_at: "2026-12-02T10:15:00" },
  { id: 1, member_id: 6, order_code: "DH1253", receiver_name: "Đặng Gia Huy", receiver_phone: "0956789012", receiver_address: "302 Nguyễn Văn Linh, Q.7, TP.HCM", payment_status: "paid", total: 380000, payment_method: "banking", status: 3, created_at: "2026-12-01T19:10:00" },
];

export const orderItems = [
  { id: 1, order_id: 6, product_id: 3, product_name: "Bánh Cheesecake", price: 285000, quantity: 1, subtotal: 285000 },
  { id: 2, order_id: 5, product_id: 2, product_name: "Bánh Red Velvet", price: 420000, quantity: 1, subtotal: 420000 },
  { id: 3, order_id: 4, product_id: 6, product_name: "Cupcake Vani Dâu (Hộp 6 cái)", price: 180000, quantity: 1, subtotal: 180000 },
  { id: 4, order_id: 3, product_id: 7, product_name: "Tiramisu Mascarpone Ý", price: 310000, quantity: 1, subtotal: 310000 },
  { id: 5, order_id: 2, product_id: 4, product_name: "Bánh Matcha", price: 250000, quantity: 1, subtotal: 250000 },
  { id: 6, order_id: 1, product_id: 1, product_name: "Bánh Chocolate", price: 380000, quantity: 1, subtotal: 380000 },
];

export const dashboardSummary = {
  adminName: "Lê Duy Kha",
  adminRole: "Quản trị viên",
  dateRange: "01/12/2026 - 07/12/2026",
  unreadNotifications: 3,
  pendingOrdersBadge: 12,
  stats: [
    { key: "orders", label: "Tổng đơn hàng", value: "1.248", trend: "+12% so với tuần trước", tone: "pink" },
    { key: "revenue", label: "Doanh thu", value: "48.750.000đ", trend: "+18% so với tuần trước", tone: "amber" },
    { key: "customers", label: "Khách hàng mới", value: "842", trend: "+10% so với tuần trước", tone: "purple" },
    { key: "sold", label: "Sản phẩm bán ra", value: "3.420", trend: "+15% so với tuần trước", tone: "mint" },
  ],
  revenueSeries: {
    "7d": {
      label: "7 ngày",
      highlight: "48.75tr",
      points: [
        { label: "T2", value: 18.0 },
        { label: "T3", value: 22.8 },
        { label: "T4", value: 29.2 },
        { label: "T5", value: 33.6 },
        { label: "T6", value: 38.4 },
        { label: "T7", value: 38.6 },
        { label: "CN", value: 43.2 },
      ],
    },
    "30d": {
      label: "30 ngày",
      highlight: "164.2tr",
      points: [
        { label: "Tuần 1", value: 24.5 },
        { label: "Tuần 2", value: 31.0 },
        { label: "Tuần 3", value: 36.8 },
        { label: "Tuần 4", value: 44.6 },
      ],
    },
    "90d": {
      label: "90 ngày",
      highlight: "492.0tr",
      points: [
        { label: "T10", value: 28.0 },
        { label: "T11", value: 37.5 },
        { label: "T12", value: 46.8 },
      ],
    },
    "1y": {
      label: "1 năm",
      highlight: "1.82tỷ",
      points: [
        { label: "Q1", value: 22.0 },
        { label: "Q2", value: 29.5 },
        { label: "Q3", value: 35.4 },
        { label: "Q4", value: 47.2 },
      ],
    },
  },
  orderBreakdown: [
    { name: "Bánh kem", percent: 40.2, color: "#ee5a86" },
    { name: "Bánh mousse", percent: 32.5, color: "#f9bfd0" },
    { name: "Bánh cupcake", percent: 18.1, color: "#d79fe5" },
    { name: "Khác", percent: 9.2, color: "#fddcb4" },
  ],
};

export const cartItems = [
  { product_id: 1, quantity: 1, price: 380000 },
  { product_id: 5, quantity: 1, price: 350000 },
];

export const settings = {
  site_name: "Sweet Cake",
  hotline: "1900 6868",
  email: "hotro@sweetcake.vn",
  address: "12 Nguyễn Văn Bảo, Gò Vấp, TP.HCM",
  facebook: "https://facebook.com/sweetcakevn",
  shipping_fee: 25000,
  free_shipping_from: 500000,
};

export const postCategories = [
  { id: 1, name: "Nghệ thuật làm bánh", slug: "nghe-thuat-lam-banh", status: 1 },
  { id: 2, name: "Ưu đãi & Sự kiện", slug: "uu-dai-su-kien", status: 1 },
  { id: 3, name: "Mẹo bảo quản bánh", slug: "meo-bao-quan-banh", status: 1 },
];

export const posts = [
  {
    id: 1,
    post_category_id: 1,
    title: "Bí quyết nướng cốt bánh Red Velvet mềm ẩm chuẩn tiệm",
    slug: "bi-quyet-nuong-cot-banh-red-velvet-mem-am",
    summary: "Kết hợp buttermilk tươi và bột cacao nguyên chất giúp bánh giữ ẩm tự nhiên.",
    content: "<p>Bánh Red Velvet ngon đòi hỏi sự cân bằng giữa độ chua nhẹ và lớp kem phô mai...</p>",
    thumbnail: null,
    view_count: 340,
    status: 1,
    published_at: "2026-12-01T08:00:00",
  },
  {
    id: 2,
    post_category_id: 2,
    title: "Ưu đãi đặc biệt tháng 12: Giảm ngay 20% cho đơn từ 500k",
    slug: "uu-dai-dac-biet-thang-12-giam-20",
    summary: "Áp dụng cho toàn bộ dòng bánh kem sinh nhật, mousse và cupcake.",
    content: "<p>Tặng kèm nến số và thiệp viết tay khi đặt bánh trước 4 giờ...</p>",
    thumbnail: null,
    view_count: 215,
    status: 1,
    published_at: "2026-12-02T08:00:00",
  },
  {
    id: 3,
    post_category_id: 3,
    title: "Cách bảo quản bánh kem dâu tây giữ trọn hương vị trong 48 giờ",
    slug: "cach-bao-quan-banh-kem-dau-tay",
    summary: "Nhiệt độ tủ mát lý tưởng 2–5°C giúp lớp kem tươi không bị tách nước.",
    content: "<p>Đậy kín hộp bánh khi bảo quản ngăn mát để bánh không ám mùi thực phẩm khác...</p>",
    thumbnail: null,
    view_count: 145,
    status: 1,
    published_at: "2026-12-02T10:00:00",
  },
  {
    id: 4,
    post_category_id: 1,
    title: "Gợi ý set bánh cupcake trang trí tiệc Giáng Sinh 2026",
    slug: "goi-y-set-banh-cupcake-giang-sinh",
    summary: "Bài viết đang hoàn thiện hình ảnh minh họa và bảng giá chi tiết.",
    content: "<p>Đang cập nhật...</p>",
    thumbnail: null,
    view_count: 0,
    status: 0,
    published_at: null,
  },
];

export const pages = [
  { id: 1, title: "Giới thiệu Sweet Cake", slug: "gioi-thieu", content: "<p>Tiệm bánh ngọt thủ công nướng mới mỗi ngày tại TP.HCM...</p>", status: 1, updated_at: "2026-12-01T08:00:00" },
  { id: 2, title: "Chính sách đặt bánh & đổi trả", slug: "chinh-sach-doi-tra", content: "<p>Hỗ trợ đổi mới 100% nếu bánh hư hỏng trong quá trình giao nhận...</p>", status: 1, updated_at: "2026-12-01T08:00:00" },
  { id: 3, title: "Hướng dẫn giao bánh giữ lạnh hỏa tốc", slug: "giao-banh-hoa-toc", content: "<p>Giao trong 60 phút nội thành, miễn phí ship đơn từ 500.000đ...</p>", status: 1, updated_at: "2026-12-01T08:00:00" },
];

export const menus = [
  { id: 1, parent_id: null, name: "Trang chủ", link: "/", position: "header", sort_order: 1, status: 1 },
  { id: 2, parent_id: null, name: "Thực đơn bánh", link: "/products", position: "header", sort_order: 2, status: 1 },
  { id: 3, parent_id: null, name: "Góc tiệm bánh", link: "/posts", position: "header", sort_order: 3, status: 1 },
  { id: 4, parent_id: null, name: "Đặt bánh theo yêu cầu", link: "/contact", position: "header", sort_order: 4, status: 1 },
  { id: 5, parent_id: null, name: "Giới thiệu", link: "/pages/gioi-thieu", position: "footer", sort_order: 1, status: 1 },
  { id: 6, parent_id: null, name: "Chính sách đổi trả", link: "/pages/chinh-sach-doi-tra", position: "footer", sort_order: 2, status: 1 },
  { id: 7, parent_id: null, name: "Giao bánh hỏa tốc", link: "/pages/giao-banh-hoa-toc", position: "footer", sort_order: 3, status: 1 },
  { id: 8, parent_id: null, name: "Bánh kem sinh nhật", link: "/products?category=banh-kem", position: "sidebar", sort_order: 1, status: 1 },
];

export const banners = [
  { id: 1, title: "Bánh Kem Dâu Tây Tươi – Ngọt Dịu Tự Nhiên", image: null, link: "/products", position: "slider", sort_order: 1, status: 1 },
  { id: 2, title: "Ưu đãi đặc biệt giảm ngay 20% đơn từ 500k", image: null, link: "/products?category=banh-mousse", position: "slider", sort_order: 2, status: 1 },
  { id: 3, title: "Miễn phí giao lạnh nội thành đơn từ 500.000đ", image: null, link: "/pages/giao-banh-hoa-toc", position: "footer", sort_order: 1, status: 1 },
];

export const promotions = [
  {
    id: 1,
    code: "SWEET20",
    name: "Ưu đãi đặc biệt: Giảm ngay 20% cho đơn từ 500k",
    discount_type: "percent",
    discount_value: 20,
    max_discount: 150000,
    min_order_value: 500000,
    quantity: 150,
    used_count: 42,
    start_date: "2026-12-01T00:00:00",
    end_date: "2027-12-31T23:59:59",
    status: 1,
  },
  {
    id: 2,
    code: "BANH30K",
    name: "Giảm thẳng 30.000đ đơn từ 200K",
    discount_type: "fixed",
    discount_value: 30000,
    max_discount: null,
    min_order_value: 200000,
    quantity: 200,
    used_count: 68,
    start_date: "2026-01-01T00:00:00",
    end_date: "2027-12-31T23:59:59",
    status: 1,
  },
  {
    id: 3,
    code: "NOEL2026",
    name: "Ưu đãi tiệc Giáng Sinh 2026",
    discount_type: "percent",
    discount_value: 15,
    max_discount: 120000,
    min_order_value: 350000,
    quantity: 80,
    used_count: 0,
    start_date: "2026-12-20T00:00:00",
    end_date: "2027-01-05T23:59:59",
    status: 1,
  },
  {
    id: 4,
    code: "FREESHIP",
    name: "Hỗ trợ phí giao bánh lạnh 25.000đ",
    discount_type: "fixed",
    discount_value: 25000,
    max_discount: null,
    min_order_value: 150000,
    quantity: 50,
    used_count: 50,
    start_date: "2026-08-01T00:00:00",
    end_date: "2026-08-31T23:59:59",
    status: 1,
  },
];

export const contacts = [
  { id: 1, full_name: "Ngô Thị Lan", email: "lan.ngo@gmail.com", phone: "0967890123", subject: "Đặt bánh kem dâu tây viết tên bé", message: "Mình muốn đặt bánh dâu tây 20cm ít ngọt và viết chữ Chúc Mừng Sinh Nhật giao lúc 17h.", status: 0, reply_note: null, created_at: "2026-12-02T10:00:00" },
  { id: 2, full_name: "Bùi Văn Nam", email: "nam.bui@gmail.com", phone: "0918222333", subject: "Tư vấn teabreak 30 phần", message: "Văn phòng cần báo giá set bánh mousse, cupcake và cheesecake cho cuộc họp sáng thứ 6.", status: 1, reply_note: "Đã gửi menu báo giá qua email và xác nhận cọc 50%.", created_at: "2026-12-01T15:30:00" },
  { id: 3, full_name: "Hoàng Minh Tú", email: "tu.hoang@gmail.com", phone: "0988777666", subject: "Hỏi thành phần bánh Matcha", message: "Bánh Matcha có dùng đường ăn kiêng không ạ?", status: 0, reply_note: null, created_at: "2026-12-02T09:10:00" },
];

export const stockReceipts = [
  { id: 1, code: "PN2612010001", type: "in", supplier: "Công ty Bơ Sữa Anchor VN", reason: null, total_amount: 18500000, admin: "Lê Duy Kha", created_at: "2026-12-01T09:00:00" },
  { id: 2, code: "PX2612020001", type: "out", supplier: null, reason: "Xuất nguyên liệu mẻ bánh sáng Q.1", total_amount: 4200000, admin: "Bếp trưởng", created_at: "2026-12-02T06:00:00" },
  { id: 3, code: "PN2612020002", type: "in", supplier: "Nông trại Dâu Tây Đà Lạt", reason: null, total_amount: 9600000, admin: "Nhân viên kho", created_at: "2026-12-02T10:15:00" },
];

// ---- Các hàm truy vấn dữ liệu mẫu ----

export function getProductBySlug(slug) {
  return products.find((p) => p.slug === slug && p.status === 1);
}

export function getProductById(id) {
  return products.find((p) => p.id === Number(id));
}

export function getCategoryName(id) {
  return categories.find((c) => c.id === id)?.name ?? "—";
}

export function getBrandName(id) {
  return brands.find((b) => b.id === id)?.name ?? "—";
}

export function getCartLines() {
  return cartItems.map((item) => ({
    ...item,
    product: getProductById(item.product_id),
    subtotal: item.price * item.quantity,
  }));
}

export function getOrderItems(orderId) {
  return orderItems.filter((i) => i.order_id === Number(orderId));
}
