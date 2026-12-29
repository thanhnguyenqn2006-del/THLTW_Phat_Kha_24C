import { ORDER_STATUS } from "@/data/mock";

const orderColors = [
  "bg-rose-100 text-rose-700",     // 0 Đang xử lý
  "bg-blue-100 text-blue-700",     // 1 Đã xác nhận
  "bg-amber-100 text-amber-700",   // 2 Đang giao
  "bg-emerald-100 text-emerald-700", // 3 Đã giao
  "bg-gray-200 text-gray-600",     // 4 Đã hủy
];

// type="order": hiển thị trạng thái đơn hàng; mặc định: Hiển thị / Ẩn (status 1/0)
export default function StatusBadge({ status, type }) {
  const label = type === "order" ? ORDER_STATUS[status] ?? "Không rõ" : status === 1 ? "Hiển thị" : "Ẩn";
  const color =
    type === "order"
      ? orderColors[status] ?? orderColors[4]
      : status === 1
      ? orderColors[3]
      : orderColors[4];

  return (
    <span className={`inline-block whitespace-nowrap rounded-full px-3 py-0.5 text-xs font-medium ${color}`}>
      {label}
    </span>
  );
}
