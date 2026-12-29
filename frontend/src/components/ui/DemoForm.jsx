"use client";

import { useState } from "react";

// Form dùng tạm cho bản demo tĩnh: chặn submit, hiển thị thông báo đã ghi nhận.
export default function DemoForm({
  children,
  className = "",
  message = "Đã ghi nhận thao tác (dữ liệu tĩnh).",
}) {
  const [done, setDone] = useState(false);

  function handleSubmit(e) {
    e.preventDefault();
    setDone(true);
  }

  return (
    <form onSubmit={handleSubmit} className={className}>
      {done && (
        <p className="mb-4 rounded-md border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-700">
          {message}
        </p>
      )}
      {children}
    </form>
  );
}
