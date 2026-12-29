"use client";

import { useEffect, useRef } from "react";
import Chart from "chart.js/auto";
import { PieChart } from "lucide-react";

export default function OrderRatioDonut({ totalLabel = "1.248", items }) {
  const canvasRef = useRef(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return undefined;

    const chart = new Chart(canvas.getContext("2d"), {
      type: "doughnut",
      data: {
        labels: items.map((i) => i.name),
        datasets: [
          {
            data: items.map((i) => i.percent),
            backgroundColor: items.map((i) => i.color),
            borderWidth: 2,
            borderColor: "#ffffff",
            hoverOffset: 4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: "66%",
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: "#592332",
            padding: 9,
            cornerRadius: 8,
            callbacks: {
              label: (ctxItem) => ` ${ctxItem.label}: ${ctxItem.parsed}%`,
            },
          },
        },
      },
    });

    return () => chart.destroy();
  }, [items]);

  return (
    <section className="flex flex-col justify-between rounded-2xl border border-pink-100 bg-white/95 p-5 shadow-xs">
      <div className="mb-3 flex items-center gap-2">
        <span className="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-100 text-rose-500">
          <PieChart className="h-4 w-4" />
        </span>
        <h2 className="text-base font-bold text-[#4a1c28]">Tỷ lệ đơn hàng</h2>
      </div>

      <div className="flex flex-wrap items-center justify-center gap-4 py-2 sm:flex-nowrap">
        <div className="relative h-36 w-36 shrink-0">
          <canvas ref={canvasRef} aria-label="Biểu đồ tỷ lệ đơn hàng" />
          <div className="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
            <span className="text-lg font-bold text-[#4a1c28]">{totalLabel}</span>
            <span className="text-[11px] font-medium text-[#8d5c69]">Đơn hàng</span>
          </div>
        </div>

        <ul className="w-full space-y-2.5 text-sm">
          {items.map((item) => (
            <li key={item.name} className="flex items-center justify-between gap-2">
              <span className="flex items-center gap-2 text-[#592332]">
                <span
                  className="h-2.5 w-2.5 shrink-0 rounded-full"
                  style={{ backgroundColor: item.color }}
                />
                <span>{item.name}</span>
              </span>
              <span className="font-semibold text-[#4a1c28]">{item.percent}%</span>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
