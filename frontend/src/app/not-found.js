import Link from "next/link";

export default function NotFound() {
  return (
    <div className="mx-auto max-w-xl px-4 py-20 text-center">
      <div className="rounded-3xl border border-pink-100 bg-white p-10 shadow-sm">
        <div className="text-5xl font-extrabold text-[#e85d88]">404</div>
        <h1 className="mt-3 text-xl font-bold text-slate-900">
          Chưa có trang này ở Bước 1
        </h1>
        <p className="mt-2 text-sm text-slate-600">
          Hiện tại dự án chỉ hiển thị giao diện tĩnh Trang chủ cửa hàng và Admin Panel bằng dữ liệu mẫu.
        </p>
        <div className="mt-6 flex flex-wrap justify-center gap-3">
          <Link
            href="/"
            className="rounded-full bg-[#e85d88] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d44775]"
          >
            Về trang chủ Sweet Cake
          </Link>
          <Link
            href="/admin"
            className="rounded-full border border-pink-200 bg-pink-50 px-5 py-2.5 text-sm font-semibold text-[#be185d] transition hover:bg-pink-100"
          >
            Vào trang Admin
          </Link>
        </div>
      </div>
    </div>
  );
}
