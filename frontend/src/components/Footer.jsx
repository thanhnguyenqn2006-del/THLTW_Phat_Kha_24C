import Link from "next/link";
import { menus, settings } from "@/data/mock";

export default function Footer() {
  const footerMenus = menus
    .filter((m) => m.position === "footer" && m.status === 1)
    .sort((a, b) => a.sort_order - b.sort_order);

  return (
    <footer className="mt-auto bg-[#592332] text-[#f6e4ea]">
      <div className="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-3">
        <div>
          <h3 className="font-[var(--font-playfair)] text-2xl font-bold italic text-white">
            {settings.site_name}
          </h3>
          <p className="mt-2 text-sm leading-relaxed text-pink-100/80">
            Tiệm bánh ngọt thủ công nướng mới mỗi ngày — Bánh kem sinh nhật, bánh mousse Pháp,
            tiramisu, cupcake và macaron ít ngọt tự nhiên.
          </p>
        </div>

        <div>
          <h4 className="mb-3 text-sm font-bold uppercase tracking-wider text-pink-200">
            Chính sách & Hỗ trợ
          </h4>
          <ul className="space-y-2 text-sm text-pink-100/85">
            {footerMenus.map((item) => (
              <li key={item.id}>
                <Link href={item.link} className="transition hover:text-white hover:underline">
                  {item.name}
                </Link>
              </li>
            ))}
          </ul>
        </div>

        <div>
          <h4 className="mb-3 text-sm font-bold uppercase tracking-wider text-pink-200">
            Thông tin liên hệ
          </h4>
          <div className="space-y-1.5 text-sm text-pink-100/85">
            <p>Hotline: {settings.hotline}</p>
            <p>Email: {settings.email}</p>
            <p>Địa chỉ: {settings.address}</p>
          </div>
        </div>
      </div>

      <div className="border-t border-pink-200/15 py-4 text-center text-xs text-pink-200/75">
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4">
          <span>© 2026 {settings.site_name} · Bakery Storefront (Dữ liệu tĩnh)</span>
          <span>Thực Hành Lập Trình Web · Next.js 16 & Tailwind CSS 4</span>
        </div>
      </div>
    </footer>
  );
}
