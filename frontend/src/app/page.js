/* eslint-disable @next/next/no-img-element */
import Link from "next/link";
import {
  CakeSlice,
  ChevronDown,
  Gift,
  Headphones,
  Heart,
  LayoutGrid,
  Newspaper,
  ShieldCheck,
  Truck,
  Zap,
} from "lucide-react";
import { posts, products } from "@/data/mock";
import { formatDate } from "@/lib/format";
import HeroSlider from "@/components/shop/HeroSlider";
import ShopProductCard from "@/components/shop/ShopProductCard";

const CATEGORY_TILES = [
  { name: "Bánh Kem", slug: "banh-kem", img: "/images/cakes/chocolate.png" },
  { name: "Cupcake", slug: "banh-cupcake", img: "/images/shop/cat-cupcake.jpg" },
  { name: "Bánh Mousse", slug: "banh-mousse", img: "/images/shop/cat-mousse.jpg" },
  { name: "Bánh Cheesecake", slug: "banh-mousse", img: "/images/cakes/cheesecake.jpg" },
  { name: "Bánh Red Velvet", slug: "banh-kem", img: "/images/cakes/red-velvet.jpg" },
  { name: "Bánh Matcha", slug: "banh-mousse", img: "/images/cakes/matcha.png" },
  { name: "Bánh Quy", slug: "cookies-macaron", img: "/images/shop/cat-cookies.jpg" },
  { name: "Bánh Tart", slug: "cookies-macaron", img: "/images/shop/cat-tart.jpg" },
];

const FEATURED_CARDS = [
  { id: 1, rating: "4.9", reviews: 120, discount: 10, price: 180000, oldPrice: 200000 },
  { id: 5, rating: "4.8", reviews: 98, discount: 15, price: 170000, oldPrice: 200000 },
  { id: 2, rating: "4.8", reviews: 95, discount: 10, price: 180000, oldPrice: 200000 },
  { id: 4, rating: "4.7", reviews: 76, discount: 10, price: 160000, oldPrice: 180000 },
];

const TRUST_BADGES = [
  { icon: ShieldCheck, title: "Thanh toán an toàn", desc: "Bảo mật thông tin" },
  { icon: Truck, title: "Giao hàng nhanh", desc: "Toàn quốc" },
  { icon: Headphones, title: "Hỗ trợ 24/7", desc: "Luôn sẵn sàng" },
  { icon: Gift, title: "Nhiều ưu đãi hấp dẫn", desc: "Cho khách hàng thân thiết" },
];

