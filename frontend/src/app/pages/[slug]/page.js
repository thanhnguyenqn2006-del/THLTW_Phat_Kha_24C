"use client";

import Link from "next/link";
import { useParams } from "next/navigation";
import { Suspense, useEffect, useState } from "react";
import { apiFetch } from "@/lib/api";

function StaticPageInner() {
  const { slug } = useParams();
  const [state, setState] = useState({ slug: null, page: null, notFound: false });

  useEffect(() => {
    let active = true;
    apiFetch(`/pages/${slug}`)
      .then((res) => active && setState({ slug, page: res.data, notFound: false }))
      .catch((err) => active && setState({ slug, page: null, notFound: err.status === 404 }));
    return () => {
      active = false;
    };
  }, [slug]);

  const isCurrent = state.slug === slug;
  if (isCurrent && state.notFound) {
    return (
      <div className="container section" style={{ textAlign: "center" }}>
        <div className="card" style={{ maxWidth: 460, margin: "0 auto", padding: 32 }}>
          <h1 style={{ fontSize: 28, fontWeight: 800, color: "var(--primary)" }}>404</h1>
          <p style={{ margin: "10px 0 20px", color: "var(--text-muted)" }}>Trang nội dung không tồn tại hoặc đang ẩn.</p>
          <Link href="/" className="btn btn-primary">Về trang chủ</Link>
        </div>
      </div>
    );
  }

  if (!isCurrent || !state.page) return <div className="container section">Đang tải trang...</div>;

  return (
    <div className="container section" style={{ maxWidth: 860 }}>
      <article className="card" style={{ padding: 28 }}>
        <h1 style={{ fontSize: 28, fontWeight: 800, marginBottom: 16 }}>{state.page.title}</h1>
        <div style={{ fontSize: 15, lineHeight: 1.75 }} dangerouslySetInnerHTML={{ __html: state.page.content }} />
      </article>
    </div>
  );
}

export default function StaticPageView() {
  return (
    <Suspense fallback={<div className="container section">Đang tải trang...</div>}>
      <StaticPageInner />
    </Suspense>
  );
}
