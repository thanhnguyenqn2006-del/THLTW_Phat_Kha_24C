"use client";

import { useState } from "react";
import { useStore } from "@/context/StoreContext";
import { apiFetch } from "@/lib/api";

export default function ContactPage() {
  const { member, siteConfig, showToast } = useStore();
  const [edits, setEdits] = useState({});
  const [sent, setSent] = useState(false);

  const form = {
    name: edits.name ?? member?.name ?? "",
    email: edits.email ?? member?.email ?? "",
    phone: edits.phone ?? member?.phone ?? "",
    subject: edits.subject ?? "",
    message: edits.message ?? "",
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await apiFetch("/contacts", { method: "POST", body: form });
      setSent(true);
      setEdits({ name: "", email: "", phone: "", subject: "", message: "" });
      showToast("Đã gửi liên hệ tới quản trị viên!");
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  const settings = siteConfig?.settings || {};

  return (
    <div className="container section">
      <h1 className="section-title" style={{ marginBottom: 20 }}>Liên hệ & Hỗ trợ khách hàng</h1>
      <div className="grid-2" style={{ alignItems: "start" }}>
        <form onSubmit={handleSubmit} className="card" style={{ padding: 22, display: "flex", flexDirection: "column", gap: 12 }}>
          {sent && <div className="badge badge-success">Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất.</div>}
          <input className="input" required placeholder="Họ và tên *" value={form.name} onChange={(e) => setEdits({ ...edits, name: e.target.value })} />
          <input className="input" type="email" required placeholder="Email *" value={form.email} onChange={(e) => setEdits({ ...edits, email: e.target.value })} />
          <input className="input" placeholder="Số điện thoại" value={form.phone} onChange={(e) => setEdits({ ...edits, phone: e.target.value })} />
          <input className="input" required placeholder="Tiêu đề liên hệ *" value={form.subject} onChange={(e) => setEdits({ ...edits, subject: e.target.value })} />
          <textarea className="textarea" rows={4} required placeholder="Nội dung góp ý / yêu cầu hỗ trợ *" value={form.message} onChange={(e) => setEdits({ ...edits, message: e.target.value })} />
          <button type="submit" className="btn btn-primary">Gửi liên hệ</button>
        </form>

        <div className="card" style={{ padding: 22, display: "flex", flexDirection: "column", gap: 10 }}>
          <h2 style={{ fontSize: 18, fontWeight: 700 }}>{settings.site_name || "Nội Thất PhatKha"}</h2>
          <p style={{ fontSize: 14, color: "var(--text-muted)" }}>Hotline: {settings.hotline || "1900 6868"}</p>
          <p style={{ fontSize: 14, color: "var(--text-muted)" }}>Email: {settings.contact_email || "cskh@noithat.vn"}</p>
          <p style={{ fontSize: 14, color: "var(--text-muted)" }}>Showroom: {settings.address || "120 Nguyễn Thị Minh Khai, Quận 3, TP.HCM"}</p>
        </div>
      </div>
    </div>
  );
}
