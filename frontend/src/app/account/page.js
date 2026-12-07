"use client";

import Link from "next/link";
import { useEffect, useState } from "react";
import { useStore } from "@/context/StoreContext";
import { apiFetch, formatCurrency, formatDate, ORDER_STATUS_META } from "@/lib/api";

function AccountInner({ member, setMember, showToast }) {
  const [profileForm, setProfileForm] = useState({
    name: member.name || "",
    phone: member.phone || "",
    address: member.address || "",
  });
  const [pwForm, setPwForm] = useState({ current_password: "", password: "", password_confirmation: "" });
  const [orders, setOrders] = useState([]);
  const [selectedOrder, setSelectedOrder] = useState(null);

  const loadOrders = async () => {
    try {
      const res = await apiFetch("/orders");
      setOrders(res.data || []);
    } catch {
      // ignore
    }
  };

  useEffect(() => {
    let active = true;
    apiFetch("/orders")
      .then((res) => active && setOrders(res.data || []))
      .catch(() => {});
    return () => {
      active = false;
    };
  }, []);

  const handleUpdateProfile = async (e) => {
    e.preventDefault();
    try {
      const res = await apiFetch("/profile", { method: "PUT", body: profileForm });
      setMember(res.data);
      showToast("Cập nhật thông tin cá nhân thành công");
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  const handleChangePassword = async (e) => {
    e.preventDefault();
    try {
      await apiFetch("/profile/password", { method: "PUT", body: pwForm });
      setPwForm({ current_password: "", password: "", password_confirmation: "" });
      showToast("Đổi mật khẩu thành công");
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  const handleViewOrder = async (orderCode) => {
    try {
      const res = await apiFetch(`/orders/${orderCode}`);
      setSelectedOrder(res.data);
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  const handleCancelOrder = async (orderCode) => {
    if (!window.confirm(`Bạn chắc chắn muốn hủy đơn hàng ${orderCode}?`)) return;
    try {
      await apiFetch(`/orders/${orderCode}/cancel`, { method: "POST", body: { cancel_reason: "Thành viên tự hủy đơn" } });
      showToast("Đã hủy đơn hàng thành công");
      await loadOrders();
      if (selectedOrder?.order_code === orderCode) {
        await handleViewOrder(orderCode);
      }
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  return (
    <div className="container section" style={{ display: "flex", flexDirection: "column", gap: 24 }}>
      <h1 className="section-title">Tài khoản: {member.name}</h1>

      <div className="grid-2" style={{ alignItems: "start" }}>
        <form onSubmit={handleUpdateProfile} className="card" style={{ padding: 20, display: "flex", flexDirection: "column", gap: 12 }}>
          <h2 style={{ fontSize: 18, fontWeight: 700 }}>Cập nhật thông tin cá nhân</h2>
          <input className="input" disabled value={member.email} />
          <input className="input" required placeholder="Họ tên" value={profileForm.name} onChange={(e) => setProfileForm({ ...profileForm, name: e.target.value })} />
          <input className="input" placeholder="Số điện thoại" value={profileForm.phone} onChange={(e) => setProfileForm({ ...profileForm, phone: e.target.value })} />
          <input className="input" placeholder="Địa chỉ giao hàng" value={profileForm.address} onChange={(e) => setProfileForm({ ...profileForm, address: e.target.value })} />
          <button type="submit" className="btn btn-primary btn-sm">Lưu thông tin</button>
        </form>

        <form onSubmit={handleChangePassword} className="card" style={{ padding: 20, display: "flex", flexDirection: "column", gap: 12 }}>
          <h2 style={{ fontSize: 18, fontWeight: 700 }}>Đổi mật khẩu</h2>
          <input className="input" type="password" required placeholder="Mật khẩu hiện tại" value={pwForm.current_password} onChange={(e) => setPwForm({ ...pwForm, current_password: e.target.value })} />
          <input className="input" type="password" required placeholder="Mật khẩu mới" value={pwForm.password} onChange={(e) => setPwForm({ ...pwForm, password: e.target.value })} />
          <input className="input" type="password" required placeholder="Xác nhận mật khẩu mới" value={pwForm.password_confirmation} onChange={(e) => setPwForm({ ...pwForm, password_confirmation: e.target.value })} />
          <button type="submit" className="btn btn-outline btn-sm">Cập nhật mật khẩu</button>
        </form>
      </div>

      <div className="card table-wrap" style={{ padding: 20 }}>
        <h2 style={{ fontSize: 18, fontWeight: 700, marginBottom: 14 }}>Lịch sử đơn hàng</h2>
        <table className="table">
          <thead>
            <tr>
              <th>Mã đơn</th>
              <th>Ngày đặt</th>
              <th>Tổng tiền</th>
              <th>Trạng thái</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            {orders.length === 0 ? (
              <tr><td colSpan={5}>Bạn chưa có đơn hàng nào.</td></tr>
            ) : orders.map((order) => {
              const meta = ORDER_STATUS_META[order.status] || { label: order.status, badge: "badge-neutral" };
              return (
                <tr key={order.id}>
                  <td style={{ fontWeight: 700 }}>{order.order_code}</td>
                  <td>{formatDate(order.created_at)}</td>
                  <td style={{ fontWeight: 700, color: "var(--primary)" }}>{formatCurrency(order.total_amount)}</td>
                  <td><span className={`badge ${meta.badge}`}>{meta.label}</span></td>
                  <td style={{ display: "flex", gap: 8, flexWrap: "wrap" }}>
                    <button type="button" className="btn btn-outline btn-sm" onClick={() => handleViewOrder(order.order_code)}>
                      Chi tiết
                    </button>
                    {order.status === "pending" && (
                      <button type="button" className="btn btn-danger btn-sm" onClick={() => handleCancelOrder(order.order_code)}>
                        Hủy đơn
                      </button>
                    )}
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>

      {selectedOrder && (
        <div className="card" style={{ padding: 20 }}>
          <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", marginBottom: 12 }}>
            <h3 style={{ fontSize: 18, fontWeight: 700 }}>Chi tiết đơn {selectedOrder.order_code}</h3>
            <button type="button" className="btn btn-outline btn-sm" onClick={() => setSelectedOrder(null)}>Đóng</button>
          </div>
          <p style={{ fontSize: 14, color: "var(--text-muted)", marginBottom: 12 }}>
            Người nhận: {selectedOrder.customer_name} ({selectedOrder.customer_phone}) · Địa chỉ: {selectedOrder.shipping_address}
          </p>
          <div className="table-wrap">
            <table className="table">
              <thead>
                <tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr>
              </thead>
              <tbody>
                {(selectedOrder.items || []).map((item) => (
                  <tr key={item.id}>
                    <td>{item.product_name}</td>
                    <td>{formatCurrency(item.unit_price)}</td>
                    <td>{item.quantity}</td>
                    <td>{formatCurrency(item.total_price)}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}
    </div>
  );
}

export default function AccountPage() {
  const { member, setMember, showToast } = useStore();

  if (!member) {
    return (
      <div className="container section">
        <div className="card" style={{ maxWidth: 460, margin: "0 auto", padding: 32, textAlign: "center" }}>
          <h1 style={{ fontSize: 20, fontWeight: 700, marginBottom: 10 }}>Vui lòng đăng nhập</h1>
          <p style={{ color: "var(--text-muted)", marginBottom: 16 }}>
            Đăng nhập tài khoản thành viên để quản lý hồ sơ và theo dõi đơn hàng.
          </p>
          <Link href="/login" className="btn btn-primary">Đến trang đăng nhập</Link>
        </div>
      </div>
    );
  }

  return <AccountInner key={member.id} member={member} setMember={setMember} showToast={showToast} />;
}
