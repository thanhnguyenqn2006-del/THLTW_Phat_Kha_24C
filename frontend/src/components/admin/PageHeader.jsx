import Link from "next/link";

// Tiêu đề trang quản trị + nút hành động (nếu có)
export default function PageHeader({ title, subtitle, actionHref, actionLabel }) {
  return (
    <div className="mb-6 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h1 className="text-2xl font-bold text-[#4a1c28]">{title}</h1>
        {subtitle && <p className="mt-0.5 text-sm text-[#8d5c69]">{subtitle}</p>}
      </div>
      {actionHref && (
        <Link href={actionHref} className="btn">
          {actionLabel}
        </Link>
      )}
    </div>
  );
}
