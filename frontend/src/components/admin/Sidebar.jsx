"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useState } from "react";
import {
  Award,
  BarChart3,
  CakeSlice,
  ChevronDown,
  ChevronRight,
  FolderOpen,
  LayoutDashboard,
  LogOut,
  Settings,
  ShoppingBag,
  Tag,
  Users,
} from "lucide-react";
import { dashboardSummary } from "@/data/mock";
import { CupcakeWatermark } from "./CakeIllustrations";

const mainItems = [
  { href: "/admin", label: "Tổng quan", icon: LayoutDashboard },
  { href: "/admin/orders", label: "Đơn hàng", icon: ShoppingBag, badge: dashboardSummary.pendingOrdersBadge },
  { href: "/admin/products", label: "Sản phẩm", icon: CakeSlice },
  { href: "/admin/categories", label: "Danh mục", icon: FolderOpen },
  { href: "/admin/brands", label: "Thương hiệu", icon: Award },
  { href: "/admin/users", label: "Khách hàng", icon: Users },
  { href: "/admin/promotions", label: "Khuyến mãi", icon: Tag },
];

const extraItems = [
  { href: "/admin/stock", label: "Kho nguyên liệu" },
  { href: "/admin/posts", label: "Bài viết" },
  { href: "/admin/post-categories", label: "Chủ đề bài viết" },
  { href: "/admin/pages", label: "Trang đơn" },
  { href: "/admin/menus", label: "Menu" },
  { href: "/admin/banners", label: "Banner" },
  { href: "/admin/contacts", label: "Liên hệ" },
];

