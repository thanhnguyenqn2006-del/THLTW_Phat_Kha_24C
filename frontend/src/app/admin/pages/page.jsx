import Link from "next/link";
import { pages } from "@/data/mock";
import { formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Quản lý trang đơn" };

export default function AdminPagesPage() {
  return (
    <div>
      <PageHeader title="Quản lý trang đơn" />
      <Table headers={["ID", "Tiêu đề", "Đường dẫn", "Cập nhật", "Trạng thái"]}>
        {pages.map((p) => (
          <tr key={p.id}>
            <td>{p.id}</td>
            <td className="font-medium">{p.title}</td>
            <td>
              <Link href={`/pages/${p.slug}`} className="text-brand hover:underline">
                /pages/{p.slug}
              </Link>
            </td>
            <td>{formatDate(p.updated_at)}</td>
            <td>
              <StatusBadge status={p.status} />
            </td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
