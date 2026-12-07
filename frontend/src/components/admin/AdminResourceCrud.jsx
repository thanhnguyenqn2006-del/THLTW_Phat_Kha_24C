"use client";

import { useCallback, useEffect, useState } from "react";
import { apiFetch, formatCurrency } from "@/lib/api";

export default function AdminResourceCrud({ title, endpoint, columns, fields, extraFilter = null, onNotify }) {
  const [rows, setRows] = useState([]);
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 });
  const [keyword, setKeyword] = useState("");
  const [filterValue, setFilterValue] = useState("");
  const [page, setPage] = useState(1);
  const [loading, setLoading] = useState(true);
  const [editing, setEditing] = useState(null);
  const [form, setForm] = useState({});

  const initForm = useCallback((item = null) => {
    const next = {};
    fields.forEach((f) => {
      if (item) {
        if (f.type === "boolean") next[f.name] = Boolean(item[f.name]);
        else if (f.type === "date" && item[f.name]) next[f.name] = String(item[f.name]).slice(0, 10);
        else next[f.name] = item[f.name] ?? "";
      } else {
        next[f.name] = f.default ?? (f.type === "boolean" ? true : "");
      }
    });
    setForm(next);
  }, [fields]);

  const buildQuery = useCallback(() => {
    const q = new URLSearchParams({ page: String(page), per_page: "10" });
    if (keyword.trim()) q.set("keyword", keyword.trim());
    if (extraFilter && filterValue !== "") q.set(extraFilter.param, filterValue);
    return q.toString();
  }, [page, keyword, extraFilter, filterValue]);

  const loadRows = useCallback(async () => {
    setLoading(true);
    try {
      const res = await apiFetch(`${endpoint}?${buildQuery()}`, { useAdmin: true });
      setRows(res.data || []);
      setMeta(res.meta || { current_page: 1, last_page: 1, total: 0 });
    } catch (err) {
      onNotify(err.message, "error");
    } finally {
      setLoading(false);
    }
  }, [endpoint, buildQuery, onNotify]);

  useEffect(() => {
    let active = true;
    apiFetch(`${endpoint}?${buildQuery()}`, { useAdmin: true })
      .then((res) => {
        if (!active) return;
        setRows(res.data || []);
        setMeta(res.meta || { current_page: 1, last_page: 1, total: 0 });
        setLoading(false);
      })
      .catch((err) => {
        if (!active) return;
        onNotify(err.message, "error");
        setLoading(false);
      });
    return () => {
      active = false;
    };
  }, [endpoint, buildQuery, onNotify]);

  const handleSave = async (e) => {
    e.preventDefault();
    const payload = {};
    fields.forEach((f) => {
      const val = form[f.name];
      if (f.type === "number") payload[f.name] = val === "" ? null : Number(val);
      else if (f.type === "boolean") payload[f.name] = Boolean(val);
      else payload[f.name] = val === "" ? null : val;
    });

    try {
      if (editing === "new") {
        await apiFetch(endpoint, { method: "POST", body: payload, useAdmin: true });
        onNotify(`Thêm ${title.toLowerCase()} thành công`);
      } else {
        await apiFetch(`${endpoint}/${editing.id}`, { method: "PUT", body: payload, useAdmin: true });
        onNotify(`Cập nhật ${title.toLowerCase()} thành công`);
      }
      setEditing(null);
      await loadRows();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  const handleDelete = async (row) => {
    if (!window.confirm(`Xác nhận xóa bản ghi #${row.id} (${row.name || row.title || row.code})?`)) return;
    try {
      await apiFetch(`${endpoint}/${row.id}`, { method: "DELETE", useAdmin: true });
      onNotify("Xóa thành công");
      await loadRows();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  return (
    <div style={{ display: "flex", flexDirection: "column", gap: 16 }}>
      <div className="section-header" style={{ marginBottom: 4, flexWrap: "wrap" }}>
        <h2 style={{ fontSize: 20, fontWeight: 700 }}>{title} ({meta.total})</h2>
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
      </div>

      <div className="card" style={{ padding: 14, display: "flex", gap: 10, flexWrap: "wrap" }}>
        <input
          className="input"
          style={{ maxWidth: 280 }}
          placeholder="Tìm kiếm..."
          value={keyword}
          onChange={(e) => {
            setKeyword(e.target.value);
            setPage(1);
          }}
        />
        {extraFilter && (
          <select
            className="select"
            style={{ maxWidth: 200 }}
            value={filterValue}
            onChange={(e) => {
              setFilterValue(e.target.value);
              setPage(1);
            }}
          >
            <option value="">{extraFilter.placeholder}</option>
            {extraFilter.options.map((opt) => (
              <option key={opt.value} value={opt.value}>{opt.label}</option>
            ))}
          </select>
        )}
      </div>

      {editing !== null && (
        <form onSubmit={handleSave} className="card" style={{ padding: 18, display: "flex", flexDirection: "column", gap: 12 }}>
          <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center" }}>
            <strong>{editing === "new" ? `Thêm ${title}` : `Sửa #${editing.id}`}</strong>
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
                    <span style={{ fontSize: 14 }}>Kích hoạt / Hiển thị</span>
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
            <button type="submit" className="btn btn-primary btn-sm">Lưu thay đổi</button>
            <button type="button" className="btn btn-outline btn-sm" onClick={() => setEditing(null)}>Hủy</button>
          </div>
        </form>
      )}

      <div className="card table-wrap" style={{ padding: 14 }}>
        {loading ? (
          <p>Đang tải...</p>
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
                    return (
                      <td key={c.key}>
                        {c.currency ? formatCurrency(val) : val}
                      </td>
                    );
                  })}
                  <td style={{ display: "flex", gap: 6, flexWrap: "wrap" }}>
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
