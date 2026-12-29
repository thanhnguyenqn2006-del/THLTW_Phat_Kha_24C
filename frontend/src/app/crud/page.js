"use client";

import { useCallback, useEffect, useMemo, useRef, useState } from "react";
import Link from "next/link";
import { apiFetch, formatCurrency, formatDate, getAdminToken, setAdminToken } from "@/lib/api";

const TABS = [
  { key: "categories", label: "1. Danh mục (Categories)", endpoint: "/admin/categories" },
  { key: "brands", label: "2. Thương hiệu (Brands)", endpoint: "/admin/brands" },
  { key: "products", label: "3. Sản phẩm (Products)", endpoint: "/admin/products" },
];

export default function BasicCrudPage() {
  const [admin, setAdmin] = useState(null);
  const [checkingAuth, setCheckingAuth] = useState(true);
  const [loginForm, setLoginForm] = useState({ username: "", password: "" });
  const [loggingIn, setLoggingIn] = useState(false);

  const [activeTab, setActiveTab] = useState("categories");
  const [viewMode, setViewMode] = useState("active");
  const [rows, setRows] = useState([]);
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 });
  const [categoriesAll, setCategoriesAll] = useState([]);
  const [brandsAll, setBrandsAll] = useState([]);
  const [keyword, setKeyword] = useState("");
  const [page, setPage] = useState(1);
  const [loading, setLoading] = useState(true);
  const [editing, setEditing] = useState(null);
  const [form, setForm] = useState({});
  const [notice, setNotice] = useState(null);

  const noticeTimerRef = useRef(null);

  const currentTab = useMemo(
    () => TABS.find((t) => t.key === activeTab) || TABS[0],
    [activeTab]
  );

  const showNotice = useCallback((message, type = "success") => {
    if (noticeTimerRef.current) clearTimeout(noticeTimerRef.current);
    setNotice({ message, type });
    noticeTimerRef.current = setTimeout(() => setNotice(null), type === "error" ? 5000 : 3500);
  }, []);

  const loadLookups = useCallback(() => {
    if (!admin) return;
    apiFetch("/admin/categories/all?all_status=1", { useAdmin: true })
      .then((res) => setCategoriesAll(res.data || []))
      .catch(() => {});
    apiFetch("/admin/brands/all?all_status=1", { useAdmin: true })
      .then((res) => setBrandsAll(res.data || []))
      .catch(() => {});
  }, [admin]);

  useEffect(() => {
    let active = true;
    const token = getAdminToken();
    if (!token) {
      Promise.resolve().then(() => {
        if (active) setCheckingAuth(false);
      });
      return () => {
        active = false;
      };
    }

    apiFetch("/admin/me", { useAdmin: true })
      .then((res) => {
        if (!active) return;
        setAdmin(res.data || null);
      })
      .catch(() => {
        if (!active) return;
        setAdminToken(null);
        setAdmin(null);
      })
      .finally(() => {
        if (active) setCheckingAuth(false);
      });

    return () => {
      active = false;
    };
  }, []);

  useEffect(() => {
    if (!admin) return;
    let active = true;
    apiFetch("/admin/categories/all?all_status=1", { useAdmin: true })
      .then((res) => {
        if (active) setCategoriesAll(res.data || []);
      })
      .catch(() => {});
    apiFetch("/admin/brands/all?all_status=1", { useAdmin: true })
      .then((res) => {
        if (active) setBrandsAll(res.data || []);
      })
      .catch(() => {});
    return () => {
      active = false;
    };
  }, [admin]);

  const fieldsByTab = useMemo(
    () => ({
      categories: [
        { name: "name", label: "Tên danh mục", type: "text", required: true },
        { name: "slug", label: "Slug (bỏ trống tự tạo)", type: "text" },
        {
          name: "parent_id",
          label: "Danh mục cha",
          type: "select",
          options: [
            { value: "", label: "-- Không có (Danh mục gốc) --" },
            ...categoriesAll
              .filter((c) => editing === "new" || c.id !== editing?.id)
              .map((c) => ({ value: String(c.id), label: c.name })),
          ],
        },
        { name: "sort_order", label: "Thứ tự", type: "number", default: 0 },
        { name: "description", label: "Mô tả", type: "textarea", full: true },
        { name: "is_featured", label: "Nổi bật", type: "boolean", default: false },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
      brands: [
        { name: "name", label: "Tên thương hiệu", type: "text", required: true },
        { name: "slug", label: "Slug (bỏ trống tự tạo)", type: "text" },
        { name: "logo", label: "Đường dẫn logo", type: "text", full: true },
        { name: "description", label: "Mô tả", type: "textarea", full: true },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
      products: [
        { name: "name", label: "Tên sản phẩm", type: "text", required: true },
        { name: "sku", label: "Mã SKU", type: "text" },
        {
          name: "category_id",
          label: "Danh mục",
          type: "select",
          required: true,
          options: [
            { value: "", label: "-- Chọn danh mục --" },
            ...categoriesAll.map((c) => ({ value: String(c.id), label: c.name })),
          ],
        },
        {
          name: "brand_id",
          label: "Thương hiệu",
          type: "select",
          options: [
            { value: "", label: "-- Chọn thương hiệu --" },
            ...brandsAll.map((b) => ({ value: String(b.id), label: b.name })),
          ],
        },
        { name: "price", label: "Giá gốc (VNĐ)", type: "number", required: true },
        { name: "sale_price", label: "Giá khuyến mãi (VNĐ)", type: "number" },
        { name: "stock", label: "Tồn kho", type: "number", default: 10 },
        { name: "slug", label: "Slug (bỏ trống tự tạo)", type: "text" },
        { name: "short_description", label: "Mô tả ngắn", type: "textarea", full: true },
        { name: "is_featured", label: "Nổi bật", type: "boolean", default: false },
        { name: "is_active", label: "Hiển thị", type: "boolean", default: true },
      ],
    }),
    [categoriesAll, brandsAll, editing]
  );

  const columnsByTab = useMemo(
    () => ({
      categories: [
        { key: "id", label: "ID" },
        { key: "name", label: "Tên danh mục" },
        { key: "slug", label: "Slug" },
        { key: "parent", label: "Danh mục cha", render: (r) => r.parent?.name || "—" },
        { key: "products_count", label: "Số SP", render: (r) => r.products_count ?? 0 },
        { key: "sort_order", label: "Thứ tự" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiển thị" : "Ẩn") },
      ],
      brands: [
        { key: "id", label: "ID" },
        { key: "name", label: "Tên thương hiệu" },
        { key: "slug", label: "Slug" },
        { key: "products_count", label: "Số SP", render: (r) => r.products_count ?? 0 },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiển thị" : "Ẩn") },
      ],
      products: [
        { key: "id", label: "ID" },
        { key: "sku", label: "SKU", render: (r) => r.sku || "—" },
        { key: "name", label: "Tên sản phẩm" },
        { key: "category", label: "Danh mục", render: (r) => r.category?.name || "—" },
        { key: "brand", label: "Thương hiệu", render: (r) => r.brand?.name || "—" },
        { key: "price", label: "Giá gốc", currency: true },
        {
          key: "sale_price",
          label: "Giá KM",
          render: (r) => (r.sale_price !== null ? formatCurrency(r.sale_price) : "—"),
        },
        { key: "stock", label: "Kho" },
        { key: "is_active", label: "Trạng thái", render: (r) => (r.is_active ? "Hiển thị" : "Ẩn") },
      ],
    }),
    []
  );

  const buildQuery = useCallback(() => {
    const q = new URLSearchParams({
      page: String(page),
      per_page: "8",
    });
    if (viewMode === "active") q.set("all_status", "1");
    if (keyword.trim()) q.set("keyword", keyword.trim());
    return q.toString();
  }, [page, keyword, viewMode]);

  const listEndpoint = useMemo(
    () => (viewMode === "trash" ? `${currentTab.endpoint}/trash` : currentTab.endpoint),
    [currentTab.endpoint, viewMode]
  );

  const reloadRows = useCallback(async () => {
    if (!admin) return;
    setLoading(true);
    try {
      const res = await apiFetch(`${listEndpoint}?${buildQuery()}`, { useAdmin: true });
      const items = res.data || [];
      if (items.length === 0 && page > 1) {
        setPage((p) => Math.max(1, p - 1));
        return;
      }
      setRows(items);
      setMeta(res.meta || { current_page: 1, last_page: 1, total: 0 });
    } catch (err) {
      if (err.status === 401) {
        setAdminToken(null);
        setAdmin(null);
      }
      showNotice(err.message, "error");
    } finally {
      setLoading(false);
    }
  }, [admin, listEndpoint, buildQuery, page, showNotice]);

  useEffect(() => {
    if (!admin) return;
    let active = true;
    apiFetch(`${listEndpoint}?${buildQuery()}`, { useAdmin: true })
      .then((res) => {
        if (!active) return;
        setRows(res.data || []);
        setMeta(res.meta || { current_page: 1, last_page: 1, total: 0 });
        setLoading(false);
      })
      .catch((err) => {
        if (!active) return;
        if (err.status === 401) {
          setAdminToken(null);
          setAdmin(null);
        }
        showNotice(err.message, "error");
        setLoading(false);
      });
    return () => {
      active = false;
    };
  }, [admin, listEndpoint, buildQuery, showNotice]);

  const handleLogin = async (e) => {
    e.preventDefault();
    setLoggingIn(true);
    try {
      const res = await apiFetch("/admin/login", {
        method: "POST",
        body: loginForm,
      });
      setAdminToken(res.token);
      setAdmin(res.admin);
      setLoginForm({ username: "", password: "" });
      showNotice(res.message || "Đăng nhập quản trị thành công.");
    } catch (err) {
      showNotice(err.message, "error");
    } finally {
      setLoggingIn(false);
    }
  };

  const handleLogout = async () => {
    try {
      await apiFetch("/admin/logout", { method: "POST", useAdmin: true });
    } catch {
      // ignore
    }
    setAdminToken(null);
    setAdmin(null);
    setRows([]);
    setEditing(null);
    showNotice("Đã đăng xuất tài khoản quản trị.");
  };

  const initForm = (item = null) => {
    const fields = fieldsByTab[activeTab];
    const next = {};
    fields.forEach((f) => {
      if (item) {
        if (f.type === "boolean") next[f.name] = Boolean(item[f.name]);
        else next[f.name] = item[f.name] ?? "";
      } else {
        next[f.name] = f.default ?? (f.type === "boolean" ? true : "");
      }
    });
    setForm(next);
  };

  const handleSave = async (e) => {
    e.preventDefault();
    const fields = fieldsByTab[activeTab];
    const payload = {};
    fields.forEach((f) => {
      const val = form[f.name];
      if (f.name === "sort_order" || f.name === "stock") {
        payload[f.name] = val === "" || val === null ? 0 : Number(val);
      } else if (f.type === "number" || f.name === "parent_id" || f.name === "category_id" || f.name === "brand_id") {
        payload[f.name] = val === "" || val === null ? null : Number(val);
      } else if (f.type === "boolean") {
        payload[f.name] = Boolean(val);
      } else {
        payload[f.name] = val === "" ? null : val;
      }
    });

    try {
      if (editing === "new") {
        await apiFetch(currentTab.endpoint, { method: "POST", body: payload, useAdmin: true });
        showNotice(`Đã thêm mới vào ${currentTab.label}`);
      } else {
        await apiFetch(`${currentTab.endpoint}/${editing.id}`, { method: "PUT", body: payload, useAdmin: true });
        showNotice(`Đã cập nhật bản ghi #${editing.id}`);
      }
      setEditing(null);
      loadLookups();
      await reloadRows();
    } catch (err) {
      showNotice(err.message, "error");
    }
  };

  const handleDelete = async (row) => {
    if (!window.confirm(`Chuyển #${row.id} (${row.name}) vào thùng rác (xóa mềm)?`)) return;
    try {
      const res = await apiFetch(`${currentTab.endpoint}/${row.id}`, { method: "DELETE", useAdmin: true });
      showNotice(res.message || `Đã xóa mềm #${row.id}`);
      loadLookups();
      await reloadRows();
    } catch (err) {
      showNotice(err.message, "error");
    }
  };

  const handleRestore = async (row) => {
    try {
      const res = await apiFetch(`${currentTab.endpoint}/${row.id}/restore`, { method: "PATCH", useAdmin: true });
      showNotice(res.message || `Đã khôi phục #${row.id}`);
      loadLookups();
      await reloadRows();
    } catch (err) {
      showNotice(err.message, "error");
    }
  };

  const handleForceDelete = async (row) => {
    if (!window.confirm(`XÓA VĨNH VIỄN #${row.id} (${row.name}) khỏi cơ sở dữ liệu? Không thể hoàn tác!`)) return;
    try {
      const res = await apiFetch(`${currentTab.endpoint}/${row.id}/force`, { method: "DELETE", useAdmin: true });
      showNotice(res.message || `Đã xóa vĩnh viễn #${row.id}`);
      loadLookups();
      await reloadRows();
    } catch (err) {
      showNotice(err.message, "error");
    }
  };

  const fields = fieldsByTab[activeTab];
  const columns = viewMode === "trash"
    ? [...columnsByTab[activeTab], { key: "deleted_at", label: "Ngày xóa", render: (r) => formatDate(r.deleted_at) }]
    : columnsByTab[activeTab];

  if (checkingAuth) {
    return (
      <div className="container section">
        <p>Đang kiểm tra phiên đăng nhập quản trị...</p>
      </div>
    );
  }

  if (!admin) {
    return (
      <div className="container section" style={{ maxWidth: 460 }}>
        {notice && (
          <div
            className="card"
            style={{
              padding: "12px 16px",
              marginBottom: 14,
              borderColor: notice.type === "error" ? "#dc2626" : "#16a34a",
              background: notice.type === "error" ? "#fef2f2" : "#f0fdf4",
              color: notice.type === "error" ? "#991b1b" : "#166534",
              fontWeight: 600,
            }}
          >
            {notice.message}
          </div>
        )}
        <form onSubmit={handleLogin} className="card" style={{ padding: 24, display: "flex", flexDirection: "column", gap: 14 }}>
          <h1 style={{ fontSize: 22, fontWeight: 700 }}>Đăng nhập Quản trị (Sanctum Token)</h1>
          <p style={{ fontSize: 13, color: "var(--muted)" }}>
            Các API quản trị <code>/api/admin/*</code> yêu cầu Bearer Token của tài khoản Admin.
          </p>
          <input
            className="input"
            required
            placeholder="Tên đăng nhập (vd: admin)"
            value={loginForm.username}
            onChange={(e) => setLoginForm((p) => ({ ...p, username: e.target.value }))}
          />
          <input
            className="input"
            type="password"
            required
            placeholder="Mật khẩu"
            value={loginForm.password}
            onChange={(e) => setLoginForm((p) => ({ ...p, password: e.target.value }))}
          />
          <button type="submit" className="btn btn-primary" disabled={loggingIn}>
            {loggingIn ? "Đang đăng nhập..." : "Đăng nhập quản trị"}
          </button>
          <p style={{ fontSize: 12, color: "var(--muted)" }}>
            Tài khoản mẫu: <code>admin</code> / <code>123456</code>
          </p>
        </form>
      </div>
    );
  }

  return (
    <div className="container section" style={{ display: "flex", flexDirection: "column", gap: 18 }}>
      <div className="section-header" style={{ flexWrap: "wrap", gap: 12 }}>
        <div>
          <h1 style={{ fontSize: 26, fontWeight: 700 }}>Quản lý CRUD 3 bảng cơ bản</h1>
          <p style={{ color: "var(--muted)", fontSize: 14 }}>
            Xin chào <strong>{admin.full_name}</strong> ({admin.role}) · Categories · Brands · Products
          </p>
        </div>
        <div style={{ display: "flex", gap: 8, flexWrap: "wrap" }}>
          <Link href="/products" className="btn btn-outline btn-sm">Xem danh sách SP</Link>
          <button type="button" className="btn btn-outline btn-sm" onClick={handleLogout}>
            Đăng xuất
          </button>
          <button
            type="button"
            className={`btn btn-sm ${viewMode === "trash" ? "btn-primary" : "btn-outline"}`}
            onClick={() => {
              setViewMode((m) => (m === "active" ? "trash" : "active"));
              setEditing(null);
              setPage(1);
              setLoading(true);
            }}
          >
            {viewMode === "trash" ? "← Danh sách chính" : "Thùng rác (đã xóa)"}
          </button>
          {viewMode === "active" && (
            <button
              type="button"
              className="btn btn-primary btn-sm"
              onClick={() => {
                setEditing("new");
                initForm(null);
              }}
            >
              + Thêm mới
            </button>
          )}
        </div>
      </div>

      {notice && (
        <div
          className="card"
          style={{
            padding: "12px 16px",
            borderColor: notice.type === "error" ? "#dc2626" : "#16a34a",
            background: notice.type === "error" ? "#fef2f2" : "#f0fdf4",
            color: notice.type === "error" ? "#991b1b" : "#166534",
            fontWeight: 600,
          }}
        >
          {notice.message}
        </div>
      )}

      <div style={{ display: "flex", gap: 8, flexWrap: "wrap" }}>
        {TABS.map((tab) => (
          <button
            key={tab.key}
            type="button"
            className={`btn btn-sm ${activeTab === tab.key ? "btn-primary" : "btn-outline"}`}
            onClick={() => {
              setActiveTab(tab.key);
              setEditing(null);
              setKeyword("");
              setPage(1);
              setLoading(true);
            }}
          >
            {tab.label}
          </button>
        ))}
      </div>

      <div className="card" style={{ padding: 14, display: "flex", gap: 10, alignItems: "center", flexWrap: "wrap" }}>
        <input
          className="input"
          style={{ maxWidth: 320 }}
          placeholder={`Tìm kiếm trong ${currentTab.label}...`}
          value={keyword}
          onChange={(e) => {
            setKeyword(e.target.value);
            setPage(1);
          }}
        />
        <span style={{ fontSize: 13, color: "var(--muted)" }}>Tổng cộng: {meta.total} bản ghi</span>
      </div>

      {editing !== null && (
        <form onSubmit={handleSave} className="card" style={{ padding: 18, display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center" }}>
            <strong>{editing === "new" ? `Thêm mới (${currentTab.label})` : `Cập nhật #${editing.id}`}</strong>
            <button type="button" className="btn btn-outline btn-sm" onClick={() => setEditing(null)}>Đóng</button>
          </div>
          <div className="grid-2" style={{ gap: 12 }}>
            {fields.map((f) => (
              <div key={f.name} style={{ gridColumn: f.full ? "1 / -1" : undefined }}>
                <label style={{ display: "block", fontSize: 12, fontWeight: 600, marginBottom: 4 }}>
                  {f.label}{f.required ? " *" : ""}
                </label>
                {f.type === "textarea" ? (
                  <textarea
                    className="textarea"
                    rows={3}
                    required={f.required}
                    value={form[f.name] ?? ""}
                    onChange={(e) => setForm((p) => ({ ...p, [f.name]: e.target.value }))}
                  />
                ) : f.type === "select" ? (
                  <select
                    className="select"
                    required={f.required}
                    value={form[f.name] ?? ""}
                    onChange={(e) => setForm((p) => ({ ...p, [f.name]: e.target.value }))}
                  >
                    {(f.options || []).map((opt) => (
                      <option key={opt.value} value={opt.value}>{opt.label}</option>
                    ))}
                  </select>
                ) : f.type === "boolean" ? (
                  <label style={{ display: "inline-flex", alignItems: "center", gap: 8, paddingTop: 6 }}>
                    <input
                      type="checkbox"
                      checked={Boolean(form[f.name])}
                      onChange={(e) => setForm((p) => ({ ...p, [f.name]: e.target.checked }))}
                    />
                    <span style={{ fontSize: 14 }}>{f.label}</span>
                  </label>
                ) : (
                  <input
                    className="input"
                    type={f.type || "text"}
                    required={f.required}
                    value={form[f.name] ?? ""}
                    onChange={(e) => setForm((p) => ({ ...p, [f.name]: e.target.value }))}
                  />
                )}
              </div>
            ))}
          </div>
          <div style={{ display: "flex", gap: 10 }}>
            <button type="submit" className="btn btn-primary btn-sm">Lưu</button>
            <button type="button" className="btn btn-outline btn-sm" onClick={() => setEditing(null)}>Hủy</button>
          </div>
        </form>
      )}

      <div className="card table-wrap" style={{ padding: 14 }}>
        {loading ? (
          <p>Đang tải dữ liệu...</p>
        ) : (
          <table className="table">
            <thead>
              <tr>
                {columns.map((c) => <th key={c.key}>{c.label}</th>)}
                <th>Thao tác</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 ? (
                <tr><td colSpan={columns.length + 1}>Không có dữ liệu.</td></tr>
              ) : rows.map((row) => (
                <tr key={row.id}>
                  {columns.map((c) => {
                    const val = c.render ? c.render(row) : row[c.key];
                    return <td key={c.key}>{c.currency ? formatCurrency(val) : val}</td>;
                  })}
                  <td style={{ display: "flex", gap: 6, flexWrap: "wrap" }}>
                    {viewMode === "trash" ? (
                      <>
                        <button type="button" className="btn btn-primary btn-sm" onClick={() => handleRestore(row)}>
                          Khôi phục
                        </button>
                        <button type="button" className="btn btn-danger btn-sm" onClick={() => handleForceDelete(row)}>
                          Xóa vĩnh viễn
                        </button>
                      </>
                    ) : (
                      <>
                        <button
                          type="button"
                          className="btn btn-outline btn-sm"
                          onClick={() => {
                            setEditing(row);
                            initForm(row);
                          }}
                        >
                          Sửa
                        </button>
                        <button type="button" className="btn btn-danger btn-sm" onClick={() => handleDelete(row)}>
                          Xóa
                        </button>
                      </>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}

        {meta.last_page > 1 && (
          <div style={{ display: "flex", gap: 6, marginTop: 14 }}>
            {Array.from({ length: meta.last_page }, (_, i) => i + 1).map((p) => (
              <button
                key={p}
                type="button"
                className={`btn btn-sm ${p === meta.current_page ? "btn-primary" : "btn-outline"}`}
                onClick={() => setPage(p)}
              >
                {p}
              </button>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
