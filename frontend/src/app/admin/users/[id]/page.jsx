import Link from "next/link";
import { notFound } from "next/navigation";
import { members, orders } from "@/data/mock";
import { formatDate, formatPrice } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Chi tiết thành viên" };

export default async function AdminUserDetailPage({ params }) {
  const { id } = await params;
  const member = members.find((m) => m.id === Number(id));
  if (!member) notFound();

  const memberOrders = orders.filter((o) => o.member_id === member.id);

  return (
    <div className="space-y-6">
      <PageHeader title={`Thành viên: ${member.full_name}`} />

      <div className="grid gap-6 lg:grid-cols-[320px_1fr]">
        <section className="h-fit space-y-2 rounded-lg border bg-white p-5 text-sm shadow-xs">
          <h2 className="font-semibold text-gray-900">Thông tin tài khoản</h2>
          <p>
            <span className="text-gray-500">Họ tên:</span> <b>{member.full_name}</b>
          </p>
          <p>
            <span className="text-gray-500">Email:</span> {member.email}
          </p>
          <p>
            <span className="text-gray-500">Điện thoại:</span> {member.phone}
          </p>
          <p>
            <span className="text-gray-500">Ngày đăng ký:</span> {formatDate(member.created_at)}
          </p>
          <p>
            <span className="text-gray-500">Trạng thái:</span>{" "}
            <span
              className={`inline-block rounded-full px-2 py-0.5 text-xs font-medium ${
                member.status === 1 ? "bg-green-100 text-green-700" : "bg-red-100 text-red-700"
              }`}
            >
              {member.status === 1 ? "Hoạt động" : "Bị khóa"}
            </span>
          </p>
          <div className="pt-3">
            <Link href="/admin/users" className="btn-outline w-full">
              ← Danh sách thành viên
            </Link>
          </div>
        </section>

        <section className="space-y-3">
          <h2 className="text-lg font-semibold text-gray-900">
            Lịch sử đơn hàng ({memberOrders.length})
          </h2>
          {memberOrders.length === 0 ? (
            <p className="rounded-lg border bg-white p-6 text-center text-sm text-gray-500">
              Thành viên này chưa có đơn hàng nào.
            </p>
          ) : (
            <Table headers={["Mã đơn", "Tổng tiền", "Thanh toán", "Ngày đặt", "Trạng thái", "Thao tác"]}>
              {memberOrders.map((o) => (
                <tr key={o.id}>
                  <td className="font-medium">{o.order_code}</td>
                  <td>{formatPrice(o.total)}</td>
                  <td className="uppercase">{o.payment_method}</td>
                  <td>{formatDate(o.created_at)}</td>
                  <td>
                    <StatusBadge status={o.status} type="order" />
                  </td>
                  <td>
                    <Link href={`/admin/orders/${o.id}`} className="text-brand hover:underline">
                      Chi tiết
                    </Link>
                  </td>
                </tr>
              ))}
            </Table>
          )}
        </section>
      </div>
    </div>
  );
}
