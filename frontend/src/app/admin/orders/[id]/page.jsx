import Link from "next/link";
import { notFound } from "next/navigation";
import { orders, getOrderItems } from "@/data/mock";
import { formatPrice, formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Chi tiết đơn hàng" };

export default async function AdminOrderDetailPage({ params }) {
  const { id } = await params;
  const order = orders.find((o) => o.id === Number(id));
  if (!order) notFound();

  const items = getOrderItems(order.id);

  return (
    <div className="space-y-6">
      <PageHeader title={`Đơn hàng ${order.order_code}`} />

      <div className="grid gap-6 lg:grid-cols-[1fr_320px]">
        <section className="space-y-4">
          <Table headers={["Sản phẩm", "Đơn giá", "SL", "Thành tiền"]}>
            {items.map((i) => (
              <tr key={i.id}>
                <td className="font-medium">{i.product_name}</td>
                <td>{formatPrice(i.price)}</td>
                <td>{i.quantity}</td>
                <td>{formatPrice(i.subtotal)}</td>
              </tr>
            ))}
          </Table>
          <p className="text-right text-lg">
            Tổng cộng: <b className="text-accent">{formatPrice(order.total)}</b>
          </p>
        </section>

        <aside className="space-y-4">
          <div className="space-y-1.5 rounded-lg border bg-white p-4 text-sm shadow-xs">
            <p className="font-semibold text-gray-900">Thông tin người nhận</p>
            <p>
              {order.receiver_name} – {order.receiver_phone}
            </p>
            {order.receiver_address && <p className="text-gray-600">{order.receiver_address}</p>}
            <p>Ngày đặt: {formatDate(order.created_at)}</p>
            <p>
              Thanh toán: <span className="uppercase">{order.payment_method}</span> (
              {order.payment_status === "paid" ? "Đã thanh toán" : "Chưa thanh toán"})
            </p>
            <p className="pt-1">
              Trạng thái: <StatusBadge status={order.status} type="order" />
            </p>
          </div>

          <div className="rounded-2xl border border-pink-100 bg-white px-4 py-3 text-xs text-[#8d5b68] shadow-xs">
            Chế độ chỉ xem giao diện — không thực hiện thao tác cập nhật trạng thái ở Bước 1.
          </div>

          <Link href="/admin/orders" className="btn-outline w-full">
            ← Danh sách đơn hàng
          </Link>
        </aside>
      </div>
    </div>
  );
}
