"use client";

import Link from "next/link";
import { useState } from "react";
import { useStore } from "@/context/StoreContext";
import { createPlaceholderImage, formatCurrency } from "@/lib/api";

export default function CartPage() {
  const { cart, updateCartQty, removeCartItem, applyCoupon, showToast } = useStore();
  const [couponCode, setCouponCode] = useState(cart?.applied_coupon?.code || "");
  const [busyId, setBusyId] = useState(null);

  const items = cart?.items || [];

  const handleQtyChange = async (productId, nextQty) => {
    setBusyId(productId);
    try {
      await updateCartQty(productId, nextQty);
    } catch (err) {
      showToast(err.message, "error");
    } finally {
      setBusyId(null);
    }
  };

  const handleCoupon = async (e) => {
    e.preventDefault();
    if (!couponCode.trim()) return;
    try {
      await applyCoupon(couponCode.trim());
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  return (
    <div className="container section">
      <h1 className="section-title" style={{ marginBottom: 20 }}>Giỏ hàng của bạn</h1>

      {items.length === 0 ? (
        <div className="card" style={{ padding: 36, textAlign: "center" }}>
          <p style={{ color: "var(--text-muted)", marginBottom: 16 }}>Giỏ hàng hiện đang trống.</p>
          <Link href="/products" className="btn btn-primary">
            Tiếp tục mua sắm
          </Link>
        </div>
      ) : (
        <div className="cart-layout">
          <div className="card table-wrap" style={{ padding: 16 }}>
            <table className="table">
              <thead>
                <tr>
                  <th>Sản phẩm</th>
                  <th>Đơn giá</th>
                  <th>Số lượng</th>
                  <th>Thành tiền</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                {items.map((item) => (
                  <tr key={item.product_id}>
                    <td>
                      <div style={{ display: "flex", alignItems: "center", gap: 10 }}>
                        <img
                          src={createPlaceholderImage(item.product?.name || "SP")}
                          alt={item.product?.name || "Sản phẩm"}
                          style={{ width: 56, height: 44, objectFit: "cover", borderRadius: 6 }}
                        />
                        <div>
                          <Link href={`/products/${item.product?.slug || item.product_id}`} style={{ fontWeight: 600 }}>
                            {item.product?.name}
                          </Link>
                          <div style={{ fontSize: 12, color: "var(--text-muted)" }}>
                            Tồn kho: {item.product?.stock ?? 0}
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>{formatCurrency(item.unit_price)}</td>
                    <td>
                      <div style={{ display: "flex", alignItems: "center", gap: 6 }}>
                        <button
                          type="button"
                          className="btn btn-outline btn-sm"
                          disabled={busyId === item.product_id}
                          onClick={() => handleQtyChange(item.product_id, item.quantity - 1)}
                        >
                          -
                        </button>
                        <span style={{ minWidth: 24, textAlign: "center", fontWeight: 600 }}>{item.quantity}</span>
                        <button
                          type="button"
                          className="btn btn-outline btn-sm"
                          disabled={busyId === item.product_id}
                          onClick={() => handleQtyChange(item.product_id, item.quantity + 1)}
                        >
                          +
                        </button>
                      </div>
                    </td>
                    <td style={{ fontWeight: 700 }}>{formatCurrency(item.total_price)}</td>
                    <td>
                      <button
                        type="button"
                        className="btn btn-danger btn-sm"
                        onClick={() => removeCartItem(item.product_id)}
                      >
                        Xóa
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          <div className="card" style={{ padding: 20, display: "flex", flexDirection: "column", gap: 14 }}>
            <h2 style={{ fontSize: 18, fontWeight: 700 }}>Tổng kết đơn hàng</h2>

            <form onSubmit={handleCoupon} style={{ display: "flex", gap: 8 }}>
              <input
                className="input"
                placeholder="Nhập mã (VD: NOITHAT10)"
                value={couponCode}
                onChange={(e) => setCouponCode(e.target.value)}
              />
              <button type="submit" className="btn btn-outline btn-sm">
                Áp dụng
              </button>
            </form>

            {cart.applied_coupon && (
              <div className="badge badge-success">
                Đang áp dụng: {cart.applied_coupon.code}
              </div>
            )}

            <div style={{ display: "flex", justifyContent: "space-between", fontSize: 14 }}>
              <span>Tạm tính ({cart.total_quantity} sản phẩm)</span>
              <span>{formatCurrency(cart.subtotal)}</span>
            </div>

            <div style={{ display: "flex", justifyContent: "space-between", fontSize: 14, color: "var(--success)" }}>
              <span>Giảm giá</span>
              <span>-{formatCurrency(cart.discount_amount)}</span>
            </div>

            <div style={{ display: "flex", justifyContent: "space-between", fontSize: 18, fontWeight: 800, paddingTop: 10, borderTop: "1px solid var(--border)" }}>
              <span>Tổng thanh toán</span>
              <span style={{ color: "var(--primary)" }}>{formatCurrency(cart.total_amount)}</span>
            </div>

            <Link href="/checkout" className="btn btn-primary">
              Tiến hành đặt hàng
            </Link>
          </div>
        </div>
      )}
    </div>
  );
}
