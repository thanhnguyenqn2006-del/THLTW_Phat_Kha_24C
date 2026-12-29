import { Be_Vietnam_Pro, Geist, Geist_Mono, Playfair_Display } from "next/font/google";
import AppShell from "@/components/AppShell";
import "./globals.css";

const beVietnam = Be_Vietnam_Pro({
  subsets: ["latin", "vietnamese"],
  weight: ["400", "500", "600", "700"],
  variable: "--font-be-vietnam",
});

const playfair = Playfair_Display({
  subsets: ["latin", "vietnamese"],
  weight: ["600", "700"],
  style: ["normal", "italic"],
  variable: "--font-playfair",
});

const geistSans = Geist({
  variable: "--font-geist-sans",
  subsets: ["latin"],
});

const geistMono = Geist_Mono({
  variable: "--font-geist-mono",
  subsets: ["latin"],
});

export const metadata = {
  title: {
    default: "Sweet Cake - Tiệm bánh ngọt & bánh kem tươi mỗi ngày",
    template: "%s | Sweet Cake",
  },
  description: "Hệ thống bán hàng bánh kem, bánh mousse, cupcake và macaron.",
};

export default function RootLayout({ children }) {
  return (
    <html
      lang="vi"
      className={`${beVietnam.variable} ${playfair.variable} ${geistSans.variable} ${geistMono.variable}`}
    >
      <body>
        <AppShell>{children}</AppShell>
      </body>
    </html>
  );
}
