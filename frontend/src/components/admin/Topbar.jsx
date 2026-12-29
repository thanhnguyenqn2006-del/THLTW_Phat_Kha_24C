"use client";

import Link from "next/link";
import { Bell, ChevronDown, Menu, Search, User } from "lucide-react";
import { dashboardSummary } from "@/data/mock";

export default function Topbar({ onMenuClick }) {
  return (
    <header className="relative z-20 flex h-16 items-center justify-between gap-3 border-b border-pink-100/80 bg-white px-4 md:px-6">
      <div className="flex flex-1 items-center gap-3">
        <button
          type="button"
          onClick={onMenuClick}
          className="flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl text-[#592332] transition hover:bg-pink-50"
          aria-label="Mở menu quản trị"
        >
          <Menu className="h-5 w-5" />
        </button>

        <form action="/admin/products" className="relative flex w-full max-w-sm items-center">
          <Search className="pointer-events-none absolute left-3.5 h-4 w-4 text-[#9d6d7b]" />
          <input
            name="q"
            placeholder="Tìm kiếm..."
            className="w-full rounded-full border border-pink-100 bg-[#fdf4f6] py-2 pr-10 pl-10 text-sm text-[#4a1c28] placeholder-[#a97d8a] outline-none transition focus:border-brand focus:bg-white"
          />
          <button
            type="submit"
            aria-label="Tìm kiếm"
            className="absolute right-3 cursor-pointer text-[#9d6d7b] hover:text-brand"
          >
            <Search className="h-4 w-4" />
          </button>
        </form>
      </div>

      <div className="flex items-center gap-3">
        <Link
          href="/admin/contacts"
          title="Thông báo & Liên hệ mới"
          className="relative flex h-9 w-9 items-center justify-center rounded-full bg-white text-[#592332] ring-1 ring-pink-100 transition hover:bg-pink-50"
        >
          <Bell className="h-4 w-4" />
          <span className="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#e85d88] px-1 text-[10px] font-bold text-white">
            {dashboardSummary.unreadNotifications}
          </span>
        </Link>

        <Link
          href="/admin/settings"
          className="flex items-center gap-2.5 rounded-full py-1 pr-2 pl-1 transition hover:bg-pink-50/70"
        >
          <span className="flex h-9 w-9 items-center justify-center rounded-full bg-[#e7bec9] text-[#592332] ring-2 ring-pink-100">
            <User className="h-4 w-4" />
          </span>
          <span className="hidden text-left leading-tight sm:block">
            <span className="block text-sm font-semibold text-[#4a1c28]">
              {dashboardSummary.adminName}
            </span>
            <span className="block text-[11px] text-[#8d5c69]">
              {dashboardSummary.adminRole}
            </span>
          </span>
          <ChevronDown className="hidden h-3.5 w-3.5 text-[#8d5c69] sm:block" />
        </Link>
      </div>
    </header>
  );
}
