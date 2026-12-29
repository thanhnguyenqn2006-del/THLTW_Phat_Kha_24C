/* eslint-disable @next/next/no-img-element */
"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useState } from "react";
import {
  ChevronDown,
  Facebook,
  FolderOpen,
  Heart,
  Home,
  Info,
  LayoutGrid,
  Menu,
  Newspaper,
  Phone,
  Search,
  ShoppingCart,
  Tag,
  Truck,
  User,
  X,
} from "lucide-react";
import { settings } from "@/data/mock";

const navItems = [
  { href: "/", label: "Trang chủ", icon: Home },
  { href: "/products", label: "Sản phẩm", icon: LayoutGrid, hasArrow: true },
  { href: "/products?category=banh-kem", label: "Danh mục", icon: FolderOpen, hasArrow: true },
  { href: "/posts?category=uu-dai-su-kien", label: "Khuyến mãi", icon: Tag },
  { href: "/pages/gioi-thieu", label: "Giới thiệu", icon: Info },
  { href: "/posts", label: "Tin tức", icon: Newspaper },
  { href: "/contact", label: "Liên hệ", icon: Phone },
];

export default function Navbar() {
  const pathname = usePathname();
  const [mobileOpen, setMobileOpen] = useState(false);

  return (
    <header className="sticky top-0 z-50 bg-white shadow-2xs">
      {/* Thanh tiện ích trên cùng */}
      <div className="border-b border-pink-100 bg-[#fff5f7] text-xs text-[#6e3a48]">
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-1.5">
          <p className="flex items-center gap-2 font-medium">
            <Truck className="h-3.5 w-3.5 text-[#e85d88]" />
            <span>Miễn phí giao hàng cho đơn từ 300.000đ</span>
          </p>

          <div className="flex items-center gap-4">
            <Link href="/account" className="hover:text-brand">
              Theo dõi đơn hàng
            </Link>
            <span className="text-pink-200">|</span>
            <Link href="/contact" className="hover:text-brand">
              Liên hệ
            </Link>
            <span className="text-pink-200">|</span>
            <Link href="/admin" className="font-semibold text-[#592332] hover:text-brand">
              Quản trị
            </Link>
            <div className="hidden items-center gap-2.5 pl-1 text-[#592332] sm:flex">
              <a href={settings.facebook} target="_blank" rel="noreferrer" aria-label="Facebook" className="hover:text-brand">
                <svg viewBox="0 0 24 24" fill="currentColor" className="h-3.5 w-3.5" aria-hidden="true">
                  <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.7V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H8v3h2.4v8h3.1z" />
                </svg>
              </a>
              <a href={settings.facebook} target="_blank" rel="noreferrer" aria-label="TikTok" className="hover:text-brand">
                <svg viewBox="0 0 24 24" fill="currentColor" className="h-3.5 w-3.5" aria-hidden="true">
                  <path d="M16.6 5.8A4.2 4.2 0 0 0 19.5 7v2.8a7 7 0 0 1-2.9-.8v5.5a5.5 5.5 0 1 1-4.8-5.5v2.9a2.7 2.7 0 1 0 2 2.6V2h2.8a4.2 4.2 0 0 0 0 3.8z" />
                </svg>
              </a>
              <a href={settings.facebook} target="_blank" rel="noreferrer" aria-label="YouTube" className="hover:text-brand">
                <svg viewBox="0 0 24 24" fill="currentColor" className="h-3.5 w-3.5" aria-hidden="true">
                  <path d="M21.6 7.2a2.8 2.8 0 0 0-2-2C17.8 4.7 12 4.7 12 4.7s-5.8 0-7.6.5a2.8 2.8 0 0 0-2 2A29.4 29.4 0 0 0 2 12a29.4 29.4 0 0 0 .4 4.8 2.8 2.8 0 0 0 2 2c1.8.5 7.6.5 7.6.5s5.8 0 7.6-.5a2.8 2.8 0 0 0 2-2A29.4 29.4 0 0 0 22 12a29.4 29.4 0 0 0-.4-4.8zM10 15.2V8.8L15.6 12 10 15.2z" />
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>

      {/* Thanh chính: Logo Sweet Cake + Tìm kiếm + Tài khoản / Yêu thích / Giỏ hàng */}
      <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3">
        <Link href="/" className="flex items-center gap-2.5">
          <img
            src="/images/shop/shop-logo.jpg"
            alt={settings.site_name}
            className="h-11 w-11 rounded-full border border-pink-100 object-cover"
          />
          <div>
            <span className="block font-[var(--font-playfair)] text-2xl font-bold italic leading-none text-[#e35681]">
              {settings.site_name}
            </span>
            <span className="mt-0.5 flex items-center gap-1 text-[11px] text-[#8d5c69]">
              <span>Ngọt ngào trong từng chiếc bánh</span>
              <Heart className="h-2.5 w-2.5 text-rose-400" />
            </span>
          </div>
        </Link>

        <form action="/products" className="relative flex flex-1 basis-56 max-w-lg items-center">
          <input
            name="q"
            type="search"
            placeholder="Tìm kiếm bánh, danh mục..."
            className="w-full rounded-full border border-pink-100 bg-[#fdf3f5] py-2.5 pr-11 pl-5 text-sm text-[#4a1c28] placeholder-[#a97d8a] outline-none transition focus:border-brand focus:bg-white"
          />
          <button
            type="submit"
            aria-label="Tìm kiếm"
            className="absolute right-3.5 cursor-pointer text-[#7b4a57] hover:text-brand"
          >
            <Search className="h-4 w-4" />
          </button>
        </form>

        <div className="flex items-center gap-4 text-sm text-[#4a1c28]">
          <Link href="/login" className="hidden items-center gap-1.5 font-medium hover:text-brand sm:inline-flex">
            <User className="h-4 w-4 text-[#7b4a57]" />
            <span>Tài khoản</span>
            <ChevronDown className="h-3.5 w-3.5 text-[#8d5c69]" />
          </Link>

          <Link href="/products" aria-label="Yêu thích" className="relative p-1 text-[#592332] hover:text-brand">
            <Heart className="h-5 w-5" />
            <span className="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#e85d88] px-1 text-[10px] font-bold text-white">
              0
            </span>
          </Link>

          <Link href="/cart" aria-label="Giỏ hàng" className="relative p-1 text-[#592332] hover:text-brand">
            <ShoppingCart className="h-5 w-5" />
            <span className="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#e85d88] px-1 text-[10px] font-bold text-white">
              0
            </span>
          </Link>

          <button
            type="button"
            onClick={() => setMobileOpen((v) => !v)}
            className="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl border border-pink-200 text-[#592332] md:hidden"
            aria-label="Mở menu"
          >
            {mobileOpen ? <X className="h-4 w-4" /> : <Menu className="h-4 w-4" />}
          </button>
        </div>
      </div>

      {/* Thanh điều hướng dưới thanh tìm kiếm */}
      <nav className={`border-t border-pink-100/80 bg-white ${mobileOpen ? "block" : "hidden md:block"}`}>
        <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-center gap-2 px-4 py-2 text-sm">
          {navItems.map((item) => {
            const Icon = item.icon;
            const active = item.href === "/" ? pathname === "/" : pathname === item.href;
            return (
              <Link
                key={item.label}
                href={item.href}
                onClick={() => setMobileOpen(false)}
                className={`inline-flex items-center gap-1.5 rounded-xl px-3.5 py-1.5 font-medium transition ${
                  active
                    ? "bg-gradient-to-r from-[#ea5985] to-[#f27ca0] font-semibold text-white shadow-xs"
                    : "text-[#592332] hover:bg-pink-50 hover:text-brand"
                }`}
              >
                <Icon className="h-3.5 w-3.5" />
                <span>{item.label}</span>
                {item.hasArrow && <ChevronDown className="h-3 w-3 opacity-70" />}
              </Link>
            );
          })}
        </div>
      </nav>
    </header>
  );
}
