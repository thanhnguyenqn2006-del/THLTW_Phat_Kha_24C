"use client";

import { useCallback, useEffect, useState } from "react";
import { apiFetch, formatCurrency, formatDate, ORDER_STATUS_META } from "@/lib/api";

export default function AdminOrdersPanel({ onNotify }) {
  const [orders, setOrders] = useState([]);
  const [status, setStatus] = useState("");
  const [keyword, setKeyword] = useState("");
  const [detail, setDetail] = useState(null);
  const [nextStatus, setNextStatus] = useState("");
  const [note, setNote] = useState("");

  const buildQuery = useCallback(() => {
    const q = new URLSearchParams({ per_page: "15" });
    if (status) q.set("status", status);
    if (keyword.trim()) q.set("keyword", keyword.trim());
    return q.toString();
  }, [status, keyword]);

  const loadOrders = useCallback(async () => {
    try {
      const res = await apiFetch(`/admin/orders?${buildQuery()}`, { useAdmin: true });
      setOrders(res.data || []);
    } catch (err) {
      onNotify(err.message, "error");
    }
  }, [buildQuery, onNotify]);

  useEffect(() => {
    let active = true;
    apiFetch(`/admin/orders?${buildQuery()}`, { useAdmin: true })
      .then((res) => active && setOrders(res.data || []))
      .catch((err) => active && onNotify(err.message, "error"));
    return () => {
      active = false;
    };
  }, [buildQuery, onNotify]);

  const openDetail = async (id) => {
    try {
      const res = await apiFetch(`/admin/orders/${id}`, { useAdmin: true });
      setDetail(res.data);
      setNextStatus("");
      setNote("");
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  const handleUpdateStatus = async (e) => {
    e.preventDefault();
    if (!detail || !nextStatus) return;
    try {
      const res = await apiFetch(`/admin/orders/${detail.id}/status`, {
        method: "PUT",
        body: { status: nextStatus, note },
        useAdmin: true,
      });
      setDetail(res.data);
      setNextStatus("");
      setNote("");
      onNotify("Cập nhật trạng thái đơn hàng thành công");
      await loadOrders();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  return (
    <div style={{ display: "flex", flexDirection: "column", gap: 16 }}>
      <h2 style={{ fontSize: 20, fontWeight: 700 }}>Quản lý đơn hàng</h2>

      <div className="card" style={{ padding: 14, display: "flex", gap: 10, flexWrap: "wrap" }}>
        <input className="input" style={{ maxWidth: 280 }} placeholder="Mã đơn, tên, SĐT khách..." value={keyword} onChange={(e) => setKeyword(e.target.value)} />
        <select className="select" style={{ maxWidth: 200 }} value={status} onChange={(e) => setStatus(e.target.value)}>
          <option value="">Tất cả trạng thái</option>
          {Object.entries(ORDER_STATUS_META).map(([k, v]) => (
            <option key={k} value={k}>{v.label}</option>
          ))}
        </select>
      </div>

      <div className="card table-wrap" style={{ padding: 14 }}>
        <table className="table">
          <thead>
            <tr>
              <th>Mã đơn</th>
              <th>Khách hàng</th>
              <th>Tổng tiền</th>
              <th>Trạng thái</th>
              <th>Ngày đặt</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            {orders.map((order) => {
              const meta = ORDER_STATUS_META[order.status] || { label: order.status, badge: "badge-neutral" };
              return (
                <tr key={order.id}>
                  <td style={{ fontWeight: 700 }}>{order.order_code}</td>
                  <td>{order.customer_name} ({order.customer_phone})</td>
                  <td style={{ fontWeight: 700 }}>{formatCurrency(order.total_amount)}</td>
                  <td><span className={`badge ${meta.badge}`}>{meta.label}</span></td>
                  <td>{formatDate(order.created_at)}</td>
                  <td>
                    <button type="button" className="btn btn-outline btn-sm" onClick={() => openDetail(order.id)}>
                      Chi tiết & Xử lý
                    </button>
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>

      {detail && (
        <div className="card" style={{ padding: 18, display: "flex", flexDirection: "column", gap: 14 }}>
          <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center" }}>
            <h3 style={{ fontSize: 18, fontWeight: 700 }}>Đơn {detail.order_code}</h3>
            <button type="button" className="btn btn-outline btn-sm" onClick={() => setDetail(null)}>Đóng</button>
          </div>
          <p style={{ fontSize: 14, color: "var(--text-muted)" }}>
            Khách: {detail.customer_name} · {detail.customer_phone} · Địa chỉ: {detail.shipping_address}
          </p>

          <div className="table-wrap">
            <table className="table">
              <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>SL</th><th>Thành tiền</th></tr></thead>
              <tbody>
                {(detail.items || []).map((i) => (
                  <tr key={i.id}>
                    <td>{i.product_name}</td>
                    <td>{formatCurrency(i.unit_price)}</td>
                    <td>{i.quantity}</td>
                    <td>{formatCurrency(i.total_price)}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          <div>
            <strong style={{ fontSize: 14 }}>Lịch sử trạng thái:</strong>
            <ul style={{ marginTop: 6, paddingLeft: 18, fontSize: 13, color: "var(--text-muted)" }}>
              {(detail.status_histories || []).map((h) => (
                <li key={h.id}>
                  {formatDate(h.created_at)}: {ORDER_STATUS_META[h.to_status]?.label || h.to_status} — {h.note}
                </li>
              ))}
            </ul>
          </div>

          {detail.status !== "completed" && detail.status !== "cancelled" && (
            <form onSubmit={handleUpdateStatus} style={{ display: "flex", gap: 10, flexWrap: "wrap", alignItems: "center" }}>
              <select className="select" style={{ maxWidth: 200 }} required value={nextStatus} onChange={(e) => setNextStatus(e.target.value)}>
                <option value="">Chọn trạng thái mới</option>
                {detail.status === "pending" && <option value="confirmed">Đã xác nhận</option>}
                {detail.status === "confirmed" && <option value="shipping">Đang giao</option>}
                {detail.status === "shipping" && <option value="completed">Hoàn tất</option>}
                <option value="cancelled">Hủy đơn (hoàn kho)</option>
              </select>
              <input className="input" style={{ flex: 1, minWidth: 200 }} placeholder="Ghi chú / Lý do..." value={note} onChange={(e) => setNote(e.target.value)} />
              <button type="submit" className="btn btn-primary btn-sm">Cập nhật</button>
            </form>
          )}
        </div>
      )}
    </div>
  );
}
