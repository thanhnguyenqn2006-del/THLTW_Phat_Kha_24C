"use client";

import { Suspense } from "react";
import { usePathname } from "next/navigation";
import { StoreProvider } from "@/context/StoreContext";
import Footer from "@/components/Footer";
import Navbar from "@/components/Navbar";

function HeaderSlot() {
  const pathname = usePathname();
  return pathname?.startsWith("/admin") ? null : <Navbar />;
}

function FooterSlot() {
  const pathname = usePathname();
  return pathname?.startsWith("/admin") ? null : <Footer />;
}

export default function AppShell({ children }) {
  return (
    <StoreProvider>
      <Suspense fallback={null}>
        <HeaderSlot />
      </Suspense>
      <main style={{ flex: 1 }}>{children}</main>
      <Suspense fallback={null}>
        <FooterSlot />
      </Suspense>
    </StoreProvider>
  );
}
