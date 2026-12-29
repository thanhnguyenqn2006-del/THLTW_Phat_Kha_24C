// Khung bảng dùng chung cho các trang quản lý
export default function Table({ headers, children }) {
  return (
    <div className="overflow-x-auto rounded-2xl border border-pink-100 bg-white/95 shadow-xs">
      <table className="w-full text-sm">
        <thead className="bg-[#fdf4f6] text-left text-[#7b4a57]">
          <tr>
            {headers.map((h, idx) => (
              <th key={`${h}-${idx}`} className="px-4 py-3 font-semibold whitespace-nowrap">
                {h}
              </th>
            ))}
          </tr>
        </thead>
        <tbody className="[&_td]:border-t [&_td]:border-pink-100/80 [&_td]:px-4 [&_td]:py-3">
          {children}
        </tbody>
      </table>
    </div>
  );
}
