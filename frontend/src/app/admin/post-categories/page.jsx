import { postCategories, posts } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Chủ đề bài viết" };

export default function AdminPostCategoriesPage() {
  const countPosts = (id) => posts.filter((p) => p.post_category_id === id).length;

  return (
    <div>
      <PageHeader title="Chủ đề bài viết" />
      <Table headers={["ID", "Tên chủ đề", "Slug", "Số bài viết", "Trạng thái"]}>
        {postCategories.map((c) => (
          <tr key={c.id}>
            <td>{c.id}</td>
            <td className="font-medium">{c.name}</td>
            <td className="font-mono text-xs text-gray-500">{c.slug}</td>
            <td>{countPosts(c.id)}</td>
            <td>
              <StatusBadge status={c.status} />
            </td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
