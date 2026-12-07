"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { useState } from "react";
import { useStore } from "@/context/StoreContext";
import { apiFetch, setAdminToken } from "@/lib/api";

export default function AdminLoginPage() {
  const { showToast } = useStore();
  const router = useRouter();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      const res = await apiFetch("/admin/auth/login", {
        method: "POST",
        body: { email, password },
        useAdmin: true,
      });
      setAdminToken(res.data.token);
      showToast("Đăng nhập quản trị thành công!");
      router.push("/admin");
    } catch (err) {
      showToast(err.message, "error");
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="container section" style={{ minHeight: "100vh", display: "flex", alignItems: "center", justifyContent: "center" }}>
      <form onSubmit={handleSubmit} className="card" style={{ width: "100%", maxWidth: 420, padding: 28, display: "flex", flexDirection: "column", gap: 14 }}>
        <h1 style={{ fontSize: 22, fontWeight: 800, color: "var(--primary)" }}>Đăng nhập Quản trị (Back-Office)</h1>
        <input className="input" type="email" required placeholder="Email quản trị" value={email} onChange={(e) => setEmail(e.target.value)} />
        <input className="input" type="password" required placeholder="Mật khẩu" value={password} onChange={(e) => setPassword(e.target.value)} />
        <button type="submit" className="btn btn-primary" disabled={loading}>
          {loading ? "Đang xác thực..." : "Đăng nhập quản trị"}
        </button>
        <p style={{ fontSize: 12, color: "var(--text-muted)" }}>
          Tài khoản mẫu: <code>admin@noithat.vn</code> / <code>Admin@123</code>
        </p>
        <Link href="/" style={{ fontSize: 13, color: "var(--primary)", textAlign: "center" }}>
          ← Quay về trang bán hàng
        </Link>
      </form>
    </div>
  );
}
