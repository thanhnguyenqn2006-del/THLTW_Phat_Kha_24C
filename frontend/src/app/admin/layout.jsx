import AdminShell from "@/components/admin/AdminShell";

export const metadata = {
  title: {
    default: "Tổng quan",
    template: "%s | Sweet Cake Admin Panel",
  },
};

export default function AdminLayout({ children }) {
  return <AdminShell>{children}</AdminShell>;
}
