"use client";

import Link from "next/link";
import { useParams } from "next/navigation";
import { Suspense, useEffect, useState } from "react";
import ProductCard from "@/components/ProductCard";
import { useStore } from "@/context/StoreContext";
import { apiFetch, createPlaceholderImage, formatCurrency } from "@/lib/api";

function ProductDetailInner() {
  const { slug } = useParams();
  const { addToCart, showToast } = useStore();

  const [state, setState] = useState({ slug: null, product: null, notFound: false });
  const [qty, setQty] = useState(1);
  const [activeImage, setActiveImage] = useState(0);
  const [adding, setAdding] = useState(false);

  useEffect(() => {
    let active = true;
    apiFetch(`/products/${slug}`)
      .then((res) => {
        if (!active) return;
        setState({ slug, product: res.data, notFound: false });
        setActiveImage(0);
        setQty(1);
      })
      .catch((err) => {
        if (active) setState({ slug, product: null, notFound: err.status === 404 });
      });
    return () => {
      active = false;
    };
  }, [slug]);

  const isCurrent = state.slug === slug;
  if (isCurrent && state.notFound) {
    return (
      <div className="container section" style={{ textAlign: "center" }}>
        <div className="card" style={{ maxWidth: 460, margin: "0 auto", padding: 32 }}>
          <h1 style={{ fontSize: 28, fontWeight: 800, color: "var(--primary)" }}>404</h1>
          <p style={{ margin: "10px 0 20px", color: "var(--text-muted)" }}>
            Sản phẩm không tồn tại hoặc đang ở trạng thái ẩn.
          </p>
          <Link href="/products" className="btn btn-primary">
            Quay lại danh sách sản phẩm
          </Link>
        </div>
      </div>
    );
  }

  if (!isCurrent || !state.product) {
    return <div className="container section">Đang tải chi tiết sản phẩm...</div>;
  }

  const product = state.product;
  const hasSale = product.sale_price !== null && product.sale_price < product.price;
  const effectivePrice = hasSale ? product.sale_price : product.price;
  const gallery = product.images?.length ? product.images : [{ id: 1, alt_text: product.name }];

  const handleAdd = async () => {
    setAdding(true);
    try {
      await addToCart(product.id, qty);
    } catch (err) {
      showToast(err.message, "error");
    } finally {
      setAdding(false);
    }
  };

  return (
    <div className="container section">
      <div style={{ fontSize: 13, color: "var(--text-muted)", marginBottom: 16 }}>
        <Link href="/">Trang chủ</Link> / <Link href="/products">Sản phẩm</Link> /{" "}
        <span>{product.name}</span>
      </div>

      <div className="card grid-2" style={{ padding: 24, gap: 28, alignItems: "start" }}>
        <div>
          <img
            src={createPlaceholderImage(`${product.name} #${activeImage + 1}`)}
            alt={gallery[activeImage]?.alt_text || product.name}
            style={{ width: "100%", height: 340, objectFit: "cover", borderRadius: 10, border: "1px solid var(--border)" }}
          />
          <div style={{ display: "flex", gap: 10, marginTop: 12, flexWrap: "wrap" }}>
            {gallery.map((img, idx) => (
              <button
                key={img.id || idx}
                type="button"
                onClick={() => setActiveImage(idx)}
                style={{
                  border: idx === activeImage ? "2px solid var(--primary)" : "1px solid var(--border)",
                  borderRadius: 8,
                  overflow: "hidden",
                  cursor: "pointer",
                  background: "none",
                }}
              >
                <img
                  src={createPlaceholderImage(`Góc ${idx + 1}`)}
                  alt={img.alt_text || product.name}
                  style={{ width: 76, height: 58, objectFit: "cover", display: "block" }}
                />
              </button>
            ))}
          </div>
        </div>

        <div style={{ display: "flex", flexDirection: "column", gap: 14 }}>
          <div style={{ display: "flex", gap: 8, flexWrap: "wrap" }}>
            {product.category && <span className="badge badge-neutral">{product.category.name}</span>}
            {product.brand && <span className="badge badge-neutral">{product.brand.name}</span>}
            <span className={`badge ${product.stock > 0 ? "badge-success" : "badge-danger"}`}>
              {product.stock > 0 ? `Còn ${product.stock} sản phẩm` : "Hết hàng"}
            </span>
          </div>

          <h1 style={{ fontSize: 26, fontWeight: 800 }}>{product.name}</h1>
          {product.sku && <div style={{ fontSize: 13, color: "var(--text-muted)" }}>Mã SKU: {product.sku}</div>}

          <div style={{ display: "flex", alignItems: "baseline", gap: 12 }}>
            <span style={{ fontSize: 28, fontWeight: 800, color: "var(--primary)" }}>
              {formatCurrency(effectivePrice)}
            </span>
            {hasSale && (
              <span style={{ fontSize: 16, color: "var(--text-muted)", textDecoration: "line-through" }}>
                {formatCurrency(product.price)}
              </span>
            )}
          </div>

          {product.short_description && <p style={{ fontSize: 15 }}>{product.short_description}</p>}

          <div style={{ display: "flex", gap: 10, alignItems: "center", marginTop: 8, flexWrap: "wrap" }}>
            <input
              type="number"
              className="input"
              min={1}
              max={Math.max(1, product.stock)}
              value={qty}
              onChange={(e) => setQty(Math.max(1, Number(e.target.value) || 1))}
              style={{ width: 96 }}
            />
            <button
              type="button"
              className="btn btn-primary"
              disabled={adding || product.stock <= 0}
              onClick={handleAdd}
            >
              {product.stock <= 0 ? "Hết hàng" : adding ? "Đang thêm..." : "Thêm vào giỏ hàng"}
            </button>
            <Link href="/cart" className="btn btn-outline">
              Xem giỏ hàng
            </Link>
          </div>

          {product.description && (
            <div style={{ marginTop: 12, paddingTop: 16, borderTop: "1px solid var(--border)" }}>
              <h2 style={{ fontSize: 16, fontWeight: 700, marginBottom: 6 }}>Mô tả chi tiết</h2>
              <p style={{ fontSize: 14, color: "var(--text-muted)", whiteSpace: "pre-line" }}>{product.description}</p>
            </div>
          )}
        </div>
      </div>

      {product.related_products?.length > 0 && (
        <section className="section">
          <h2 className="section-title" style={{ marginBottom: 16 }}>Sản phẩm liên quan</h2>
          <div className="grid-products">
            {product.related_products.map((item) => (
              <ProductCard key={item.id} product={item} />
            ))}
          </div>
        </section>
      )}
    </div>
  );
}

export default function ProductDetailPage() {
  return (
    <Suspense fallback={<div className="container section">Đang tải chi tiết sản phẩm...</div>}>
      <ProductDetailInner />
    </Suspense>
  );
}
