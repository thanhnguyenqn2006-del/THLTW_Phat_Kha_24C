import { stockReceipts } from "@/data/mock";
import { formatPrice, formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import Table from "@/components/admin/Table";

export const metadata = { title: "Kho hàng" };

export default function AdminStockPage() {
  return (
    <div>
      <PageHeader title="Lịch sử nhập / xuất kho" />
      <Table headers={["Mã phiếu", "Loại", "Nhà cung cấp / Lý do", "Tổng tiền", "Người lập", "Ngày lập"]}>
        {stockReceipts.map((r) => (
          <tr key={r.id}>
            <td className="font-mono font-semibold">{r.code}</td>
            <td>
              <span
                className={`inline-block rounded-full px-2.5 py-0.5 text-xs font-medium ${
                  r.type === "in" ? "bg-green-100 text-green-700" : "bg-yellow-100 text-yellow-700"
                }`}
              >
                {r.type === "in" ? "Phiếu nhập" : "Phiếu xuất"}
              </span>
            </td>
            <td>{r.supplier ?? r.reason}</td>
            <td>{formatPrice(r.total_amount)}</td>
            <td>{r.admin}</td>
            <td>{formatDate(r.created_at)}</td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
