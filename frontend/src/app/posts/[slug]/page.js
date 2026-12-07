"use client";

import Link from "next/link";
import { useParams } from "next/navigation";
import { Suspense, useEffect, useState } from "react";
import { apiFetch, formatDate } from "@/lib/api";

function PostDetailInner() {
  const { slug } = useParams();
  const [state, setState] = useState({ slug: null, post: null, notFound: false });

  useEffect(() => {
    let active = true;
    apiFetch(`/posts/${slug}`)
      .then((res) => active && setState({ slug, post: res.data, notFound: false }))
      .catch((err) => active && setState({ slug, post: null, notFound: err.status === 404 }));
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
          <p style={{ margin: "10px 0 20px", color: "var(--text-muted)" }}>Bài viết không tồn tại hoặc đã bị ẩn.</p>
          <Link href="/posts" className="btn btn-primary">Quay lại danh sách bài viết</Link>
        </div>
      </div>
    );
  }

  if (!isCurrent || !state.post) return <div className="container section">Đang tải bài viết...</div>;
  const post = state.post;

  return (
    <div className="container section" style={{ maxWidth: 860 }}>
      <div style={{ fontSize: 13, color: "var(--text-muted)", marginBottom: 14 }}>
        <Link href="/">Trang chủ</Link> / <Link href="/posts">Bài viết</Link> / <span>{post.title}</span>
      </div>

      <article className="card" style={{ padding: 28 }}>
        <div style={{ fontSize: 13, color: "var(--primary)", fontWeight: 700, marginBottom: 8 }}>
          {post.topic?.name} · {formatDate(post.published_at)} · Tác giả: {post.author?.name || "Admin"}
        </div>
        <h1 style={{ fontSize: 28, fontWeight: 800, marginBottom: 16 }}>{post.title}</h1>
        {post.excerpt && <p style={{ fontSize: 16, fontWeight: 600, marginBottom: 18, color: "var(--text-muted)" }}>{post.excerpt}</p>}
        <div style={{ fontSize: 15, lineHeight: 1.75 }} dangerouslySetInnerHTML={{ __html: post.content }} />
      </article>
    </div>
  );
}

export default function PostDetailPage() {
  return (
    <Suspense fallback={<div className="container section">Đang tải bài viết...</div>}>
      <PostDetailInner />
    </Suspense>
  );
}
