/* eslint-disable @next/next/no-img-element */
import Link from "next/link";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Đăng nhập quản trị" };

export default function AdminLoginPage() {
  return (
    <div className="w-full max-w-sm rounded-2xl border border-pink-100 bg-white/95 p-7 shadow-md">
      <div className="mb-5 flex flex-col items-center text-center">
        <img
          src="/images/cakes/hero-slice.png"
          alt="Sweet Cake"
          className="h-16 w-16 rounded-2xl border border-pink-100 object-cover shadow-xs"
        />
        <h1 className="mt-2 font-[var(--font-playfair)] text-3xl font-bold italic text-[#592332]">
          Sweet Cake
        </h1>
        <p className="mt-1 text-sm text-[#8d5c69]">Đăng nhập Admin Panel (Demo)</p>
      </div>

      <DemoForm
        className="space-y-4"
        message="Đăng nhập quản trị thành công (demo dữ liệu tĩnh)."
      >
        <Field label="Tên đăng nhập">
          <input name="username" defaultValue="admin" required className="input" />
        </Field>
        <Field label="Mật khẩu">
          <input type="password" name="password" defaultValue="123456" required className="input" />
        </Field>
        <button className="btn w-full">Đăng nhập</button>
      </DemoForm>

      <div className="mt-5 flex items-center justify-center border-t border-pink-100 pt-4 text-xs text-[#8d5c69]">
        <Link href="/admin" className="font-semibold text-brand hover:underline">
          → Vào Dashboard Demo (Dữ liệu ảo)
        </Link>
      </div>
    </div>
  );
}
