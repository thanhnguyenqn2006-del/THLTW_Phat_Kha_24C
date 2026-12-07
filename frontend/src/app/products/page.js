"use client";

import { Suspense, useEffect, useState } from "react";
import { useRouter, useSearchParams } from "next/navigation";
import ProductCard from "@/components/ProductCard";
import { apiFetch } from "@/lib/api";

function ProductsContent() {
  const searchParams = useSearchParams();
  const router = useRouter();
  const searchKey = searchParams.toString();

  const [categories, setCategories] = useState([]);
  const [brands, setBrands] = useState([]);
  const [result, setResult] = useState({ key: "", items: [], meta: { current_page: 1, last_page: 1, total: 0, per_page: 12 } });
  const [draftKeyword, setDraftKeyword] = useState(() => searchParams.get("keyword") || "");
  const [draftMinPrice, setDraftMinPrice] = useState(() => searchParams.get("min_price") || "");
  const [draftMaxPrice, setDraftMaxPrice] = useState(() => searchParams.get("max_price") || "");

  const currentFilters = {
    keyword: searchParams.get("keyword") || "",
    category: searchParams.get("category") || "",
    brand: searchParams.get("brand") || "",
    min_price: searchParams.get("min_price") || "",
    max_price: searchParams.get("max_price") || "",
    sort: searchParams.get("sort") || "newest",
    per_page: searchParams.get("per_page") || "12",
    page: searchParams.get("page") || "1",
  };

  useEffect(() => {
    Promise.all([apiFetch("/categories/all"), apiFetch("/brands/all")])
      .then(([catRes, brandRes]) => {
        setCategories(catRes.data || []);
        setBrands(brandRes.data || []);
      })
      .catch(() => {});
  }, []);

  useEffect(() => {
    let active = true;
    const query = new URLSearchParams(searchKey);
    if (!query.get("per_page")) query.set("per_page", "12");

    apiFetch(`/products?${query.toString()}`)
      .then((res) => {
        if (!active) return;
        setResult({
          key: searchKey,
          items: res.data || [],
          meta: res.meta || { current_page: 1, last_page: 1, total: 0, per_page: 12 },
        });
      })
      .catch(() => {});

    return () => {
      active = false;
    };
  }, [searchKey]);

  const applyFilters = (nextValues) => {
    const merged = {
      ...currentFilters,
      keyword: draftKeyword,
      min_price: draftMinPrice,
      max_price: draftMaxPrice,
      ...nextValues,
      page: nextValues.page || "1",
    };
    const query = new URLSearchParams();
    Object.entries(merged).forEach(([k, v]) => {
      if (v) query.set(k, v);
    });
    router.push(`/products?${query.toString()}`);
  };

  const resetFilters = () => {
    setDraftKeyword("");
    setDraftMinPrice("");
    setDraftMaxPrice("");
    router.push("/products");
  };

  const loading = result.key !== searchKey;

  return (
    <div className="container section">
      <div className="section-header">
        <h1 className="section-title">Danh sách sản phẩm nội thất</h1>
        <span style={{ fontSize: 14, color: "var(--text-muted)" }}>
          Tìm thấy {result.meta.total} sản phẩm
        </span>
      </div>

      <div className="card" style={{ padding: 16, marginBottom: 24, display: "grid", gridTemplateColumns: "repeat(auto-fit, minmax(160px, 1fr))", gap: 12 }}>
        <input
          className="input"
          placeholder="Từ khóa tên / mô tả..."
          value={draftKeyword}
          onChange={(e) => setDraftKeyword(e.target.value)}
          onKeyDown={(e) => e.key === "Enter" && applyFilters({ keyword: draftKeyword })}
        />

        <select className="select" value={currentFilters.category} onChange={(e) => applyFilters({ category: e.target.value })}>
          <option value="">Tất cả danh mục</option>
          {categories.map((c) => (
            <option key={c.id} value={c.slug}>
              {c.parent_id ? `-- ${c.name}` : c.name}
            </option>
          ))}
        </select>

        <select className="select" value={currentFilters.brand} onChange={(e) => applyFilters({ brand: e.target.value })}>
          <option value="">Tất cả thương hiệu</option>
          {brands.map((b) => (
            <option key={b.id} value={b.slug}>
              {b.name}
            </option>
          ))}
        </select>

        <input
          className="input"
          type="number"
          placeholder="Giá từ (đ)"
          value={draftMinPrice}
          onChange={(e) => setDraftMinPrice(e.target.value)}
        />

        <input
          className="input"
          type="number"
          placeholder="Giá đến (đ)"
          value={draftMaxPrice}
          onChange={(e) => setDraftMaxPrice(e.target.value)}
        />

        <select className="select" value={currentFilters.sort} onChange={(e) => applyFilters({ sort: e.target.value })}>
          <option value="newest">Mới nhất</option>
          <option value="bestseller">Bán chạy nhất</option>
          <option value="price_asc">Giá tăng dần</option>
          <option value="price_desc">Giá giảm dần</option>
        </select>

        <select className="select" value={currentFilters.per_page} onChange={(e) => applyFilters({ per_page: e.target.value })}>
          <option value="4">Hiển thị 4 / trang</option>
          <option value="8">Hiển thị 8 / trang</option>
          <option value="12">Hiển thị 12 / trang</option>
          <option value="24">Hiển thị 24 / trang</option>
        </select>

        <div style={{ display: "flex", gap: 8 }}>
          <button type="button" className="btn btn-primary btn-sm" style={{ flex: 1 }} onClick={() => applyFilters({})}>
            Lọc
          </button>
          <button type="button" className="btn btn-outline btn-sm" onClick={resetFilters}>
            Xóa lọc
          </button>
        </div>
      </div>

      {loading ? (
        <p>Đang tải danh sách sản phẩm...</p>
      ) : result.items.length === 0 ? (
        <div className="card" style={{ padding: 36, textAlign: "center" }}>
          <p style={{ color: "var(--text-muted)", marginBottom: 12 }}>Không tìm thấy sản phẩm nào khớp bộ lọc.</p>
          <button type="button" className="btn btn-primary btn-sm" onClick={resetFilters}>
            Xem tất cả sản phẩm
          </button>
        </div>
      ) : (
        <>
          <div className="grid-products">
            {result.items.map((product) => (
              <ProductCard key={product.id} product={product} />
            ))}
          </div>

          {result.meta.last_page > 1 && (
            <div style={{ display: "flex", justifyContent: "center", gap: 8, marginTop: 28, flexWrap: "wrap" }}>
              {Array.from({ length: result.meta.last_page }, (_, i) => i + 1).map((pageNum) => (
                <button
                  key={pageNum}
                  type="button"
                  className={`btn btn-sm ${pageNum === result.meta.current_page ? "btn-primary" : "btn-outline"}`}
                  onClick={() => applyFilters({ page: String(pageNum) })}
                >
                  {pageNum}
                </button>
              ))}
            </div>
          )}
        </>
      )}
    </div>
  );
}

export default function ProductsPage() {
  return (
    <Suspense fallback={<div className="container section">Đang tải...</div>}>
      <ProductsContent />
    </Suspense>
  );
}
