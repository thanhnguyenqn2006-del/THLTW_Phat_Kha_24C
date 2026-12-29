/* eslint-disable @next/next/no-img-element */
import Link from "next/link";
import {
  BarChart3,
  CakeSlice,
  Calendar,
  ChevronDown,
  ClipboardList,
  FolderOpen,
  Heart,
  Settings,
  ShoppingBag,
  Trophy,
  Zap,
} from "lucide-react";
import { dashboardSummary, orders, products } from "@/data/mock";
import { formatDate, formatPrice } from "@/lib/format";
import StatCard from "@/components/admin/StatCard";
import StatusBadge from "@/components/admin/StatusBadge";
import RevenueChart from "@/components/admin/RevenueChart";
import OrderRatioDonut from "@/components/admin/OrderRatioDonut";

export const metadata = { title: "Tổng quan" };

const quickActions = [
  { href: "/admin/products", label: "Danh sách sản phẩm", icon: CakeSlice },
  { href: "/admin/orders", label: "Quản lý đơn hàng", icon: ShoppingBag },
  { href: "/admin/categories", label: "Danh mục bánh", icon: FolderOpen },
  { href: "/admin/stock", label: "Xem báo cáo", icon: BarChart3 },
  { href: "/admin/settings", label: "Cài đặt cửa hàng", icon: Settings },
];

const orderThumbs = [
  "/images/cakes/cheesecake.jpg",
  "/images/cakes/red-velvet.jpg",
  "/images/cakes/order-cake.png",
  "/images/cakes/chocolate.png",
  "/images/cakes/matcha.png",
];

