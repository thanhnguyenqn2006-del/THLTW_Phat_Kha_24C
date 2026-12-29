// Nhãn + ô nhập liệu dùng chung cho mọi form
export default function Field({ label, children }) {
  return (
    <label className="block">
      <span className="mb-1 block text-sm font-medium text-[#592332]">{label}</span>
      {children}
    </label>
  );
}
