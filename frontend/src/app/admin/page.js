"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useCallback, useEffect, useMemo, useState } from "react";
import AdminOrdersPanel from "@/components/admin/AdminOrdersPanel";
import AdminResourceCrud from "@/components/admin/AdminResourceCrud";
import AdminStocksPanel from "@/components/admin/AdminStocksPanel";
import { AdminContactsPanel, AdminMembersPanel, AdminSettingsPanel } from "@/components/admin/AdminMembersContactsPanel";
import { useStore } from "@/context/StoreContext";
import { apiFetch, formatCurrency, getAdminToken, setAdminToken } from "@/lib/api";

const NAV_ITEMS = [
  { key: "dashboard", label: "Tổng quan" },
  { key: "categories", label: "Danh mục" },
  { key: "brands", label: "Thương hiệu" },
  { key: "products", label: "Sản phẩm" },
  { key: "orders", label: "Đơn hàng" },
  { key: "coupons", label: "Khuyến mãi" },
  { key: "stocks", label: "Kho nhập / xuất" },
  { key: "members", label: "Thành viên" },
  { key: "topics", label: "Chủ đề bài viết" },
  { key: "posts", label: "Bài viết" },
  { key: "pages", label: "Trang đơn" },
  { key: "menus", label: "Menu" },
  { key: "banners", label: "Banner" },
  { key: "contacts", label: "Liên hệ" },
  { key: "settings", label: "Cấu hình website" },
];

