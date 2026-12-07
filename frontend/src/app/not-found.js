import Link from "next/link";

export default function NotFound() {
  return (
    <div className="container section" style={{ textAlign: "center", paddingTop: 72, paddingBottom: 72 }}>
      <div className="card" style={{ maxWidth: 480, margin: "0 auto", padding: 36 }}>
        <div style={{ fontSize: 52, fontWeight: 800, color: "var(--primary)", marginBottom: 8 }}>404</div>
        <h1 style={{ fontSize: 22, fontWeight: 700, marginBottom: 10 }}>Không tìm thấy nội dung</h1>
        <p style={{ color: "var(--text-muted)", marginBottom: 24 }}>
          Trang hoặc bản ghi bạn đang tìm không tồn tại hoặc đang ở trạng thái ẩn.
        </p>
        <Link href="/" className="btn btn-primary">
          Về trang chủ
        </Link>
      </div>
    </div>
  );
}
