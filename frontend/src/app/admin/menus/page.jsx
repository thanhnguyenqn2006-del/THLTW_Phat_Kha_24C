import Link from "next/link";
import { menus } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Quản lý menu" };

const POSITIONS = { header: "Đầu trang", footer: "Chân trang", sidebar: "Cột bên" };

export default async function AdminMenusPage({ searchParams }) {
  const { position = "header" } = await searchParams;
  const list = menus
    .filter((m) => m.position === position)
    .sort((a, b) => a.sort_order - b.sort_order);

  return (
    <div>
      <PageHeader title="Quản lý menu" />
      <div className="mb-4 flex flex-wrap gap-2">
        {Object.entries(POSITIONS).map(([key, label]) => (
          <Link
            key={key}
            href={`/admin/menus?position=${key}`}
            className={key === position ? "btn" : "btn-outline"}
          >
            {label}
          </Link>
        ))}
      </div>

      <Table headers={["Thứ tự", "Tên", "Liên kết", "Trạng thái"]}>
        {list.map((m) => (
          <tr key={m.id}>
            <td>{m.sort_order}</td>
            <td className="font-medium">
              {m.parent_id ? "— " : ""}
              {m.name}
            </td>
            <td className="font-mono text-xs text-gray-500">{m.link}</td>
            <td>
              <StatusBadge status={m.status} />
            </td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