export default function HomePage() {
  const featuredItems = FEATURED_CARDS.map((cfg) => ({
    ...cfg,
    product: products.find((p) => p.id === cfg.id) ?? products[0],
  }));

  const newsPosts = [
    {
      slug: posts[0]?.slug || "bi-quyet-nuong-cot-banh-red-velvet-mem-am",
      title: "Bí quyết làm bánh sponge mềm mịn",
      date: "02/12/2026",
      img: "/images/cakes/cheesecake.jpg",
    },
    {
      slug: posts[1]?.slug || "uu-dai-dac-biet-thang-12-giam-20",
      title: "Top 5 loại bánh được yêu thích nhất",
      date: "01/12/2026",
      img: "/images/cakes/strawberry-whole-clean.png",
    },
  ];

  return (
    <div className="bg-gradient-to-b from-[#fff5f7] via-[#fdeff3] to-[#fff6f8] pb-8">
      <div className="mx-auto max-w-6xl space-y-5 px-4 pt-4">
        {/* 1. Banner Slider Chính */}
        <HeroSlider />

        {/* 2. Hàng Danh mục Bánh + Xem thêm */}
        <section className="grid grid-cols-3 gap-2.5 sm:grid-cols-5 lg:grid-cols-9">
          {CATEGORY_TILES.map((cat) => (
            <Link
              key={cat.name}
              href={`/products?category=${cat.slug}`}
              className="group flex flex-col items-center justify-center rounded-2xl border border-pink-100 bg-white/95 p-2.5 text-center shadow-2xs transition hover:-translate-y-0.5 hover:border-pink-300 hover:shadow-sm"
            >
              <img
                src={cat.img}
                alt={cat.name}
                className="h-14 w-14 rounded-xl object-cover transition group-hover:scale-105"
              />
              <span className="mt-1.5 line-clamp-1 text-xs font-semibold text-[#4a1c28] group-hover:text-brand">
                {cat.name}
              </span>
            </Link>
          ))}

          <Link
            href="/products"
            className="flex flex-col items-center justify-center rounded-2xl border border-pink-200 bg-[#fde8ee] p-2.5 text-center text-[#592332] shadow-2xs transition hover:bg-pink-200/70"
          >
            <span className="flex h-12 w-12 items-center justify-center rounded-xl bg-white/80 text-[#e85d88]">
              <LayoutGrid className="h-6 w-6" />
            </span>
            <span className="mt-1.5 inline-flex items-center gap-0.5 text-xs font-semibold">
              <span>Xem thêm</span>
              <ChevronDown className="h-3 w-3" />
            </span>
          </Link>
        </section>

        {/* 3. Lưới 3 cột: Ưu đãi hấp dẫn | Sản phẩm nổi bật | Đơn hàng nhanh + Tin tức */}
        <section className="grid items-stretch gap-4 lg:grid-cols-[210px_1fr_270px]">
          {/* Cột trái: Ưu đãi hấp dẫn */}
          <aside className="flex flex-col justify-between overflow-hidden rounded-2xl border border-pink-200/80 bg-gradient-to-b from-[#fff1f5] via-[#ffe2ec] to-[#ffd4e2] p-4 text-center shadow-xs">
            <div>
              <p className="font-[var(--font-playfair)] text-2xl font-bold italic text-[#e35681]">
                Ưu đãi hấp dẫn
              </p>
              <p className="mt-2 text-lg font-bold text-[#4a1c28]">Giảm ngay</p>
              <p className="text-5xl font-extrabold leading-none text-[#e85d88]">15%</p>
              <p className="mt-2 flex items-center justify-center gap-1 text-xs font-medium text-[#6e3a48]">
                <span>cho đơn từ 300.000đ</span>
                <Heart className="h-3.5 w-3.5 text-[#e85d88]" />
              </p>
              <Link
                href="/products"
                className="mt-4 inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-[#ea5985] to-[#f27ca0] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:opacity-95"
              >
                Mua ngay →
              </Link>
            </div>

            <div className="mt-4 flex justify-center">
              <img
                src="/images/cakes/stat-cake.png"
                alt="Bánh Chocolate ưu đãi"
                className="h-32 w-32 object-contain drop-shadow-sm"
              />
            </div>
          </aside>

          {/* Cột giữa: Sản phẩm nổi bật */}
          <div className="flex flex-col justify-between rounded-2xl border border-pink-100 bg-white/95 p-4 shadow-xs">
            <div className="mb-3 flex items-center justify-between gap-2">
              <div className="flex items-center gap-2">
                <span className="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-100 text-[#e85d88]">
                  <CakeSlice className="h-4 w-4" />
                </span>
                <h2 className="text-base font-bold text-[#4a1c28]">Sản phẩm nổi bật</h2>
              </div>

              <Link
                href="/products"
                className="rounded-full border border-pink-200 bg-[#fff5f7] px-3 py-1 text-xs font-semibold text-[#e85d88] transition hover:bg-pink-100"
              >
                Xem tất cả →
              </Link>
            </div>

            <div className="grid grid-cols-2 gap-3 xl:grid-cols-4">
              {featuredItems.map((item) => (
                <ShopProductCard
                  key={item.id}
                  product={item.product}
                  rating={item.rating}
                  reviews={item.reviews}
                  overrideDiscount={item.discount}
                  overridePrice={item.price}
                  overrideOldPrice={item.oldPrice}
                />
              ))}
            </div>
          </div>

          {/* Cột phải: Đơn hàng nhanh + Tin tức nổi bật */}
          <aside className="flex flex-col gap-4">
            <Link
              href="/account"
              className="flex items-center justify-between gap-3 rounded-2xl border border-pink-100 bg-white/95 p-4 shadow-xs transition hover:border-pink-200"
            >
              <div>
                <p className="flex items-center gap-1.5 text-sm font-bold text-[#4a1c28]">
                  <Zap className="h-4 w-4 text-amber-400" />
                  <span>Đơn hàng nhanh</span>
                </p>
                <p className="mt-0.5 text-xs text-[#7b4a57]">Giao hàng toàn quốc</p>
              </div>
              <img
                src="/images/shop/truck-pink.jpg"
                alt="Giao hàng nhanh"
                className="h-14 w-16 shrink-0 rounded-xl object-cover"
              />
            </Link>

            <div className="flex flex-1 flex-col justify-between rounded-2xl border border-pink-100 bg-white/95 p-4 shadow-xs">
              <div className="mb-3 flex items-center justify-between gap-2">
                <p className="flex items-center gap-1.5 text-sm font-bold text-[#4a1c28]">
                  <Newspaper className="h-4 w-4 text-[#7b4a57]" />
                  <span>Tin tức nổi bật</span>
                </p>
                <Link href="/posts" className="text-xs font-semibold text-[#e85d88] hover:underline">
                  Xem thêm →
                </Link>
              </div>

              <div className="space-y-3">
                {newsPosts.map((n, idx) => (
                  <Link
                    key={n.title}
                    href={`/posts/${n.slug}`}
                    className="group flex items-center gap-3 rounded-xl p-1 transition hover:bg-[#fff5f7]"
                  >
                    <img
                      src={n.img}
                      alt={n.title}
                      className="h-12 w-12 shrink-0 rounded-xl border border-pink-100 object-cover"
                    />
                    <div className="min-w-0">
                      <p className="line-clamp-2 text-xs font-bold text-[#4a1c28] group-hover:text-brand">
                        {n.title}
                      </p>
                      <p className="mt-0.5 text-[11px] text-[#8d5c69]">
                        {posts[idx]?.published_at ? formatDate(posts[idx].published_at).split(",")[0] : n.date}
                      </p>
                    </div>
                  </Link>
                ))}
              </div>
            </div>
          </aside>
        </section>

        {/* 4. Thanh 4 cam kết dịch vụ phía dưới */}
        <section className="grid grid-cols-2 gap-4 rounded-2xl border border-pink-100 bg-white/90 px-6 py-4 shadow-2xs md:grid-cols-4">
          {TRUST_BADGES.map((b) => {
            const Icon = b.icon;
            return (
              <div key={b.title} className="flex items-center gap-3">
                <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-[#e85d88]">
                  <Icon className="h-5 w-5" />
                </span>
                <div>
                  <p className="text-xs font-bold text-[#4a1c28] md:text-sm">{b.title}</p>
                  <p className="text-[11px] text-[#8d5c69]">{b.desc}</p>
                </div>
              </div>
            );
          })}
        </section>
      </div>
    </div>
  );
}
