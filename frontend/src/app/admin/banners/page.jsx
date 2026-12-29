import { banners } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Quản lý banner" };

export default function AdminBannersPage() {
  return (
    <div>
      <PageHeader title="Quản lý banner" />
      <Table headers={["Thứ tự", "Tiêu đề", "Vị trí", "Liên kết", "Trạng thái"]}>
        {banners.map((b) => (
          <tr key={b.id}>
            <td>{b.sort_order}</td>
            <td className="font-medium">{b.title}</td>
            <td>{b.position}</td>
            <td className="font-mono text-xs text-gray-500">{b.link}</td>
            <td>
              <StatusBadge status={b.status} />
            </td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
