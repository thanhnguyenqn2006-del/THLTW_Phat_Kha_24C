"use client";

import { useEffect, useRef, useState } from "react";
import Chart from "chart.js/auto";
import { BarChart2 } from "lucide-react";

export default function RevenueChart({ seriesMap }) {
  const keys = Object.keys(seriesMap);
  const [activeKey, setActiveKey] = useState(keys[0]);
  const current = seriesMap[activeKey] ?? seriesMap["7d"];
  const canvasRef = useRef(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return undefined;

    const ctx = canvas.getContext("2d");
    const gradient = ctx.createLinearGradient(0, 0, 0, 210);
    gradient.addColorStop(0, "rgba(232, 93, 136, 0.28)");
    gradient.addColorStop(1, "rgba(232, 93, 136, 0.02)");

    const chart = new Chart(ctx, {
      type: "line",
      data: {
        labels: current.points.map((p) => p.label),
        datasets: [
          {
            label: "Doanh thu (triệu đ)",
            data: current.points.map((p) => p.value),
            borderColor: "#e85d88",
            backgroundColor: gradient,
            fill: true,
            tension: 0.4,
            borderWidth: 2.8,
            pointRadius: 4,
            pointHoverRadius: 6,
            pointBackgroundColor: "#ffffff",
            pointBorderColor: "#e85d88",
            pointBorderWidth: 2.5,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: "#592332",
            titleColor: "#fdecf0",
            bodyColor: "#ffffff",
            padding: 10,
            cornerRadius: 8,
            callbacks: {
              label: (ctxItem) => ` ${ctxItem.parsed.y}tr`,
            },
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            suggestedMax: 50,
            ticks: {
              stepSize: 10,
              color: "#8d5c69",
              font: { size: 11 },
              callback: (v) => `${v}tr`,
            },
            grid: { color: "#f7dfe6" },
            border: { display: false },
          },
          x: {
            ticks: {
              color: "#7b4a57",
              font: { size: 11, weight: "500" },
            },
            grid: { display: false },
            border: { display: false },
          },
        },
      },
    });

    return () => chart.destroy();
  }, [current]);

  return (
    <section className="rounded-2xl border border-pink-100 bg-white/95 p-5 shadow-xs">
      <div className="mb-3 flex flex-wrap items-center justify-between gap-2">
        <div className="flex items-center gap-2">
          <span className="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-100 text-rose-500">
            <BarChart2 className="h-4 w-4" />
          </span>
          <h2 className="text-base font-bold text-[#4a1c28]">Thống kê doanh thu</h2>
        </div>

        <div className="flex flex-wrap items-center gap-1 rounded-full bg-[#fdf3f5] p-1 text-xs">
          {keys.map((k) => (
            <button
              key={k}
              type="button"
              onClick={() => setActiveKey(k)}
              className={`cursor-pointer rounded-full px-3 py-1 font-medium transition ${
                activeKey === k
                  ? "bg-gradient-to-r from-[#ee6690] to-[#f48da9] text-white shadow-xs"
                  : "text-[#7b4a57] hover:text-[#4a1c28]"
              }`}
            >
              {seriesMap[k].label}
            </button>
          ))}
        </div>
      </div>

      <div className="relative h-52 w-full">
        <span className="pointer-events-none absolute top-1 right-2 z-10 rounded-lg bg-[#592332] px-2.5 py-0.5 text-[11px] font-bold text-white shadow-xs">
          {current.highlight}
        </span>
        <canvas ref={canvasRef} aria-label="Biểu đồ doanh thu" />
      </div>
    </section>
  );
}
