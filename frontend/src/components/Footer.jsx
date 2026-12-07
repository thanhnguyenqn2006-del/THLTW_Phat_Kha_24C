"use client";

import Link from "next/link";
import { useStore } from "@/context/StoreContext";

const FALLBACK_FOOTER = [
  { id: 1, name: "Giới thiệu", link: "/pages/gioi-thieu" },
  { id: 2, name: "Chính sách đổi trả", link: "/pages/chinh-sach-doi-tra" },
  { id: 3, name: "Hướng dẫn mua hàng", link: "/pages/huong-dan-mua-hang" },
  { id: 4, name: "Chính sách giao hàng", link: "/pages/chinh-sach-giao-hang" },
];

export default function Footer() {
  const { siteConfig } = useStore();
  const settings = siteConfig?.settings || {};
  const footerMenus = siteConfig?.menus?.footer?.length ? siteConfig.menus.footer : FALLBACK_FOOTER;

  return (
    <footer style={{ marginTop: "auto", background: "#231c16", color: "#f3ece1", padding: "40px 0 24px" }}>
      <div className="container grid-3" style={{ gap: 28 }}>
        <div>
          <h3 style={{ fontSize: 18, fontWeight: 700, marginBottom: 10 }}>{settings.site_name || "Nội Thất PhatKha"}</h3>
          <p style={{ fontSize: 14, color: "#d6cab8" }}>
            {settings.seo_description || "Cửa hàng nội thất phòng khách, phòng ngủ, phòng ăn và văn phòng chất lượng cao."}
          </p>
        </div>

        <div>
          <h4 style={{ fontSize: 15, fontWeight: 700, marginBottom: 10 }}>Chính sách & Hỗ trợ</h4>
          <div style={{ display: "flex", flexDirection: "column", gap: 8, fontSize: 14, color: "#d6cab8" }}>
            {footerMenus.map((item) => (
              <Link key={item.id} href={item.link || "/"}>
                {item.name}
              </Link>
            ))}
          </div>
        </div>

        <div>
          <h4 style={{ fontSize: 15, fontWeight: 700, marginBottom: 10 }}>Thông tin liên hệ</h4>
          <p style={{ fontSize: 14, color: "#d6cab8", marginBottom: 6 }}>
            Hotline: {settings.hotline || "1900 6868"}
          </p>
          <p style={{ fontSize: 14, color: "#d6cab8", marginBottom: 6 }}>
            Email: {settings.contact_email || "cskh@noithat.vn"}
          </p>
          <p style={{ fontSize: 14, color: "#d6cab8" }}>
            Địa chỉ: {settings.address || "120 Nguyễn Thị Minh Khai, Quận 3, TP.HCM"}
          </p>
        </div>
      </div>

      <div className="container" style={{ marginTop: 28, paddingTop: 16, borderTop: "1px solid rgba(255,255,255,0.12)", fontSize: 13, color: "#b9aa97", display: "flex", justifyContent: "space-between", flexWrap: "wrap", gap: 8 }}>
        <span>© 2026 {settings.site_name || "Nội Thất PhatKha"}</span>
        <span>Thực Hành Lập Trình Web · Laravel 12 & Next.js 16</span>
      </div>
    </footer>
  );
}