export default function Sidebar({ mobileOpen = false, collapsed = false, onClose }) {
  const pathname = usePathname();
  const isExtraActive = extraItems.some((item) => pathname.startsWith(item.href));
  const [reportOpen, setReportOpen] = useState(isExtraActive);

  const isActive = (href) => (href === "/admin" ? pathname === "/admin" : pathname.startsWith(href));

  return (
    <>
      {mobileOpen && (
        <button
          type="button"
          aria-label="Đóng menu"
          onClick={onClose}
          className="fixed inset-0 z-30 bg-black/40 md:hidden"
        />
      )}
      <aside
        className={`fixed inset-y-0 left-0 z-40 flex shrink-0 flex-col justify-between overflow-y-auto bg-[#592332] text-[#f3dce2] transition-all duration-200 md:static md:translate-x-0 ${
          collapsed ? "md:w-20" : "md:w-60"
        } w-60 ${mobileOpen ? "translate-x-0" : "-translate-x-full"}`}
      >
        <div>
          {/* Logo Sweet Cake */}
          <Link
            href="/admin"
            onClick={onClose}
            className="flex flex-col items-center px-3 pt-5 pb-4 text-center"
          >
            {/* eslint-disable-next-line @next/next/no-img-element */}
            <img
              src="/images/cakes/logo-cake-clean.png"
              alt="Sweet Cake"
              className={`object-contain ${collapsed ? "h-10 w-10" : "h-14 w-14"}`}
            />
            {!collapsed && (
              <>
                <span className="mt-1 font-[var(--font-playfair)] text-2xl font-bold italic tracking-tight text-white">
                  Sweet Cake
                </span>
                <span className="text-[11px] font-medium tracking-wider text-pink-200/80">
                  Admin Panel
                </span>
              </>
            )}
          </Link>

          {/* Menu chính */}
          <nav className="space-y-1 px-3 py-2">
            {mainItems.map((item) => {
              const Icon = item.icon;
              const active = isActive(item.href);
              return (
                <Link
                  key={item.href}
                  href={item.href}
                  onClick={onClose}
                  title={collapsed ? item.label : undefined}
                  className={`flex items-center rounded-xl px-3.5 py-2.5 text-sm transition ${
                    collapsed ? "justify-center" : "justify-between"
                  } ${
                    active
                      ? "bg-gradient-to-r from-[#f08ca4] to-[#f7b1c2] font-semibold text-white shadow-sm"
                      : "text-pink-100/85 hover:bg-white/10 hover:text-white"
                  }`}
                >
                  <span className="flex items-center gap-3">
                    <Icon className="h-4 w-4 shrink-0" />
                    {!collapsed && <span>{item.label}</span>}
                  </span>
                  {!collapsed && item.badge !== undefined && (
                    <span className="rounded-full bg-[#e85d88] px-2 py-0.5 text-[11px] font-semibold text-white">
                      {item.badge}
                    </span>
                  )}
                </Link>
              );
            })}

            {/* Báo cáo & Nội dung mở rộng */}
            <div>
              {collapsed ? (
                <Link
                  href="/admin/stock"
                  title="Báo cáo & Kho"
                  className={`flex items-center justify-center rounded-xl px-3.5 py-2.5 text-sm transition ${
                    isExtraActive
                      ? "bg-white/15 font-semibold text-white"
                      : "text-pink-100/85 hover:bg-white/10 hover:text-white"
                  }`}
                >
                  <BarChart3 className="h-4 w-4 shrink-0" />
                </Link>
              ) : (
                <>
                  <button
                    type="button"
                    onClick={() => setReportOpen((v) => !v)}
                    className={`flex w-full cursor-pointer items-center justify-between rounded-xl px-3.5 py-2.5 text-sm transition ${
                      isExtraActive
                        ? "bg-white/15 font-semibold text-white"
                        : "text-pink-100/85 hover:bg-white/10 hover:text-white"
                    }`}
                  >
                    <span className="flex items-center gap-3">
                      <BarChart3 className="h-4 w-4 shrink-0" />
                      <span>Báo cáo</span>
                    </span>
                    {reportOpen ? <ChevronDown className="h-4 w-4" /> : <ChevronRight className="h-4 w-4" />}
                  </button>

                  {reportOpen && (
                    <div className="mt-1 ml-4 space-y-0.5 border-l border-pink-300/20 pl-3">
                      {extraItems.map((sub) => (
                        <Link
                          key={sub.href}
                          href={sub.href}
                          onClick={onClose}
                          className={`block rounded-lg px-2.5 py-1.5 text-xs transition ${
                            isActive(sub.href)
                              ? "bg-white/20 font-semibold text-white"
                              : "text-pink-100/75 hover:bg-white/10 hover:text-white"
                          }`}
                        >
                          {sub.label}
                        </Link>
                      ))}
                    </div>
                  )}
                </>
              )}
            </div>

            <Link
              href="/admin/settings"
              onClick={onClose}
              title={collapsed ? "Cài đặt" : undefined}
              className={`flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition ${
                collapsed ? "justify-center" : ""
              } ${
                isActive("/admin/settings")
                  ? "bg-gradient-to-r from-[#f08ca4] to-[#f7b1c2] font-semibold text-white shadow-sm"
                  : "text-pink-100/85 hover:bg-white/10 hover:text-white"
              }`}
            >
              <Settings className="h-4 w-4 shrink-0" />
              {!collapsed && <span>Cài đặt</span>}
            </Link>
          </nav>

          <div className="mx-4 my-2 border-t border-pink-200/15" />

          <div className="px-3">
            <Link
              href="/admin/login"
              onClick={onClose}
              title={collapsed ? "Đăng xuất" : undefined}
              className={`flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm text-pink-100/85 transition hover:bg-white/10 hover:text-white ${
                collapsed ? "justify-center" : ""
              }`}
            >
              <LogOut className="h-4 w-4 shrink-0" />
              {!collapsed && <span>Đăng xuất</span>}
            </Link>
          </div>
        </div>

        {/* Hình trang trí cuối sidebar */}
        <div className="relative mt-6 overflow-hidden pt-4">
          {!collapsed && (
            <div className="flex justify-center text-pink-200/25">
              <CupcakeWatermark className="h-24 w-24" />
            </div>
          )}
          <svg viewBox="0 0 240 44" fill="none" className="block w-full" aria-hidden="true">
            <path d="M0 18C55 2 110 34 175 18C205 10 225 14 240 22V44H0V18Z" fill="#8b465a" opacity="0.55" />
            <path d="M0 28C70 14 140 42 240 24V44H0V28Z" fill="#f3b6c6" opacity="0.7" />
          </svg>
        </div>
      </aside>
    </>
  );
}
