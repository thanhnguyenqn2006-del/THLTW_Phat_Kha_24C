import Link from "next/link";
import { members } from "@/data/mock";
import { paginate } from "@/lib/paginate";
import { formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import Table from "@/components/admin/Table";
import Pagination from "@/components/ui/Pagination";

export const metadata = { title: "Quản lý thành viên" };

export default async function AdminUsersPage({ searchParams }) {
  const { q = "", page } = await searchParams;
  const filtered = members.filter((m) =>
    `${m.full_name} ${m.email} ${m.phone}`.toLowerCase().includes(q.toLowerCase())
  );
  const { data, meta } = paginate(filtered, page, 5);

  return (
    <div>
      <PageHeader title="Quản lý thành viên" />
      <SearchForm action="/admin/users" defaultValue={q} placeholder="Tên, email, SĐT..." />

      <Table headers={["ID", "Họ tên", "Email", "Điện thoại", "Ngày đăng ký", "Trạng thái", "Chi tiết"]}>
        {data.map((m) => (
          <tr key={m.id}>
            <td>{m.id}</td>
            <td className="font-medium">
              <Link href={`/admin/users/${m.id}`} className="hover:text-brand hover:underline">
                {m.full_name}
              </Link>
            </td>
            <td>{m.email}</td>
            <td>{m.phone}</td>
            <td>{formatDate(m.created_at)}</td>
            <td>
              <span
                className={`inline-block rounded-full px-2.5 py-0.5 text-xs font-medium ${
                  m.status === 1 ? "bg-green-100 text-green-700" : "bg-red-100 text-red-700"
                }`}
              >
                {m.status === 1 ? "Hoạt động" : "Bị khóa"}
              </span>
            </td>
            <td className="whitespace-nowrap">
              <Link href={`/admin/users/${m.id}`} className="text-brand hover:underline">
                Xem đơn hàng
              </Link>
            </td>
          </tr>
        ))}
      </Table>

      <Pagination meta={meta} basePath="/admin/users" query={{ q }} />
    </div>
  );
}
