"use client";

import Link from "next/link";
import { useState } from "react";
import { useStore } from "@/context/StoreContext";
import { apiFetch, formatCurrency } from "@/lib/api";

export default function CheckoutPage() {
  const { member, cart, refreshCart, showToast } = useStore();
  const [edits, setEdits] = useState({});
  const [submitting, setSubmitting] = useState(false);
  const [createdOrder, setCreatedOrder] = useState(null);

  const form = {
    customer_name: edits.customer_name ?? member?.name ?? "",
    customer_email: edits.customer_email ?? member?.email ?? "",
    customer_phone: edits.customer_phone ?? member?.phone ?? "",
    shipping_address: edits.shipping_address ?? member?.address ?? "",
    payment_method: edits.payment_method ?? "cod",
    coupon_code: edits.coupon_code ?? cart?.applied_coupon?.code ?? "",
    note: edits.note ?? "",
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setSubmitting(true);
    try {
      const payload = { ...form };
      if (!payload.coupon_code.trim()) delete payload.coupon_code;
      const res = await apiFetch("/orders", { method: "POST", body: payload });
      setCreatedOrder(res.data);
      await refreshCart();
      showToast("Đặt hàng thành công!");
    } catch (err) {
      showToast(err.message, "error");
    } finally {
      setSubmitting(false);
    }
  };

  if (createdOrder) {
    return (
      <div className="container section">
        <div className="card" style={{ maxWidth: 560, margin: "0 auto", padding: 32, textAlign: "center" }}>
          <span className="badge badge-success" style={{ marginBottom: 12 }}>Đặt hàng thành công</span>
          <h1 style={{ fontSize: 24, fontWeight: 800, marginBottom: 8 }}>Mã đơn: {createdOrder.order_code}</h1>
          <p style={{ color: "var(--text-muted)", marginBottom: 18 }}>
            Tổng thanh toán: <strong>{formatCurrency(createdOrder.total_amount)}</strong> · Trạng thái: Chờ xác nhận
          </p>
          <div style={{ display: "flex", gap: 10, justifyContent: "center", flexWrap: "wrap" }}>
            {member && (
              <Link href="/account" className="btn btn-primary">
                Xem lịch sử đơn hàng
              </Link>
            )}
            <Link href="/products" className="btn btn-outline">
              Tiếp tục mua sắm
            </Link>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="container section">
      <h1 className="section-title" style={{ marginBottom: 20 }}>Đặt hàng & Thanh toán</h1>

      <div className="grid-2" style={{ alignItems: "start" }}>
        <form onSubmit={handleSubmit} className="card" style={{ padding: 20, display: "flex", flexDirection: "column", gap: 12 }}>
          <h2 style={{ fontSize: 18, fontWeight: 700 }}>Thông tin giao hàng</h2>
          <input className="input" required placeholder="Họ và tên người nhận *" value={form.customer_name} onChange={(e) => setEdits({ ...edits, customer_name: e.target.value })} />
          <input className="input" type="email" placeholder="Email nhận thông báo" value={form.customer_email} onChange={(e) => setEdits({ ...edits, customer_email: e.target.value })} />
          <input className="input" required placeholder="Số điện thoại *" value={form.customer_phone} onChange={(e) => setEdits({ ...edits, customer_phone: e.target.value })} />
          <input className="input" required placeholder="Địa chỉ giao hàng chi tiết *" value={form.shipping_address} onChange={(e) => setEdits({ ...edits, shipping_address: e.target.value })} />

          <label style={{ fontSize: 13, fontWeight: 600 }}>Phương thức thanh toán</label>
          <select className="select" value={form.payment_method} onChange={(e) => setEdits({ ...edits, payment_method: e.target.value })}>
            <option value="cod">Thanh toán khi nhận hàng (COD)</option>
            <option value="bank_transfer">Chuyển khoản ngân hàng</option>
            <option value="vnpay">Ví / Cổng VNPay</option>
            <option value="momo">Ví MoMo</option>
          </select>

          <input className="input" placeholder="Mã khuyến mãi (nếu có)" value={form.coupon_code} onChange={(e) => setEdits({ ...edits, coupon_code: e.target.value })} />
          <textarea className="textarea" rows={3} placeholder="Ghi chú đơn hàng..." value={form.note} onChange={(e) => setEdits({ ...edits, note: e.target.value })} />

          <button type="submit" className="btn btn-primary" disabled={submitting || !cart?.items?.length}>
            {submitting ? "Đang xử lý đơn hàng..." : "Xác nhận đặt hàng"}
          </button>
        </form>

        <div className="card" style={{ padding: 20, display: "flex", flexDirection: "column", gap: 12 }}>
          <h2 style={{ fontSize: 18, fontWeight: 700 }}>Sản phẩm trong đơn ({cart?.total_quantity || 0})</h2>
          {(cart?.items || []).map((item) => (
            <div key={item.product_id} style={{ display: "flex", justifyContent: "space-between", fontSize: 14, paddingBottom: 8, borderBottom: "1px solid var(--border)" }}>
              <span>{item.product?.name} × {item.quantity}</span>
              <strong>{formatCurrency(item.total_price)}</strong>
            </div>
          ))}
          <div style={{ display: "flex", justifyContent: "space-between", fontSize: 14 }}>
            <span>Tạm tính</span>
            <span>{formatCurrency(cart?.subtotal)}</span>
          </div>
          <div style={{ display: "flex", justifyContent: "space-between", fontSize: 14, color: "var(--success)" }}>
            <span>Giảm giá</span>
            <span>-{formatCurrency(cart?.discount_amount)}</span>
          </div>
          <div style={{ display: "flex", justifyContent: "space-between", fontSize: 18, fontWeight: 800 }}>
            <span>Tổng cộng</span>
            <span style={{ color: "var(--primary)" }}>{formatCurrency(cart?.total_amount)}</span>
          </div>
        </div>
      </div>
    </div>
  );
}
