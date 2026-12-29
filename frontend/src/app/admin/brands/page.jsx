import { brands, products } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Quản lý thương hiệu" };

export default function AdminBrandsPage() {
  const countProducts = (id) => products.filter((p) => p.brand_id === id).length;

  return (
    <div>
      <PageHeader title="Quản lý thương hiệu" />
      <Table headers={["ID", "Tên thương hiệu", "Slug", "Số sản phẩm", "Trạng thái"]}>
        {brands.map((b) => (
          <tr key={b.id}>
            <td>{b.id}</td>
            <td className="font-medium">{b.name}</td>
            <td className="font-mono text-xs text-gray-500">{b.slug}</td>
            <td>{countProducts(b.id)}</td>
            <td>
              <StatusBadge status={b.status} />
            </td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
