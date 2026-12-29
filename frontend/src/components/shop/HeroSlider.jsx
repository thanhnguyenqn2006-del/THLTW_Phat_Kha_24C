/* eslint-disable @next/next/no-img-element */
"use client";

import Link from "next/link";
import { useState } from "react";
import { ChevronLeft, ChevronRight, Heart, Sparkles } from "lucide-react";

const SLIDES = [
  {
    brand: "Sweet Cake",
    title: "Bánh ngon – Trao yêu thương",
    subtitle: "Mỗi chiếc bánh là một thông điệp ngọt ngào...",
    cta: "Mua ngay →",
    href: "/products",
    image: "/images/cakes/hero-slice-clean.png",
  },
  {
    brand: "Sweet Cake",
    title: "Bánh Kem Dâu Tây – Tươi Mới Mỗi Ngày",
    subtitle: "Cốt bánh mềm mịn, kem tươi ít ngọt chuẩn vị Pháp.",
    cta: "Xem thực đơn →",
    href: "/products?category=banh-kem",
    image: "/images/cakes/strawberry-whole-clean.png",
  },
  {
    brand: "Sweet Cake",
    title: "Ưu đãi đặc biệt – Giảm 15% đơn từ 300k",
    subtitle: "Áp dụng cho bánh kem sinh nhật, mousse, cupcake và macaron.",
    cta: "Đặt bánh ngay →",
    href: "/products",
    image: "/images/cakes/red-velvet.jpg",
  },
];

export default function HeroSlider() {
  const [index, setIndex] = useState(0);
  const current = SLIDES[index];

  const prev = () => setIndex((i) => (i - 1 + SLIDES.length) % SLIDES.length);
  const next = () => setIndex((i) => (i + 1) % SLIDES.length);

  return (
    <div className="relative overflow-hidden rounded-3xl border border-pink-200/70 bg-gradient-to-r from-[#f8bfd1] via-[#fde1ea] to-[#f8c4d5] px-6 py-7 shadow-xs md:px-14 md:py-9">
      {/* Họa tiết tim & ánh sao mờ */}
      <Heart className="pointer-events-none absolute top-5 left-[44%] h-7 w-7 -rotate-12 text-rose-400/55" />
      <Sparkles className="pointer-events-none absolute top-12 left-[51%] h-5 w-5 text-white/80" />
      <Heart className="pointer-events-none absolute top-6 right-[8%] h-8 w-8 rotate-12 text-white/75" />
      <Sparkles className="pointer-events-none absolute bottom-10 left-[8%] h-5 w-5 text-rose-400/45" />

      {/* Nút điều hướng trái / phải */}
      <button
        type="button"
        onClick={prev}
        aria-label="Banner trước"
        className="absolute top-1/2 left-3 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-[#6d3748]/70 text-white transition hover:bg-[#592332]"
      >
        <ChevronLeft className="h-4 w-4" />
      </button>
      <button
        type="button"
        onClick={next}
        aria-label="Banner tiếp theo"
        className="absolute top-1/2 right-3 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full bg-[#6d3748]/70 text-white transition hover:bg-[#592332]"
      >
        <ChevronRight className="h-4 w-4" />
      </button>

      <div className="relative z-10 grid items-center gap-6 md:grid-cols-[1.2fr_0.9fr]">
        <div className="pl-2 md:pl-4">
          <p className="font-[var(--font-playfair)] text-3xl font-bold italic text-[#e35681] md:text-5xl">
            {current.brand}
          </p>
          <h1 className="mt-1 flex items-center gap-2 text-2xl font-extrabold text-[#4a1c28] md:text-3xl">
            <span>{current.title}</span>
            <Heart className="hidden h-5 w-5 text-[#e35681] sm:inline" />
          </h1>
          <p className="mt-2 text-sm text-[#6e3a48] md:text-base">{current.subtitle}</p>
          <Link
            href={current.href}
            className="mt-5 inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#e85d88] to-[#f27ca0] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-95"
          >
            {current.cta}
          </Link>
        </div>

        <div className="flex justify-center md:justify-end md:pr-6">
          <img
            src={current.image}
            alt={current.title}
            className="h-52 w-52 rounded-3xl object-contain drop-shadow-md md:h-64 md:w-64"
          />
        </div>
      </div>

      {/* Chấm chuyển slide */}
      <div className="relative z-10 mt-3 flex justify-center gap-1.5">
        {[0, 1, 2, 3, 4].map((dot) => {
          const active = dot === index;
          return (
            <button
              key={dot}
              type="button"
              onClick={() => setIndex(dot % SLIDES.length)}
              aria-label={`Slide ${dot + 1}`}
              className={`h-2 cursor-pointer rounded-full transition ${
                active ? "w-5 bg-[#e85d88]" : "w-2 bg-white/80 hover:bg-white"
              }`}
            />
          );
        })}
      </div>
    </div>
  );
}
