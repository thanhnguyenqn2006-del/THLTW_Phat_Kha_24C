import { Coins, ShoppingCart, Users } from "lucide-react";

const TONES = {
  pink: {
    card: "border-rose-200/80 bg-gradient-to-br from-white to-[#fff2f6]",
    iconBox: "bg-rose-100 text-rose-500",
    wave: "#fad8e3",
  },
  amber: {
    card: "border-amber-200/80 bg-gradient-to-br from-white to-[#fff7ea]",
    iconBox: "bg-amber-100 text-amber-500",
    wave: "#fde8c7",
  },
  purple: {
    card: "border-purple-200/80 bg-gradient-to-br from-white to-[#f7f0ff]",
    iconBox: "bg-purple-100 text-purple-600",
    wave: "#ecdcff",
  },
  mint: {
    card: "border-emerald-200/80 bg-gradient-to-br from-white to-[#effaf4]",
    iconBox: "bg-emerald-100 text-emerald-700",
    wave: "#d8f3e4",
  },
};

const ICONS = {
  orders: ShoppingCart,
  revenue: Coins,
  customers: Users,
};

export default function StatCard({ label, value, trend, hint, tone = "pink", iconKey = "orders" }) {
  const palette = TONES[tone] ?? TONES.pink;
  const Icon = ICONS[iconKey] ?? ShoppingCart;

  return (
    <div className={`relative overflow-hidden rounded-2xl border p-4 shadow-xs ${palette.card}`}>
      <svg
        viewBox="0 0 260 40"
        preserveAspectRatio="none"
        className="pointer-events-none absolute right-0 bottom-0 left-0 h-9 w-full"
        aria-hidden="true"
      >
        <path d="M0 24C65 6 140 36 260 12V40H0V24Z" fill={palette.wave} opacity="0.8" />
      </svg>

      <div className="relative z-10 flex items-start gap-3">
        <div className={`flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-2xl ${palette.iconBox}`}>
          {iconKey === "sold" ? (
            <>
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img
                src="/images/cakes/stat-cake.png"
                alt={label}
                className="h-11 w-11 object-cover"
              />
            </>
          ) : (
            <Icon className="h-5 w-5" />
          )}
        </div>
        <div className="min-w-0">
          <p className="text-xs font-medium text-[#7b4a57]">{label}</p>
          <p className="mt-0.5 text-lg font-bold tracking-tight text-[#4a1c28] xl:text-[22px]">{value}</p>
          {(trend || hint) && (
            <p className="mt-1 text-[11px] font-medium text-emerald-700 xl:text-xs">
              {trend ? `↑ ${trend}` : hint}
            </p>
          )}
        </div>
      </div>
    </div>
  );
}
