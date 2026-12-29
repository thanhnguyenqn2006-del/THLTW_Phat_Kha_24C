"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";
import { useStore } from "@/context/StoreContext";

const FALLBACK_MENUS = [
  { id: 1, name: "Trang chủ", link: "/" },
  { id: 2, name: "Sản phẩm", link: "/products" },
  { id: 3, name: "Phòng khách", link: "/products?category=phong-khach" },
  { id: 4, name: "Phòng ngủ", link: "/products?category=phong-ngu" },
  { id: 5, name: "Bài viết", link: "/posts" },
  { id: 6, name: "Liên hệ", link: "/contact" },
];

export default function Navbar() {
  const { siteConfig, member, cart, logoutMember } = useStore();
  const router = useRouter();
  const [keyword, setKeyword] = useState("");
  const [mobileOpen, setMobileOpen] = useState(false);

  const siteName = siteConfig?.settings?.site_name || "Nội Thất PhatKha";
  const headerMenus = siteConfig?.menus?.header?.length ? siteConfig.menus.header : FALLBACK_MENUS;

  const handleSearch = (e) => {
    e.preventDefault();
    const trimmed = keyword.trim();
    router.push(trimmed ? `/products?keyword=${encodeURIComponent(trimmed)}` : "/products");
    setMobileOpen(false);
  };

  return (
    <header style={{ background: "#fff", borderBottom: "1px solid var(--border)", position: "sticky", top: 0, zIndex: 50 }}>
      <div className="container" style={{ display: "flex", alignItems: "center", justifyContent: "space-between", gap: 16, minHeight: 68, flexWrap: "wrap", paddingTop: 8, paddingBottom: 8 }}>
        <Link href="/" style={{ fontSize: 20, fontWeight: 800, color: "var(--primary)", whiteSpace: "nowrap" }}>
          {siteName}
        </Link>

        <form onSubmit={handleSearch} style={{ display: "flex", flex: "1 1 240px", maxWidth: 380, gap: 6 }}>
          <input
            className="input"
            type="search"
            value={keyword}
            onChange={(e) => setKeyword(e.target.value)}
            placeholder="Tìm sofa, bàn trà, giường ngủ..."
          />
          <button className="btn btn-primary btn-sm" type="submit">
            Tìm
          </button>
        </form>

        <div style={{ display: "flex", alignItems: "center", gap: 10 }}>
          <Link href="/cart" className="btn btn-outline btn-sm">
            Giỏ hàng ({cart?.total_quantity || 0})
          </Link>

          {member ? (
            <>
              <Link href="/account" className="btn btn-outline btn-sm">
                {member.name}
              </Link>
              <button type="button" className="btn btn-outline btn-sm" onClick={logoutMember}>
                Thoát
              </button>
            </>
          ) : (
            <Link href="/login" className="btn btn-primary btn-sm">
              Đăng nhập
            </Link>
          )}

          <Link href="/crud" className="btn btn-outline btn-sm" title="Quản lý CRUD 3 bảng & Thùng rác">
            Quản lý CRUD
          </Link>

          <button
            type="button"
            className="btn btn-outline btn-sm mobile-menu-btn"
            onClick={() => setMobileOpen((prev) => !prev)}
            style={{ display: "none" }}
          >
            Menu
          </button>
        </div>
      </div>

      <nav style={{ background: "var(--surface-alt)", borderTop: "1px solid var(--border)" }}>
        <div
          className={`container nav-links ${mobileOpen ? "open" : ""}`}
          style={{ display: "flex", alignItems: "center", gap: 20, paddingTop: 10, paddingBottom: 10, flexWrap: "wrap", fontSize: 14, fontWeight: 600 }}
        >
          {headerMenus.map((item) => (
            <Link key={item.id} href={item.link || "/"} style={{ color: "var(--text)" }} onClick={() => setMobileOpen(false)}>
              {item.name}
            </Link>
          ))}
        </div>
      </nav>
    </header>
  );
}
