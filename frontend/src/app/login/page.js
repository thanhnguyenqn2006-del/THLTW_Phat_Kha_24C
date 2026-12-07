"use client";

import { useRouter } from "next/navigation";
import { useState } from "react";
import { useStore } from "@/context/StoreContext";
import { apiFetch } from "@/lib/api";

export default function LoginPage() {
  const { loginMember, registerMember, showToast } = useStore();
  const router = useRouter();
  const [tab, setTab] = useState("login");

  const [loginForm, setLoginForm] = useState({ email: "", password: "" });
  const [regForm, setRegForm] = useState({ name: "", email: "", phone: "", address: "", password: "", password_confirmation: "" });
  const [resetForm, setResetForm] = useState({ email: "", token: "", password: "", password_confirmation: "" });
  const [issuedToken, setIssuedToken] = useState("");

  const handleLogin = async (e) => {
    e.preventDefault();
    try {
      await loginMember(loginForm.email, loginForm.password);
      showToast("Đăng nhập thành công!");
      router.push("/account");
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  const handleRegister = async (e) => {
    e.preventDefault();
    try {
      await registerMember(regForm);
      showToast("Đăng ký tài khoản thành công!");
      router.push("/account");
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  const handleRequestReset = async (e) => {
    e.preventDefault();
    try {
      const res = await apiFetch("/auth/forgot-password", { method: "POST", body: { email: resetForm.email } });
      if (res?.data?.reset_token) {
        setIssuedToken(res.data.reset_token);
        setResetForm((p) => ({ ...p, token: res.data.reset_token }));
      }
      showToast(res.message);
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  const handleResetPassword = async (e) => {
    e.preventDefault();
    try {
      const res = await apiFetch("/auth/reset-password", { method: "POST", body: resetForm });
      showToast(res.message);
      setTab("login");
    } catch (err) {
      showToast(err.message, "error");
    }
  };

  return (
    <div className="container section">
      <div className="card" style={{ maxWidth: 480, margin: "0 auto", padding: 24 }}>
        <div style={{ display: "flex", gap: 8, marginBottom: 20 }}>
          <button type="button" className={`btn btn-sm ${tab === "login" ? "btn-primary" : "btn-outline"}`} style={{ flex: 1 }} onClick={() => setTab("login")}>
            Đăng nhập
          </button>
          <button type="button" className={`btn btn-sm ${tab === "register" ? "btn-primary" : "btn-outline"}`} style={{ flex: 1 }} onClick={() => setTab("register")}>
            Đăng ký
          </button>
          <button type="button" className={`btn btn-sm ${tab === "forgot" ? "btn-primary" : "btn-outline"}`} style={{ flex: 1 }} onClick={() => setTab("forgot")}>
            Quên mật khẩu
          </button>
        </div>

        {tab === "login" && (
          <form onSubmit={handleLogin} style={{ display: "flex", flexDirection: "column", gap: 12 }}>
            <h1 style={{ fontSize: 20, fontWeight: 700 }}>Đăng nhập thành viên</h1>
            <input className="input" type="email" required placeholder="Email" value={loginForm.email} onChange={(e) => setLoginForm({ ...loginForm, email: e.target.value })} />
            <input className="input" type="password" required placeholder="Mật khẩu" value={loginForm.password} onChange={(e) => setLoginForm({ ...loginForm, password: e.target.value })} />
            <button type="submit" className="btn btn-primary">Đăng nhập</button>
            <p style={{ fontSize: 12, color: "var(--text-muted)" }}>
              Tài khoản mẫu: <code>phat@noithat.vn</code> / <code>Password@123</code>
            </p>
          </form>
        )}

        {tab === "register" && (
          <form onSubmit={handleRegister} style={{ display: "flex", flexDirection: "column", gap: 12 }}>
            <h1 style={{ fontSize: 20, fontWeight: 700 }}>Tạo tài khoản thành viên</h1>
            <input className="input" required placeholder="Họ và tên *" value={regForm.name} onChange={(e) => setRegForm({ ...regForm, name: e.target.value })} />
            <input className="input" type="email" required placeholder="Email *" value={regForm.email} onChange={(e) => setRegForm({ ...regForm, email: e.target.value })} />
            <input className="input" placeholder="Số điện thoại" value={regForm.phone} onChange={(e) => setRegForm({ ...regForm, phone: e.target.value })} />
            <input className="input" placeholder="Địa chỉ" value={regForm.address} onChange={(e) => setRegForm({ ...regForm, address: e.target.value })} />
            <input className="input" type="password" required placeholder="Mật khẩu (tối thiểu 6 ký tự) *" value={regForm.password} onChange={(e) => setRegForm({ ...regForm, password: e.target.value })} />
            <input className="input" type="password" required placeholder="Xác nhận mật khẩu *" value={regForm.password_confirmation} onChange={(e) => setRegForm({ ...regForm, password_confirmation: e.target.value })} />
            <button type="submit" className="btn btn-primary">Đăng ký</button>
          </form>
        )}

        {tab === "forgot" && (
          <div style={{ display: "flex", flexDirection: "column", gap: 14 }}>
            <h1 style={{ fontSize: 20, fontWeight: 700 }}>Khôi phục mật khẩu</h1>
            <form onSubmit={handleRequestReset} style={{ display: "flex", gap: 8 }}>
              <input className="input" type="email" required placeholder="Nhập email đã đăng ký" value={resetForm.email} onChange={(e) => setResetForm({ ...resetForm, email: e.target.value })} />
              <button type="submit" className="btn btn-outline btn-sm">Lấy mã</button>
            </form>
            {issuedToken && (
              <div className="badge badge-success">Mã xác nhận (môi trường dev): {issuedToken}</div>
            )}
            <form onSubmit={handleResetPassword} style={{ display: "flex", flexDirection: "column", gap: 10 }}>
              <input className="input" required placeholder="Mã xác nhận" value={resetForm.token} onChange={(e) => setResetForm({ ...resetForm, token: e.target.value })} />
              <input className="input" type="password" required placeholder="Mật khẩu mới" value={resetForm.password} onChange={(e) => setResetForm({ ...resetForm, password: e.target.value })} />
              <input className="input" type="password" required placeholder="Xác nhận mật khẩu mới" value={resetForm.password_confirmation} onChange={(e) => setResetForm({ ...resetForm, password_confirmation: e.target.value })} />
              <button type="submit" className="btn btn-primary">Đặt lại mật khẩu</button>
            </form>
          </div>
        )}
      </div>
    </div>
  );
}
