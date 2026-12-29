/* eslint-disable @next/next/no-img-element */
"use client";

import Link from "next/link";
import { useState } from "react";
import { ShoppingCart, Star } from "lucide-react";
import { formatPrice } from "@/lib/format";

export default function ShopProductCard({ product, rating = "4.9", reviews = 120, overrideDiscount, overridePrice, overrideOldPrice }) {
  const [added, setAdded] = useState(false);

  const price = overridePrice ?? product.sale_price ?? product.price;
  const oldPrice = overrideOldPrice ?? (product.sale_price ? product.price : null);
  const discountPct =
    overrideDiscount ??
    (oldPrice && price < oldPrice ? Math.round(((oldPrice - price) / oldPrice) * 100) : 0);

  return (
    <article className="group flex flex-col overflow-hidden rounded-2xl border border-pink-100 bg-white p-2.5 shadow-2xs transition hover:-translate-y-0.5 hover:border-pink-200 hover:shadow-md">
      <Link href={`/products/${product.slug}`} className="relative block overflow-hidden rounded-xl bg-[#fff5f7]">
        <img
          src={product.thumbnail || "/images/cakes/hero-slice-clean.png"}
          alt={product.name}
          className="aspect-square w-full object-cover transition duration-300 group-hover:scale-105"
        />
        {discountPct > 0 && (
          <span className="absolute top-2 right-2 rounded-full bg-[#ea5985] px-2 py-0.5 text-[11px] font-bold text-white shadow-xs">
            -{discountPct}%
          </span>
        )}
      </Link>

      <div className="flex flex-1 flex-col pt-2.5">
        <Link
          href={`/products/${product.slug}`}
          className="line-clamp-1 text-sm font-bold text-[#4a1c28] transition group-hover:text-brand"
        >
          {product.name}
        </Link>

        <div className="mt-1 flex flex-wrap items-baseline gap-1.5">
          <span className="text-sm font-extrabold text-[#e11d48]">{formatPrice(price)}</span>
          {oldPrice && (
            <span className="text-[11px] text-gray-400 line-through">{formatPrice(oldPrice)}</span>
          )}
        </div>

        <div className="mt-auto flex items-center justify-between pt-2.5">
          <span className="inline-flex items-center gap-1 text-xs font-medium text-[#6e3a48]">
            <Star className="h-3.5 w-3.5 fill-amber-400 text-amber-400" />
            <span>{rating}</span>
            <span className="text-[#9d6d7b]">({reviews})</span>
          </span>

          <button
            type="button"
            onClick={() => {
              setAdded(true);
              setTimeout(() => setAdded(false), 1200);
            }}
            title={added ? "Đã thêm vào giỏ (Demo)" : "Thêm vào giỏ"}
            className={`flex h-7 w-9 cursor-pointer items-center justify-center rounded-lg text-white shadow-2xs transition ${
              added ? "bg-emerald-600" : "bg-[#f0769b] hover:bg-[#e85d88]"
            }`}
          >
            <ShoppingCart className="h-3.5 w-3.5" />
          </button>
        </div>
      </div>
    </article>
  );
}
