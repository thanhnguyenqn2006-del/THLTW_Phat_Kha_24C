"use client";

import Link from "next/link";
import { useEffect, useState } from "react";
import { apiFetch, formatDate } from "@/lib/api";

export default function PostsPage() {
  const [topics, setTopics] = useState([]);
  const [posts, setPosts] = useState([]);
  const [activeTopic, setActiveTopic] = useState("");
  const [keyword, setKeyword] = useState("");

  useEffect(() => {
    apiFetch("/topics").then((res) => setTopics(res.data || [])).catch(() => {});
  }, []);

  useEffect(() => {
    const query = new URLSearchParams();
    if (activeTopic) query.set("topic", activeTopic);
    if (keyword.trim()) query.set("keyword", keyword.trim());
    apiFetch(`/posts?${query.toString()}`).then((res) => setPosts(res.data || [])).catch(() => {});
  }, [activeTopic, keyword]);

  return (
    <div className="container section">
      <h1 className="section-title" style={{ marginBottom: 16 }}>Cẩm nang & Bài viết nội thất</h1>

      <div style={{ display: "flex", gap: 10, flexWrap: "wrap", marginBottom: 20, alignItems: "center" }}>
        <button type="button" className={`btn btn-sm ${activeTopic === "" ? "btn-primary" : "btn-outline"}`} onClick={() => setActiveTopic("")}>
          Tất cả chủ đề
        </button>
        {topics.map((t) => (
          <button
            key={t.id}
            type="button"
            className={`btn btn-sm ${activeTopic === t.slug ? "btn-primary" : "btn-outline"}`}
            onClick={() => setActiveTopic(t.slug)}
          >
            {t.name}
          </button>
        ))}
        <input
          className="input"
          style={{ maxWidth: 260, marginLeft: "auto" }}
          placeholder="Tìm bài viết..."
          value={keyword}
          onChange={(e) => setKeyword(e.target.value)}
        />
      </div>

      <div className="grid-2">
        {posts.map((post) => (
          <Link key={post.id} href={`/posts/${post.slug}`} className="card" style={{ padding: 20, display: "flex", flexDirection: "column", gap: 8 }}>
            <div style={{ fontSize: 12, color: "var(--primary)", fontWeight: 700 }}>
              {post.topic?.name} · {formatDate(post.published_at)}
            </div>
            <h2 style={{ fontSize: 18, fontWeight: 700 }}>{post.title}</h2>
            <p style={{ fontSize: 14, color: "var(--text-muted)" }}>{post.excerpt}</p>
          </Link>
        ))}
      </div>
    </div>
  );
}
