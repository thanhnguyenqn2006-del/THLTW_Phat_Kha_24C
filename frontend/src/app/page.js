"use client";

import Link from "next/link";
import { useEffect, useState } from "react";
import ProductCard from "@/components/ProductCard";
import { apiFetch, createPlaceholderImage, formatDate } from "@/lib/api";

export default function HomePage() {
  const [data, setData] = useState(null);
  const [bannerIdx, setBannerIdx] = useState(0);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    apiFetch("/home")
      .then((res) => setData(res.data))
      .finally(() => setLoading(false));
  }, []);

  if (loading) {
    return <div className="container section">Đang tải dữ liệu trang chủ...</div>;
  }

  const banners = data?.banners || [];
  const activeBanner = banners[bannerIdx] || null;

  return (
    <div>
      {/* Banner Slider (FUNC-HOME-01) */}
      <section className="container" style={{ paddingTop: 24 }}>
        {activeBanner && (
          <div className="card" style={{ overflow: "hidden", position: "relative", background: "#2d2117", color: "#fff" }}>
            <div style={{ padding: "48px 36px", minHeight: 280, display: "flex", flexDirection: "column", justifyContent: "center", gap: 12, background: "linear-gradient(120deg, #3c2918 0%, #8b5a2b 100%)" }}>
              <span className="badge" style={{ background: "rgba(255,255,255,0.18)", color: "#fff", alignSelf: "flex-start" }}>
                Bộ sưu tập nội thất 2026
              </span>
              <h1 style={{ fontSize: 32, fontWeight: 800, maxWidth: 640 }}>{activeBanner.title}</h1>
              {activeBanner.subtitle && (
                <p style={{ fontSize: 16, color: "#f5ebe0", maxWidth: 560 }}>{activeBanner.subtitle}</p>
              )}
              <div style={{ display: "flex", gap: 10, marginTop: 8, flexWrap: "wrap" }}>
                <Link href={activeBanner.link || "/products"} className="btn btn-outline" style={{ background: "#fff", color: "var(--primary-dark)" }}>
                  Khám phá ngay
                </Link>
              </div>
            </div>

            {banners.length > 1 && (
              <div style={{ display: "flex", gap: 8, justifyContent: "center", padding: 12, background: "#231910" }}>
                {banners.map((b, idx) => (
                  <button
                    key={b.id}
                    type="button"
                    onClick={() => setBannerIdx(idx)}
                    style={{
                      width: idx === bannerIdx ? 28 : 10,
                      height: 10,
                      borderRadius: 999,
                      border: "none",
                      cursor: "pointer",
                      background: idx === bannerIdx ? "#fff" : "rgba(255,255,255,0.35)",
                    }}
                    aria-label={b.title}
                  />
                ))}
              </div>
            )}
          </div>
        )}
      </section>

      {/* Featured Categories */}
      <section className="container section">
        <div className="section-header">
          <h2 className="section-title">Danh mục nổi bật</h2>
          <Link href="/products" className="btn btn-outline btn-sm">
            Xem tất cả sản phẩm
          </Link>
        </div>

        <div className="grid-products">
          {(data?.featured_categories || []).map((cat) => (
            <Link key={cat.id} href={`/products?category=${cat.slug}`} className="card" style={{ padding: 18, display: "flex", flexDirection: "column", gap: 8 }}>
              <img
                src={createPlaceholderImage(cat.name)}
                alt={cat.name}
                style={{ width: "100%", height: 120, objectFit: "cover", borderRadius: 8 }}
              />
              <div style={{ fontWeight: 700, fontSize: 16 }}>{cat.name}</div>
              <div style={{ fontSize: 13, color: "var(--text-muted)" }}>{cat.description}</div>
            </Link>
          ))}
        </div>
      </section>

      {/* Newest Products */}
      <section className="container section">
        <div className="section-header">
          <h2 className="section-title">Sản phẩm mới nhất</h2>
          <Link href="/products?sort=newest" className="btn btn-outline btn-sm">
            Xem thêm
          </Link>
        </div>
        <div className="grid-products">
          {(data?.newest_products || []).map((product) => (
            <ProductCard key={product.id} product={product} />
          ))}
        </div>
      </section>

      {/* Bestselling Products */}
      <section className="container section">
        <div className="section-header">
          <h2 className="section-title">Sản phẩm bán chạy</h2>
          <Link href="/products?sort=bestseller" className="btn btn-outline btn-sm">
            Xem thêm
          </Link>
        </div>
        <div className="grid-products">
          {(data?.bestselling_products || []).map((product) => (
            <ProductCard key={product.id} product={product} />
          ))}
        </div>
      </section>

      {/* Latest Posts */}
      <section className="container section">
        <div className="section-header">
          <h2 className="section-title">Bài viết & Cẩm nang nội thất</h2>
          <Link href="/posts" className="btn btn-outline btn-sm">
            Xem tất cả bài viết
          </Link>
        </div>
        <div className="grid-2">
          {(data?.latest_posts || []).map((post) => (
            <Link key={post.id} href={`/posts/${post.slug}`} className="card" style={{ padding: 18, display: "flex", flexDirection: "column", gap: 8 }}>
              <div style={{ fontSize: 12, color: "var(--primary)", fontWeight: 700 }}>
                {post.topic?.name || "Tin tức"} · {formatDate(post.published_at)}
              </div>
              <h3 style={{ fontSize: 17, fontWeight: 700 }}>{post.title}</h3>
              <p style={{ fontSize: 14, color: "var(--text-muted)" }}>{post.excerpt}</p>
            </Link>
          ))}
        </div>
      </section>
    </div>
  );
}
