# Ghi chú tiến độ API (`DangVuThanhPhat`)

## 1. Các việc đã hoàn thành

### Cấu hình API & CSDL
- Cài `laravel/sanctum` và bật API routing (`routes/api.php`, `bootstrap/app.php`).
- Lưu file SQL mẫu của nhóm tại `backend/database/thltw_shop.sql` và đồng bộ `CatalogSeeder.php` theo dữ liệu **Nội Thất PhatKha**.
- Thêm Feature Test `backend/tests/Feature/PublicCatalogApiTest.php` (5 tests pass).
- Tạo sẵn Postman Collection tại `docs/THLTW_Catalog_API.postman_collection.json`.

### 5 API công khai đã làm xong
1. **`GET /api/categories`** — `CategoryController@index`
   - Lấy danh sách danh mục gốc đang hiển thị (`is_active = true`, `parent_id = null`), kèm danh mục con đang hiển thị (`children`), sắp xếp theo `sort_order`.
2. **`GET /api/categories/{slug}`** — `CategoryController@show`
   - Lấy chi tiết 1 danh mục đang hiển thị (kèm `children`) theo `slug` hoặc `id` (ví dụ `/api/categories/phong-khach` hoặc `/api/categories/1`). Trả `404` nếu không tồn tại hoặc đang ẩn.
3. **`GET /api/brands`** — `BrandController@index`
   - Lấy danh sách thương hiệu đang hiển thị (`is_active = true`), sắp xếp theo `name`.
4. **`GET /api/products`** — `ProductController@index`
   - Lấy danh sách sản phẩm đang hiển thị (`is_active = true`), eager load `category` & `brand`, có phân trang (`data`, `links`, `meta`).
   - Mặc định **12** sản phẩm/trang (`?page=2`), cho phép người dùng chọn số lượng qua `?per_page=...` (từ `1` đến `100`, ví dụ `?per_page=5`).
5. **`GET /api/products/{slug}`** — `ProductController@show`
   - Lấy chi tiết 1 sản phẩm đang hiển thị theo `slug` hoặc `id` (ví dụ `/api/products/sofa-goc-l-vai-ni-bac-au-oslo-2m6` hoặc `/api/products/1`), kèm `description`, `category`, `brand`, và danh sách `images` sắp xếp theo `sort_order`. Trả `404` nếu không tồn tại hoặc đang ẩn.

## 2. Các API còn lại chưa làm (bàn giao làm tiếp)
- `GET /api/brands/{id}` / `GET /api/brands/{slug}` (lấy 1 thương hiệu theo id/slug)
- Các API lọc/tìm kiếm nâng cao, xác thực người dùng, giỏ hàng, đơn hàng.

## 3. Hướng dẫn chạy lại khi pull nhánh này
1. Trong `backend/`: chạy `composer install` và tạo `.env` từ `.env.example` (chỉnh `DB_CONNECTION=mysql`, `DB_DATABASE=thltw_shop`, chạy `php artisan key:generate`).
2. Tạo database `thltw_shop` trong MySQL và import `backend/database/thltw_shop.sql`, sau đó chạy `php artisan migrate` (không chạy `migrate:fresh`).
3. Chạy `php artisan serve` và test các endpoint với header `Accept: application/json` (hoặc import `docs/THLTW_Catalog_API.postman_collection.json` vào Postman).