export default function AdminHomePage() {
  const recentOrders = [...orders].sort((a, b) => b.id - a.id).slice(0, 5);
  const topProducts = [...products]
    .sort((a, b) => (b.sold_count ?? 0) - (a.sold_count ?? 0))
    .slice(0, 5);
  const maxSold = topProducts[0]?.sold_count || 1;

  return (
    <div className="space-y-5">
      {/* Khối Header chào mừng + 4 thẻ thống kê với bánh & trái tim tràn viền giống ảnh mẫu */}
      <section className="relative -mx-4 -mt-4 overflow-hidden bg-gradient-to-br from-[#fff5f7] via-[#fde9ef] to-[#fad7e2] px-4 pt-5 pb-5 md:-mx-6 md:-mt-6 md:px-6 md:pt-6">
        {/* Nền trang trí chìm phía sau chữ & thẻ (z-0), tràn sát viền trên và phải */}
        <div className="pointer-events-none absolute inset-0 z-0 overflow-hidden select-none" aria-hidden="true">
          {/* Vệt sáng chéo pastel */}
          <div className="absolute -top-20 right-36 h-64 w-56 rotate-12 bg-white/35 blur-2xl" />

          {/* Các trái tim hồng tràn viền trên & quanh bánh */}
          <Heart className="absolute -top-2 left-[48%] h-8 w-8 -rotate-12 text-rose-300/35" />
          <Heart className="absolute -top-1 right-[36%] h-6 w-6 -rotate-12 fill-[#f9a8be] text-[#d85c7e]" />
          <Heart className="absolute top-14 right-[39%] h-7 w-7 rotate-12 fill-[#fde0e8]/70 text-[#d85c7e]" />
          <Heart className="absolute top-7 right-[15%] h-5 w-5 rotate-12 fill-[#f9a8be] text-[#d85c7e]" />
          <Heart className="absolute -top-2 right-12 h-9 w-9 rotate-12 text-rose-300/40" />
          <Heart className="hidden md:block md:absolute md:bottom-28 md:right-6 h-7 w-7 -rotate-6 text-rose-300/55" />

          {/* Lát bánh dâu tây nét HD chìm phía trên phải, tách khỏi nút Thời gian */}
          <img
            src="/images/cakes/hero-slice-clean.png"
            alt=""
            className="hidden h-44 w-auto object-contain md:block md:absolute md:-top-5 md:right-8 lg:h-48 lg:right-[26%]"
          />

          {/* Bánh kem dâu nguyên ổ tràn mép phải/dưới và chìm sau thẻ 4 */}
          <img
            src="/images/cakes/strawberry-whole-clean.png"
            alt=""
            className="hidden h-40 w-40 object-contain md:block md:absolute md:-right-6 md:-bottom-7 lg:h-44 lg:w-44"
          />
        </div>

        {/* Hàng chào mừng (z-10 nổi trên nền bánh) */}
        <div className="relative z-10 mb-5 flex flex-wrap items-center justify-between gap-3">
          <div>
            <h1 className="text-2xl font-bold text-[#4a1c28] md:text-[26px]">
              Chào mừng trở lại, {dashboardSummary.adminName}!
            </h1>
            <p className="mt-0.5 flex items-center gap-1.5 text-sm text-[#7b4a57]">
              <span>Chúc bạn có một ngày làm việc hiệu quả</span>
              <Heart className="h-4 w-4 fill-rose-400 text-rose-500" />
            </p>
          </div>

          <Link
            href="/admin/orders"
            className="inline-flex items-center gap-2 rounded-full border border-pink-200/90 bg-white/95 px-4 py-2 text-xs font-semibold text-[#592332] shadow-xs transition hover:bg-white"
          >
            <Calendar className="h-4 w-4 text-brand" />
            <span>Thời gian: {dashboardSummary.dateRange}</span>
            <ChevronDown className="h-3.5 w-3.5 text-[#8d5c69]" />
          </Link>
        </div>

        {/* 4 thẻ thống kê nằm lớp trên (z-10) để bánh chìm phía sau */}
        <div className="relative z-10 grid gap-3.5 sm:grid-cols-2 lg:grid-cols-4 md:pr-16 lg:pr-24">
          {dashboardSummary.stats.map((st) => (
            <StatCard
              key={st.key}
              iconKey={st.key}
              label={st.label}
              value={st.value}
              trend={st.trend}
              tone={st.tone}
            />
          ))}
        </div>
      </section>

      {/* Hàng biểu đồ + Tỷ lệ đơn + Thao tác nhanh */}
      <div className="grid gap-4 lg:grid-cols-[1.55fr_1.15fr_0.85fr]">
        <RevenueChart seriesMap={dashboardSummary.revenueSeries} />
        <OrderRatioDonut totalLabel="1.248" items={dashboardSummary.orderBreakdown} />

        <section className="rounded-2xl border border-pink-100 bg-white/95 p-5 shadow-xs">
          <div className="mb-3 flex items-center gap-2">
            <span className="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-amber-500">
              <Zap className="h-4 w-4" />
            </span>
            <h2 className="text-base font-bold text-[#4a1c28]">Thao tác nhanh</h2>
          </div>

          <div className="space-y-2.5">
            {quickActions.map((act) => {
              const Icon = act.icon;
              return (
                <Link
                  key={act.href}
                  href={act.href}
                  className="flex items-center gap-3 rounded-xl border border-pink-100 bg-[#fff5f7] px-3.5 py-2.5 text-sm font-medium text-[#592332] transition hover:border-pink-300 hover:bg-pink-100/70"
                >
                  <span className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-brand shadow-2xs">
                    <Icon className="h-4 w-4" />
                  </span>
                  <span>{act.label}</span>
                </Link>
              );
            })}
          </div>
        </section>
      </div>

      {/* Hàng cuối: Đơn hàng gần đây + Top sản phẩm + Ưu đãi đặc biệt */}
      <div className="grid gap-4 lg:grid-cols-[1.55fr_1.1fr_0.72fr]">
        {/* Đơn hàng gần đây */}
        <section className="rounded-2xl border border-pink-100 bg-white/95 p-5 shadow-xs">
          <div className="mb-3 flex items-center justify-between gap-2">
            <div className="flex items-center gap-2">
              <span className="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-100 text-rose-500">
                <ClipboardList className="h-4 w-4" />
              </span>
              <h2 className="text-base font-bold text-[#4a1c28]">Đơn hàng gần đây</h2>
            </div>
            <Link
              href="/admin/orders"
              className="rounded-full border border-pink-200 bg-[#fff5f7] px-3 py-1 text-xs font-semibold text-brand transition hover:bg-pink-100"
            >
              Xem tất cả →
            </Link>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full text-sm">
              <thead className="text-left text-xs text-[#8d5c69]">
                <tr className="border-b border-pink-100">
                  <th className="py-2.5 pr-3 font-semibold">#Đơn hàng</th>
                  <th className="py-2.5 pr-3 font-semibold">Khách hàng</th>
                  <th className="py-2.5 pr-3 font-semibold">Tổng tiền</th>
                  <th className="py-2.5 pr-3 font-semibold">Trạng thái</th>
                  <th className="py-2.5 font-semibold">Thời gian</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-pink-100/70">
                {recentOrders.map((o, idx) => (
                  <tr key={o.id} className="transition hover:bg-[#fff8fa]">
                    <td className="py-2.5 pr-3 font-semibold text-[#4a1c28]">
                      <Link
                        href={`/admin/orders/${o.id}`}
                        className="inline-flex items-center gap-2 hover:text-brand"
                      >
                        <img
                          src={orderThumbs[idx % orderThumbs.length]}
                          alt={o.order_code}
                          className="h-7 w-7 shrink-0 rounded-lg border border-pink-100 object-cover"
                        />
                        <span>{o.order_code}</span>
                      </Link>
                    </td>
                    <td className="py-2.5 pr-3 whitespace-nowrap text-[#592332]">{o.receiver_name}</td>
                    <td className="py-2.5 pr-3 font-semibold whitespace-nowrap text-[#4a1c28]">
                      {formatPrice(o.total)}
                    </td>
                    <td className="py-2.5 pr-3">
                      <StatusBadge status={o.status} type="order" />
                    </td>
                    <td className="py-2.5 text-xs whitespace-nowrap text-[#8d5c69]">
                      {formatDate(o.created_at)}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </section>

        {/* Top sản phẩm bán chạy */}
        <section className="rounded-2xl border border-pink-100 bg-white/95 p-5 shadow-xs">
          <div className="mb-4 flex items-center justify-between gap-2">
            <div className="flex items-center gap-2">
              <span className="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-amber-500">
                <Trophy className="h-4 w-4" />
              </span>
              <h2 className="text-base font-bold text-[#4a1c28]">Top sản phẩm bán chạy</h2>
            </div>
            <Link
              href="/admin/products"
              className="rounded-full border border-pink-200 bg-[#fff5f7] px-3 py-1 text-xs font-semibold text-brand transition hover:bg-pink-100"
            >
              Xem thêm →
            </Link>
          </div>

          <div className="space-y-3.5">
            {topProducts.map((p, idx) => {
              const pct = Math.round(((p.sold_count ?? 0) / maxSold) * 100);
              return (
                <div
                  key={p.id}
                  className="flex items-center gap-3 rounded-xl p-1"
                >
                  <span className="w-4 text-sm font-bold text-[#7b4a57]">{idx + 1}.</span>
                  <img
                    src={p.thumbnail || "/images/cakes/hero-slice.png"}
                    alt={p.name}
                    className="h-9 w-9 shrink-0 rounded-xl border border-pink-100 object-cover"
                  />
                  <div className="min-w-0 flex-1">
                    <div className="flex items-baseline justify-between gap-2">
                      <p className="truncate text-sm font-semibold text-[#4a1c28]">{p.name}</p>
                      <span className="shrink-0 text-xs font-medium text-[#7b4a57]">
                        {new Intl.NumberFormat("vi-VN").format(p.sold_count ?? 0)} lượt bán
                      </span>
                    </div>
                    <div className="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-pink-100">
                      <div
                        className="h-full rounded-full bg-gradient-to-r from-[#ea5985] to-[#f49ab4]"
                        style={{ width: `${pct}%` }}
                      />
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        </section>

        {/* Thẻ ưu đãi đặc biệt */}
        <section className="relative flex flex-col justify-between overflow-hidden rounded-2xl border border-pink-200/80 bg-gradient-to-b from-[#fff8fa] via-[#ffeaf0] to-[#ffd5e2] p-5 shadow-xs">
          <div>
            <h2 className="text-lg font-bold text-[#592332]">Ưu đãi đặc biệt</h2>
            <p className="mt-1.5 text-xl font-bold leading-snug text-[#e85d88]">
              Giảm ngay <span className="text-3xl font-extrabold text-[#e11d48]">20%</span>
            </p>
            <p className="mt-0.5 text-xs font-medium text-[#7b4a57]">cho đơn hàng từ 500k</p>
            <Link
              href="/admin/promotions"
              className="mt-3.5 inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-[#e85d88] to-[#f27ca0] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:opacity-95"
            >
              Xem khuyến mãi →
            </Link>
          </div>

          <div className="mt-3 flex justify-end">
            <img
              src="/images/cakes/strawberry-whole-clean.png"
              alt="Bánh kem dâu tây Sweet Cake"
              className="h-32 w-32 object-contain"
            />
          </div>
        </section>
      </div>
    </div>
  );
}
