"use client";

import { useCallback, useEffect, useState } from "react";
import { apiFetch, formatCurrency, formatDate } from "@/lib/api";

export default function AdminStocksPanel({ onNotify }) {
  const [vouchers, setVouchers] = useState([]);
  const [inventory, setInventory] = useState([]);
  const [type, setType] = useState("import");
  const [reason, setReason] = useState("");
  const [partnerName, setPartnerName] = useState("");
  const [productId, setProductId] = useState("");
  const [quantity, setQuantity] = useState("1");
  const [unitCost, setUnitCost] = useState("0");

  const loadStocks = useCallback(async () => {
    try {
      const res = await apiFetch("/admin/stocks", { useAdmin: true });
      setVouchers(res.data || []);
      setInventory(res.inventory || []);
      if (!productId && res.inventory?.length) {
        setProductId(String(res.inventory[0].id));
      }
    } catch (err) {
      onNotify(err.message, "error");
    }
  }, [onNotify, productId]);

  useEffect(() => {
    let active = true;
    apiFetch("/admin/stocks", { useAdmin: true })
      .then((res) => {
        if (!active) return;
        setVouchers(res.data || []);
        setInventory(res.inventory || []);
        setProductId((prev) => prev || (res.inventory?.[0]?.id ? String(res.inventory[0].id) : ""));
      })
      .catch((err) => active && onNotify(err.message, "error"));
    return () => {
      active = false;
    };
  }, [onNotify]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await apiFetch(`/admin/stocks/${type}`, {
        method: "POST",
        body: {
          reason,
          partner_name: partnerName,
          items: [{ product_id: Number(productId), quantity: Number(quantity), unit_cost: Number(unitCost) }],
        },
        useAdmin: true,
      });
      onNotify(type === "import" ? "Tạo phiếu nhập kho thành công" : "Tạo phiếu xuất kho thành công");
      setReason("");
      setPartnerName("");
      setQuantity("1");
      await loadStocks();
    } catch (err) {
      onNotify(err.message, "error");
    }
  };

  return (
    <div style={{ display: "flex", flexDirection: "column", gap: 18 }}>
      <h2 style={{ fontSize: 20, fontWeight: 700 }}>Quản lý kho (Nhập / Xuất & Tồn kho)</h2>

      <form onSubmit={handleSubmit} className="card" style={{ padding: 18, display: "flex", flexDirection: "column", gap: 12 }}>
        <strong>Tạo phiếu nhập / xuất kho</strong>
        <div className="grid-3" style={{ gap: 10 }}>
          <select className="select" value={type} onChange={(e) => setType(e.target.value)}>
            <option value="import">Phiếu nhập hàng (+ tồn kho)</option>
            <option value="export">Phiếu xuất hàng (- tồn kho)</option>
          </select>
          <select className="select" value={productId} onChange={(e) => setProductId(e.target.value)}>
            {inventory.map((p) => (
              <option key={p.id} value={p.id}>{p.name} (Tồn: {p.stock})</option>
            ))}
          </select>
          <input className="input" type="number" min={1} required placeholder="Số lượng" value={quantity} onChange={(e) => setQuantity(e.target.value)} />
          <input className="input" type="number" min={0} placeholder="Đơn giá vốn (đ)" value={unitCost} onChange={(e) => setUnitCost(e.target.value)} />
          <input className="input" required placeholder="Lý do nhập / xuất *" value={reason} onChange={(e) => setReason(e.target.value)} />
          <input className="input" placeholder="Nhà cung cấp / Đối tác" value={partnerName} onChange={(e) => setPartnerName(e.target.value)} />
        </div>
        <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>
          {type === "import" ? "Xác nhận nhập kho" : "Xác nhận xuất kho"}
        </button>
      </form>

      <div className="grid-2" style={{ alignItems: "start" }}>
        <div className="card table-wrap" style={{ padding: 14 }}>
          <h3 style={{ fontSize: 16, fontWeight: 700, marginBottom: 10 }}>Lịch sử phiếu kho</h3>
          <table className="table">
            <thead><tr><th>Mã phiếu</th><th>Loại</th><th>SL</th><th>Tổng tiền</th><th>Ngày tạo</th></tr></thead>
            <tbody>
              {vouchers.map((v) => (
                <tr key={v.id}>
                  <td style={{ fontWeight: 700 }}>{v.code}</td>
                  <td><span className={`badge ${v.type === "import" ? "badge-success" : "badge-warning"}`}>{v.type === "import" ? "Nhập" : "Xuất"}</span></td>
                  <td>{v.total_quantity}</td>
                  <td>{formatCurrency(v.total_amount)}</td>
                  <td>{formatDate(v.created_at)}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="card table-wrap" style={{ padding: 14 }}>
          <h3 style={{ fontSize: 16, fontWeight: 700, marginBottom: 10 }}>Tồn kho hiện tại</h3>
          <table className="table">
            <thead><tr><th>Sản phẩm</th><th>SKU</th><th>Tồn kho</th><th>Đã bán</th></tr></thead>
            <tbody>
              {inventory.map((p) => (
                <tr key={p.id}>
                  <td>{p.name}</td>
                  <td>{p.sku}</td>
                  <td><span className={`badge ${p.stock <= 5 ? "badge-danger" : "badge-success"}`}>{p.stock}</span></td>
                  <td>{p.sold_count}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
