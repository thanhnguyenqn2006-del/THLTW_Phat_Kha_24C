"use client";

import Link from "next/link";
import { useState } from "react";
import { useStore } from "@/context/StoreContext";
import { createPlaceholderImage, formatCurrency } from "@/lib/api";

export default function ProductCard({ product }) {
  const { addToCart, showToast } = useStore();
  const [adding, setAdding] = useState(false);

  const hasSale = product.sale_price !== null && product.sale_price < product.price;
  const displayPrice = hasSale ? product.sale_price : product.price;
  const discountPct = hasSale ? Math.round(((product.price - product.sale_price) / product.price) * 100) : 0;

  const handleAdd = async () => {
    setAdding(true);
    try {
      await addToCart(product.id, 1);
    } catch (err) {
      showToast(err.message, "error");
    } finally {
      setAdding(false);
    }
  };

  return (
    <div className="card" style={{ overflow: "hidden", display: "flex", flexDirection: "column" }}>
      <Link href={`/products/${product.slug}`} style={{ position: "relative", display: "block", background: "var(--surface-alt)" }}>
        <img
          src={createPlaceholderImage(product.name)}
          alt={product.name}
          style={{ width: "100%", height: 210, objectFit: "cover", display: "block" }}
        />
        {hasSale && (
          <span
            className="badge badge-danger"
            style={{ position: "absolute", top: 10, left: 10 }}
          >
            -{discountPct}%
          </span>
        )}
        {product.stock <= 0 && (
          <span
            className="badge badge-neutral"
            style={{ position: "absolute", top: 10, right: 10 }}
          >
            Hết hàng
          </span>
        )}
      </Link>

      <div style={{ padding: 14, display: "flex", flexDirection: "column", gap: 8, flex: 1 }}>
        <div style={{ fontSize: 12, color: "var(--text-muted)", display: "flex", justifyContent: "space-between", gap: 6 }}>
          <span>{product.category?.name || "Nội thất"}</span>
          <span>Đã bán: {product.sold_count || 0}</span>
        </div>

        <Link href={`/products/${product.slug}`} style={{ fontWeight: 700, fontSize: 15, lineHeight: 1.35 }}>
          {product.name}
        </Link>

        <div style={{ marginTop: "auto", paddingTop: 6 }}>
          <div style={{ display: "flex", alignItems: "baseline", gap: 8, flexWrap: "wrap", marginBottom: 10 }}>
            <span style={{ fontSize: 17, fontWeight: 800, color: "var(--primary)" }}>
              {formatCurrency(displayPrice)}
            </span>
            {hasSale && (
              <span style={{ fontSize: 13, color: "var(--text-muted)", textDecoration: "line-through" }}>
                {formatCurrency(product.price)}
              </span>
            )}
          </div>

          <button
            type="button"
            className="btn btn-primary btn-sm"
            style={{ width: "100%" }}
            disabled={adding || product.stock <= 0}
            onClick={handleAdd}
          >
            {product.stock <= 0 ? "Tạm hết hàng" : adding ? "Đang thêm..." : "Thêm vào giỏ"}
          </button>
        </div>
      </div>
    </div>
  );
}
