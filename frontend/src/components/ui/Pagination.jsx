import Link from "next/link";

// meta: { current_page, last_page } — query: các tham số lọc hiện tại cần giữ lại
export default function Pagination({ meta, basePath, query = {} }) {
  const { current_page, last_page } = meta;
  if (last_page <= 1) return null;

  const hrefFor = (page) => {
    const params = new URLSearchParams();
    Object.entries(query).forEach(([k, v]) => {
      if (v !== undefined && v !== null && v !== "") {
        params.set(k, String(v));
      }
    });
    params.set("page", String(page));
    return `${basePath}?${params.toString()}`;
  };

  const pages = Array.from({ length: last_page }, (_, i) => i + 1);
  const base = "rounded-xl border border-pink-200 px-3 py-1.5 text-sm transition";

  return (
    <nav className="mt-6 flex justify-center gap-1" aria-label="Phân trang">
      {current_page > 1 && (
        <Link href={hrefFor(current_page - 1)} className={`${base} bg-white hover:bg-pink-50`}>
          «
        </Link>
      )}
      {pages.map((p) => (
        <Link
          key={p}
          href={hrefFor(p)}
          className={`${base} ${
            p === current_page ? "border-brand bg-brand text-white" : "bg-white hover:bg-pink-50"
          }`}
        >
          {p}
        </Link>
      ))}
      {current_page < last_page && (
        <Link href={hrefFor(current_page + 1)} className={`${base} bg-white hover:bg-pink-50`}>
          »
        </Link>
      )}
    </nav>
  );
}
