import { categories, products } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Quản lý danh mục" };

export default function AdminCategoriesPage() {
  const countProducts = (id) => products.filter((p) => p.category_id === id).length;

  return (
    <div>
      <PageHeader title="Quản lý danh mục" />
      <Table headers={["ID", "Tên danh mục", "Slug", "Số sản phẩm", "Trạng thái"]}>
        {categories.map((c) => (
          <tr key={c.id}>
            <td>{c.id}</td>
            <td className="font-medium">
              {c.parent_id ? "— " : ""}
              {c.name}
            </td>
            <td className="font-mono text-xs text-gray-500">{c.slug}</td>
            <td>{countProducts(c.id)}</td>
            <td>
              <StatusBadge status={c.status} />
            </td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
