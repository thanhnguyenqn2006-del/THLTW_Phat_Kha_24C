"use client";

import { useState } from "react";
import { usePathname } from "next/navigation";
import Sidebar from "./Sidebar";
import Topbar from "./Topbar";

// Khung trang quản trị Sweet Cake. Riêng /admin/login không có Sidebar và Topbar.
export default function AdminShell({ children }) {
  const pathname = usePathname();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [collapsed, setCollapsed] = useState(false);

  if (pathname === "/admin/login") {
    return (
      <main className="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#fff5f7] via-[#fdecef] to-[#fadce3] p-4 text-[#4a1c28]">
        {children}
      </main>
    );
  }

  function handleMenuToggle() {
    if (typeof window !== "undefined" && window.innerWidth >= 768) {
      setCollapsed((v) => !v);
    } else {
      setMobileOpen((v) => !v);
    }
  }

  return (
    <div className="flex min-h-screen bg-gradient-to-br from-[#fff6f8] via-[#fdecf0] to-[#fae1e7] text-[#4a1c28]">
      <Sidebar
        mobileOpen={mobileOpen}
        collapsed={collapsed}
        onClose={() => setMobileOpen(false)}
      />
      <div className="relative flex min-w-0 flex-1 flex-col overflow-x-hidden">
        <div
          aria-hidden="true"
          className="pointer-events-none absolute top-14 right-10 h-52 w-52 rounded-full bg-pink-300/15 blur-3xl"
        />
        <Topbar onMenuClick={handleMenuToggle} />
        <main className="relative z-10 flex-1 p-4 md:p-6">{children}</main>
      </div>
    </div>
  );
}
