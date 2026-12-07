"use client";

import { useCallback, useEffect, useState } from "react";
import { apiFetch, formatCurrency, formatDate } from "@/lib/api";

export function AdminMembersPanel({ onNotify }) {
  const [members, setMembers] = useState([]);
  const [keyword, setKeyword] = useState("");
  const [detail, setDetail] = useState(null);

  const buildQuery = useCallback(() => {
    const q = new URLSearchParams({ per_page: "15" });
    if (keyword.trim()) q.set("keyword", keyword.trim());
    return q.toString();
  }, [keyword]);

  const load = useCallback(async () => {
    try {
      const res = await apiFetch(`/admin/members?${buildQuery()}`, { useAdmin: true });
      setMembers(res.data || []);
    } catch (err) {
      onNotify(err.message, "error");
    }
  }, [buildQuery, onNotify]);

  useEffect(() => {
    let active = true;
    apiFetch(`/admin/members?${buildQuery()}`, { useAdmin: true })
      .then((res) => active && setMembers(res.data || []))
      .catch((err) => active && onNotify(err.message, "error"));
    return () => {
      active = false;
    };
  }, [buildQuery, onNotify]);

  const toggleStatus = async (m) => {
    try {
      await apiFetch(`/admin/members/${m.id}/status`, { method: "PATCH", body: { is_active: !m.is_active }, useAdmin: true });
      onNotify(m.is_active ? "Đã khóa tài khoản" : "Đã mở khóa tài khoản");
      await load();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  const remove = async (m) => {
    if (!window.confirm(`Xóa thành viên ${m.name}?`)) return;
    try {
      await apiFetch(`/admin/members/${m.id}`, { method: "DELETE", useAdmin: true });
      onNotify("Đã xóa thành viên");
      await load();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  const viewDetail = async (id) => {
    try {
      const res = await apiFetch(`/admin/members/${id}`, { useAdmin: true });
      setDetail(res.data);
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  return (
    <div style={{ display: "flex", flexDirection: "column", gap: 16 }}>
      <h2 style={{ fontSize: 20, fontWeight: 700 }}>Quản lý thành viên</h2>
      <div className="card" style={{ padding: 14 }}>
        <input className="input" style={{ maxWidth: 300 }} placeholder="Tìm tên, email, SĐT..." value={keyword} onChange={(e) => setKeyword(e.target.value)} />
      </div>
      <div className="card table-wrap" style={{ padding: 14 }}>
        <table className="table">
          <thead><tr><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Số đơn</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
          <tbody>
            {members.map((m) => (
              <tr key={m.id}>
                <td style={{ fontWeight: 600 }}>{m.name}</td>
                <td>{m.email}</td>
                <td>{m.phone || "-"}</td>
                <td>{m.orders_count}</td>
                <td><span className={`badge ${m.is_active ? "badge-success" : "badge-danger"}`}>{m.is_active ? "Hoạt động" : "Bị khóa"}</span></td>
                <td style={{ display: "flex", gap: 6, flexWrap: "wrap" }}>
                  <button type="button" className="btn btn-outline btn-sm" onClick={() => viewDetail(m.id)}>Chi tiết</button>
                  <button type="button" className="btn btn-outline btn-sm" onClick={() => toggleStatus(m)}>{m.is_active ? "Khóa" : "Mở khóa"}</button>
                  <button type="button" className="btn btn-danger btn-sm" onClick={() => remove(m)}>Xóa</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      {detail && (
        <div className="card" style={{ padding: 18 }}>
          <div style={{ display: "flex", justifyContent: "space-between" }}>
            <strong>Thành viên: {detail.name} ({detail.email})</strong>
            <button type="button" className="btn btn-outline btn-sm" onClick={() => setDetail(null)}>Đóng</button>
          </div>
          <p style={{ fontSize: 13, color: "var(--text-muted)", margin: "8px 0 12px" }}>
            SĐT: {detail.phone || "-"} · Địa chỉ: {detail.address || "-"}
          </p>
          {(detail.orders || []).map((o) => (
            <div key={o.id} style={{ fontSize: 13, padding: "6px 0", borderTop: "1px solid var(--border)" }}>
              {o.order_code} · {formatDate(o.created_at)} · {formatCurrency(o.total_amount)} · {o.status}
            </div>
          ))}
        </div>
      )}
    </div>
  );
}

export function AdminContactsPanel({ onNotify }) {
  const [contacts, setContacts] = useState([]);
  const [status, setStatus] = useState("");
  const [selected, setSelected] = useState(null);
  const [note, setNote] = useState("");
  const [nextStatus, setNextStatus] = useState("resolved");

  const buildContactQuery = useCallback(() => {
    const q = new URLSearchParams({ per_page: "15" });
    if (status) q.set("status", status);
    return q.toString();
  }, [status]);

  const load = useCallback(async () => {
    try {
      const res = await apiFetch(`/admin/contacts?${buildContactQuery()}`, { useAdmin: true });
      setContacts(res.data || []);
    } catch (err) {
      onNotify(err.message, "error");
    }
  }, [buildContactQuery, onNotify]);

  useEffect(() => {
    let active = true;
    apiFetch(`/admin/contacts?${buildContactQuery()}`, { useAdmin: true })
      .then((res) => active && setContacts(res.data || []))
      .catch((err) => active && onNotify(err.message, "error"));
    return () => {
      active = false;
    };
  }, [buildContactQuery, onNotify]);

  const handleSave = async (e) => {
    e.preventDefault();
    try {
      await apiFetch(`/admin/contacts/${selected.id}`, {
        method: "PUT",
        body: { status: nextStatus, admin_note: note },
        useAdmin: true,
      });
      onNotify("Đã cập nhật phản hồi liên hệ");
      setSelected(null);
      await load();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  const remove = async (id) => {
    if (!window.confirm("Xóa liên hệ này?")) return;
    try {
      await apiFetch(`/admin/contacts/${id}`, { method: "DELETE", useAdmin: true });
      onNotify("Đã xóa liên hệ");
      await load();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  return (
    <div style={{ display: "flex", flexDirection: "column", gap: 16 }}>
      <h2 style={{ fontSize: 20, fontWeight: 700 }}>Quản lý liên hệ</h2>
      <div className="card" style={{ padding: 14 }}>
        <select className="select" style={{ maxWidth: 220 }} value={status} onChange={(e) => setStatus(e.target.value)}>
          <option value="">Tất cả trạng thái</option>
          <option value="new">Mới</option>
          <option value="processing">Đang xử lý</option>
          <option value="resolved">Đã phản hồi</option>
        </select>
      </div>
      <div className="card table-wrap" style={{ padding: 14 }}>
        <table className="table">
          <thead><tr><th>Người gửi</th><th>Tiêu đề</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
          <tbody>
            {contacts.map((c) => (
              <tr key={c.id}>
                <td>{c.name}<div style={{ fontSize: 12, color: "var(--text-muted)" }}>{c.email}</div></td>
                <td>{c.subject}</td>
                <td><span className={`badge ${c.status === "resolved" ? "badge-success" : c.status === "processing" ? "badge-warning" : "badge-danger"}`}>{c.status}</span></td>
                <td style={{ display: "flex", gap: 6 }}>
                  <button
                    type="button"
                    className="btn btn-outline btn-sm"
                    onClick={() => {
                      setSelected(c);
                      setNote(c.admin_note || "");
                      setNextStatus(c.status);
                    }}
                  >
                    Xem & Phản hồi
                  </button>
                  <button type="button" className="btn btn-danger btn-sm" onClick={() => remove(c.id)}>Xóa</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      {selected && (
        <form onSubmit={handleSave} className="card" style={{ padding: 18, display: "flex", flexDirection: "column", gap: 10 }}>
          <strong>{selected.subject}</strong>
          <p style={{ fontSize: 14 }}>{selected.message}</p>
          <select className="select" style={{ maxWidth: 220 }} value={nextStatus} onChange={(e) => setNextStatus(e.target.value)}>
            <option value="new">Mới</option>
            <option value="processing">Đang xử lý</option>
            <option value="resolved">Đã phản hồi</option>
          </select>
          <textarea className="textarea" rows={3} placeholder="Ghi chú phản hồi của Admin..." value={note} onChange={(e) => setNote(e.target.value)} />
          <div style={{ display: "flex", gap: 8 }}>
            <button type="submit" className="btn btn-primary btn-sm">Lưu xử lý</button>
            <button type="button" className="btn btn-outline btn-sm" onClick={() => setSelected(null)}>Đóng</button>
          </div>
        </form>
      )}
    </div>
  );
}

export function AdminSettingsPanel({ onNotify }) {
  const [items, setItems] = useState([]);

  useEffect(() => {
    apiFetch("/admin/settings", { useAdmin: true })
      .then((res) => setItems(res.data?.items || []))
      .catch((err) => onNotify(err.message, "error"));
  }, [onNotify]);

  const handleSave = async (e) => {
    e.preventDefault();
    try {
      await apiFetch("/admin/settings", {
        method: "PUT",
        body: { settings: items.map(({ key, value, group }) => ({ key, value, group })) },
        useAdmin: true,
      });
      onNotify("Đã lưu cấu hình website");
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  return (
    <form onSubmit={handleSave} className="card" style={{ padding: 20, display: "flex", flexDirection: "column", gap: 12 }}>
      <h2 style={{ fontSize: 20, fontWeight: 700 }}>Cấu hình thông tin website</h2>
      <div className="grid-2">
        {items.map((item, idx) => (
          <div key={item.key}>
            <label style={{ display: "block", fontSize: 12, fontWeight: 600, marginBottom: 4 }}>{item.key}</label>
            <input
              className="input"
              value={item.value || ""}
              onChange={(e) => {
                const copy = [...items];
                copy[idx] = { ...copy[idx], value: e.target.value };
                setItems(copy);
              }}
            />
          </div>
        ))}
      </div>
      <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>
        Lưu cấu hình
      </button>
    </form>
  );
}