export default function AdminDashboardPage() {
  const { showToast } = useStore();
  const router = useRouter();

  const [admin, setAdmin] = useState(null);
  const [checkingAuth, setCheckingAuth] = useState(true);
  const [activeTab, setActiveTab] = useState("dashboard");
  const [dashboard, setDashboard] = useState(null);
  const [lookups, setLookups] = useState({ categories: [], brands: [], topics: [] });

  const loadDashboardAndLookups = useCallback(async () => {
    try {
      const [dashRes, catRes, brandRes, topicRes] = await Promise.all([
        apiFetch("/admin/dashboard", { useAdmin: true }),
        apiFetch("/categories/all"),
        apiFetch("/brands/all"),
        apiFetch("/topics"),
      ]);
      setDashboard(dashRes.data);
      setLookups({
        categories: catRes.data || [],
        brands: brandRes.data || [],
        topics: topicRes.data || [],
      });
    } catch {
      // ignore
    }
  }, []);

  useEffect(() => {
    if (!getAdminToken()) {
      router.replace("/admin/login");
      return;
    }

    apiFetch("/admin/auth/me", { useAdmin: true })
      .then((res) => {
        setAdmin(res.data);
        setCheckingAuth(false);
        loadDashboardAndLookups();
      })
      .catch(() => {
        setAdminToken(null);
        router.replace("/admin/login");
      });
  }, [router, loadDashboardAndLookups]);

  const handleLogout = async () => {
    try {
      await apiFetch("/admin/auth/logout", { method: "POST", useAdmin: true });
    } catch {
      // ignore
    }
    setAdminToken(null);
    router.replace("/admin/login");
  };

  const crudConfigs = useMemo(() => ({
    categories: {
      title: "Danh mục sản phẩm",
      endpoint: "/admin/categories",
      columns: [
        { key: "id", label: "ID" },
        { key: "name", label: "Tên danh mục" },
        { key: "slug", label: "Slug" },
        { key: "products_count", label: "Số SP" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiện" : "Ẩn") },
      ],
      fields: [
        { name: "name", label: "Tên danh mục", required: true },
        { name: "slug", label: "Slug (tự sinh nếu trống)" },
        {
          name: "parent_id",
          label: "Danh mục cha",
          type: "select",
          options: [{ value: "", label: "Không có (danh mục gốc)" }, ...lookups.categories.map((c) => ({ value: String(c.id), label: c.name }))],
        },
        { name: "sort_order", label: "Thứ tự", type: "number", default: 0 },
        { name: "description", label: "Mô tả", type: "textarea", full: true },
        { name: "is_featured", label: "Nổi bật", type: "boolean", default: false },
        { name: "is_active", label: "Trạng thái", type: "boolean", default: true },
      ],
    },
    brands: {
      title: "Thương hiệu",
      endpoint: "/admin/brands",
      columns: [
        { key: "id", label: "ID" },
        { key: "name", label: "Tên thương hiệu" },
        { key: "slug", label: "Slug" },
        { key: "products_count", label: "Số SP" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiện" : "Ẩn") },
      ],
      fields: [
        { name: "name", label: "Tên thương hiệu", required: true },
        { name: "slug", label: "Slug" },
        { name: "logo", label: "Đường dẫn logo" },
        { name: "description", label: "Mô tả", type: "textarea", full: true },
        { name: "is_active", label: "Trạng thái", type: "boolean", default: true },
      ],
    },
    products: {
      title: "Sản phẩm nội thất",
      endpoint: "/admin/products",
      columns: [
        { key: "id", label: "ID" },
        { key: "name", label: "Tên sản phẩm" },
        { key: "price", label: "Giá gốc", currency: true },
        { key: "sale_price", label: "Giá KM", render: (r) => (r.sale_price ? formatCurrency(r.sale_price) : "-") },
        { key: "stock", label: "Tồn kho" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiện" : "Ẩn") },
      ],
      fields: [
        { name: "name", label: "Tên sản phẩm", required: true },
        { name: "sku", label: "Mã SKU" },
        {
          name: "category_id",
          label: "Danh mục",
          type: "select",
          required: true,
          default: lookups.categories[0]?.id ? String(lookups.categories[0].id) : "",
          options: lookups.categories.map((c) => ({ value: String(c.id), label: c.name })),
        },
        {
          name: "brand_id",
          label: "Thương hiệu",
          type: "select",
          options: [{ value: "", label: "Không chọn" }, ...lookups.brands.map((b) => ({ value: String(b.id), label: b.name }))],
        },
        { name: "price", label: "Giá bán (đ)", type: "number", required: true },
        { name: "sale_price", label: "Giá khuyến mãi (đ)", type: "number" },
        { name: "stock", label: "Số lượng tồn kho", type: "number", required: true, default: 10 },
        { name: "thumbnail", label: "Ảnh đại diện" },
        { name: "short_description", label: "Mô tả ngắn", type: "textarea", full: true },
        { name: "description", label: "Mô tả chi tiết", type: "textarea", full: true },
        { name: "is_featured", label: "Nổi bật", type: "boolean", default: false },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
    },
    coupons: {
      title: "Mã khuyến mãi",
      endpoint: "/admin/coupons",
      columns: [
        { key: "code", label: "Mã" },
        { key: "name", label: "Tên chương trình" },
        { key: "discount_value", label: "Mức giảm", render: (r) => (r.discount_type === "percent" ? `${r.discount_value}%` : formatCurrency(r.discount_value)) },
        { key: "used_count", label: "Đã dùng" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hoạt động" : "Tắt") },
      ],
      fields: [
        { name: "code", label: "Mã khuyến mãi", required: true },
        { name: "name", label: "Tên chương trình", required: true },
        { name: "discount_type", label: "Loại giảm", type: "select", default: "fixed", options: [{ value: "fixed", label: "Số tiền cố định (đ)" }, { value: "percent", label: "Phần trăm (%)" }] },
        { name: "discount_value", label: "Giá trị giảm", type: "number", required: true },
        { name: "max_discount_amount", label: "Giảm tối đa (đ)", type: "number" },
        { name: "min_order_amount", label: "Đơn tối thiểu (đ)", type: "number", default: 0 },
        { name: "usage_limit", label: "Giới hạn lượt dùng", type: "number" },
        { name: "starts_at", label: "Ngày bắt đầu", type: "date" },
        { name: "ends_at", label: "Ngày kết thúc", type: "date" },
        { name: "is_active", label: "Kích hoạt", type: "boolean", default: true },
      ],
    },
    topics: {
      title: "Chủ đề bài viết",
      endpoint: "/admin/topics",
      columns: [
        { key: "id", label: "ID" },
        { key: "name", label: "Tên chủ đề" },
        { key: "slug", label: "Slug" },
        { key: "posts_count", label: "Số bài" },
      ],
      fields: [
        { name: "name", label: "Tên chủ đề", required: true },
        { name: "slug", label: "Slug" },
        { name: "sort_order", label: "Thứ tự", type: "number", default: 0 },
        { name: "description", label: "Mô tả", type: "textarea", full: true },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
    },
    posts: {
      title: "Bài viết",
      endpoint: "/admin/posts",
      columns: [
        { key: "id", label: "ID" },
        { key: "title", label: "Tiêu đề" },
        { key: "topic", label: "Chủ đề", render: (r) => r.topic?.name || "-" },
        { key: "is_published", label: "Trạng thái", render: (r) => (r.is_published ? "Đã đăng" : "Nháp") },
      ],
      fields: [
        { name: "title", label: "Tiêu đề bài viết", required: true },
        { name: "slug", label: "Slug" },
        {
          name: "topic_id",
          label: "Chủ đề",
          type: "select",
          options: [{ value: "", label: "Không chọn" }, ...lookups.topics.map((t) => ({ value: String(t.id), label: t.name }))],
        },
        { name: "thumbnail", label: "Ảnh đại diện" },
        { name: "excerpt", label: "Tóm tắt", type: "textarea", full: true },
        { name: "content", label: "Nội dung bài viết", type: "textarea", required: true, full: true },
        { name: "is_published", label: "Xuất bản", type: "boolean", default: true },
      ],
    },
    pages: {
      title: "Trang đơn (Trang tĩnh)",
      endpoint: "/admin/pages",
      columns: [
        { key: "id", label: "ID" },
        { key: "title", label: "Tiêu đề" },
        { key: "slug", label: "Slug" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiện" : "Ẩn") },
      ],
      fields: [
        { name: "title", label: "Tiêu đề trang", required: true },
        { name: "slug", label: "Slug" },
        { name: "content", label: "Nội dung HTML / Văn bản", type: "textarea", required: true, full: true },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
    },
    menus: {
      title: "Menu điều hướng",
      endpoint: "/admin/menus",
      columns: [
        { key: "name", label: "Tên menu" },
        { key: "link", label: "Đường dẫn" },
        { key: "position", label: "Vị trí" },
        { key: "sort_order", label: "Thứ tự" },
      ],
      fields: [
        { name: "name", label: "Tên mục menu", required: true },
        { name: "link", label: "Đường dẫn", required: true },
        { name: "position", label: "Vị trí", type: "select", required: true, default: "header", options: [{ value: "header", label: "Header" }, { value: "footer", label: "Footer" }] },
        { name: "sort_order", label: "Thứ tự", type: "number", default: 0 },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
    },
    banners: {
      title: "Banner trang chủ",
      endpoint: "/admin/banners",
      columns: [
        { key: "title", label: "Tiêu đề" },
        { key: "position", label: "Vị trí" },
        { key: "sort_order", label: "Thứ tự" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiện" : "Ẩn") },
      ],
      fields: [
        { name: "title", label: "Tiêu đề banner", required: true },
        { name: "subtitle", label: "Phụ đề" },
        { name: "image", label: "Đường dẫn ảnh", required: true, default: "/images/banners/banner-new.jpg" },
        { name: "link", label: "Liên kết khi bấm" },
        { name: "position", label: "Vị trí", default: "home_slider" },
        { name: "sort_order", label: "Thứ tự", type: "number", default: 0 },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
    },
  }), [lookups]);

  if (checkingAuth) {
    return <div className="container section">Đang kiểm tra phiên đăng nhập quản trị...</div>;
  }

  return (
    <div style={{ minHeight: "100vh", display: "flex", flexDirection: "column" }}>
      <header style={{ background: "#231c16", color: "#fff", padding: "12px 20px", display: "flex", justifyContent: "space-between", alignItems: "center", gap: 12, flexWrap: "wrap" }}>
        <div style={{ display: "flex", alignItems: "center", gap: 16 }}>
          <strong style={{ fontSize: 18 }}>Back-Office Nội Thất PhatKha</strong>
          <Link href="/" className="btn btn-outline btn-sm">Xem website bán hàng</Link>
        </div>
        <div style={{ display: "flex", alignItems: "center", gap: 12 }}>
          <span style={{ fontSize: 13 }}>{admin?.name} ({admin?.email})</span>
          <button type="button" className="btn btn-danger btn-sm" onClick={handleLogout}>Đăng xuất</button>
        </div>
      </header>

      <div style={{ display: "flex", flex: 1, flexWrap: "wrap" }}>
        <aside className="admin-sidebar">
          {NAV_ITEMS.map((item) => (
            <button
              key={item.key}
              type="button"
              className={`btn btn-sm ${activeTab === item.key ? "btn-primary" : "btn-outline"}`}
              style={{ justifyContent: "flex-start", border: activeTab === item.key ? undefined : "none" }}
              onClick={() => setActiveTab(item.key)}
            >
              {item.label}
            </button>
          ))}
        </aside>

        <section style={{ flex: 1, minWidth: 300, padding: 20 }}>
          {activeTab === "dashboard" && dashboard && (
            <div style={{ display: "flex", flexDirection: "column", gap: 18 }}>
              <h1 style={{ fontSize: 22, fontWeight: 800 }}>Tổng quan hệ thống</h1>
              <div className="grid-products">
                <div className="card" style={{ padding: 16 }}><div style={{ fontSize: 13, color: "var(--text-muted)" }}>Tổng sản phẩm</div><strong style={{ fontSize: 24 }}>{dashboard.total_products}</strong></div>
                <div className="card" style={{ padding: 16 }}><div style={{ fontSize: 13, color: "var(--text-muted)" }}>Đơn hàng chờ xác nhận</div><strong style={{ fontSize: 24 }}>{dashboard.pending_orders} / {dashboard.total_orders}</strong></div>
                <div className="card" style={{ padding: 16 }}><div style={{ fontSize: 13, color: "var(--text-muted)" }}>Doanh thu hoàn tất</div><strong style={{ fontSize: 22, color: "var(--primary)" }}>{formatCurrency(dashboard.completed_revenue)}</strong></div>
                <div className="card" style={{ padding: 16 }}><div style={{ fontSize: 13, color: "var(--text-muted)" }}>Thành viên / Liên hệ mới</div><strong style={{ fontSize: 24 }}>{dashboard.total_members} / {dashboard.new_contacts}</strong></div>
              </div>
              <div className="card table-wrap" style={{ padding: 16 }}>
                <h2 style={{ fontSize: 16, fontWeight: 700, marginBottom: 10 }}>Sản phẩm sắp hết / hết hàng (≤ 5)</h2>
                <table className="table">
                  <thead><tr><th>Sản phẩm</th><th>SKU</th><th>Tồn kho</th></tr></thead>
                  <tbody>
                    {(dashboard.low_stock_products || []).map((p) => (
                      <tr key={p.id}><td>{p.name}</td><td>{p.sku}</td><td><span className="badge badge-danger">{p.stock}</span></td></tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          )}

          {crudConfigs[activeTab] && (
            <AdminResourceCrud key={activeTab} {...crudConfigs[activeTab]} onNotify={showToast} />
          )}

          {activeTab === "orders" && <AdminOrdersPanel onNotify={showToast} />}
          {activeTab === "stocks" && <AdminStocksPanel onNotify={showToast} />}
          {activeTab === "members" && <AdminMembersPanel onNotify={showToast} />}
          {activeTab === "contacts" && <AdminContactsPanel onNotify={showToast} />}
          {activeTab === "settings" && <AdminSettingsPanel onNotify={showToast} />}
        </section>
      </div>
    </div>
  );
}
