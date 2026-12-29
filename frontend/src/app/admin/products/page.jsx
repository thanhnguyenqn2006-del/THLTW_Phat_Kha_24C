/* eslint-disable @next/next/no-img-element */
import { products, getCategoryName, getBrandName } from "@/data/mock";
import { paginate } from "@/lib/paginate";
import { formatPrice } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import Pagination from "@/components/ui/Pagination";

export const metadata = { title: "Quản lý sản phẩm" };

export default async function AdminProductsPage({ searchParams }) {
  const { q = "", page, per_page = "5" } = await searchParams;
  const perPage = [5, 10, 20].includes(Number(per_page)) ? Number(per_page) : 5;
  const filtered = products.filter((p) =>
    `${p.name} ${p.sku}`.toLowerCase().includes(q.toLowerCase())
  );
  const { data, meta } = paginate(filtered, page, perPage);

  return (
    <div>
      <PageHeader title="Quản lý sản phẩm" />
      <SearchForm action="/admin/products" defaultValue={q} placeholder="Tên hoặc SKU...">
        <select name="per_page" defaultValue={String(perPage)} className="input max-w-36">
          <option value="5">5 dòng / trang</option>
          <option value="10">10 dòng / trang</option>
          <option value="20">20 dòng / trang</option>
        </select>
      </SearchForm>

      <Table headers={["ID", "SKU", "Tên sản phẩm", "Danh mục", "Thương hiệu", "Giá", "Tồn", "Trạng thái"]}>
        {data.map((p) => (
          <tr key={p.id}>
            <td>{p.id}</td>
            <td className="font-mono text-xs">{p.sku}</td>
            <td className="font-medium">
              <div className="flex items-center gap-2.5">
                <img
                  src={p.thumbnail || "/images/cakes/hero-slice.png"}
                  alt={p.name}
                  className="h-9 w-9 shrink-0 rounded-xl border border-pink-100 object-cover"
                />
                <span>{p.name}</span>
              </div>
            </td>
            <td>{getCategoryName(p.category_id)}</td>
            <td>{getBrandName(p.brand_id)}</td>
            <td className="whitespace-nowrap">{formatPrice(p.sale_price ?? p.price)}</td>
            <td>{p.quantity}</td>
            <td>
              <StatusBadge status={p.status} />
            </td>
          </tr>
        ))}
      </Table>

      <p className="mt-3 text-sm text-[#7b4a57]">Tổng: {meta.total} sản phẩm</p>
      <Pagination meta={meta} basePath="/admin/products" query={{ q, per_page: perPage }} />
    </div>
  );
}
