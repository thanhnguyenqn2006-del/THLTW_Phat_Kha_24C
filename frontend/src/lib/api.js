export const API_BASE = process.env.NEXT_PUBLIC_API_URL || "http://127.0.0.1:8088/api";

const MEMBER_TOKEN_KEY = "noithat_member_token";
const ADMIN_TOKEN_KEY = "noithat_admin_token";
const CART_SESSION_KEY = "noithat_cart_session";

export function getMemberToken() {
  if (typeof window === "undefined") return null;
  return localStorage.getItem(MEMBER_TOKEN_KEY);
}

export function setMemberToken(token) {
  if (typeof window === "undefined") return;
  if (token) localStorage.setItem(MEMBER_TOKEN_KEY, token);
  else localStorage.removeItem(MEMBER_TOKEN_KEY);
}

export function getAdminToken() {
  if (typeof window === "undefined") return null;
  return localStorage.getItem(ADMIN_TOKEN_KEY);
}

export function setAdminToken(token) {
  if (typeof window === "undefined") return;
  if (token) localStorage.setItem(ADMIN_TOKEN_KEY, token);
  else localStorage.removeItem(ADMIN_TOKEN_KEY);
}

export function getCartSessionId() {
  if (typeof window === "undefined") return null;
  let id = localStorage.getItem(CART_SESSION_KEY);
  if (!id) {
    id = "guest-" + Math.random().toString(36).slice(2, 12);
    localStorage.setItem(CART_SESSION_KEY, id);
  }
  return id;
}

/**
 * Call Laravel REST API with automatic auth/cart-session headers and error parsing.
 */
export async function apiFetch(path, { method = "GET", body = null, token = null, useAdmin = false } = {}) {
  const headers = {
    Accept: "application/json",
  };

  const authToken = token ?? (useAdmin ? getAdminToken() : getMemberToken());
  if (authToken) {
    headers.Authorization = `Bearer ${authToken}`;
  }

  const cartSession = getCartSessionId();
  if (cartSession && !useAdmin) {
    headers["X-Cart-Session"] = cartSession;
  }

  const options = { method, headers };
  if (body !== null) {
    headers["Content-Type"] = "application/json";
    options.body = JSON.stringify(body);
  }

  const response = await fetch(`${API_BASE}${path}`, options);
  const json = await response.json().catch(() => ({}));

  if (!response.ok) {
    let message = json?.message || `Lỗi máy chủ (${response.status})`;
    if (json?.errors && typeof json.errors === "object") {
      const firstError = Object.values(json.errors).flat()[0];
      if (firstError) message = firstError;
    }
    const err = new Error(message);
    err.status = response.status;
    err.payload = json;
    throw err;
  }

  return json;
}

export function formatCurrency(amount) {
  return new Intl.NumberFormat("vi-VN").format(Number(amount || 0)) + " đ";
}

export function formatDate(value) {
  if (!value) return "";
  return new Date(value).toLocaleDateString("vi-VN", {
    year: "numeric",
    month: "2-digit",
    day: "2-digit",
    hour: "2-digit",
    minute: "2-digit",
  });
}

export const ORDER_STATUS_META = {
  pending: { label: "Chờ xác nhận", badge: "badge-warning" },
  confirmed: { label: "Đã xác nhận", badge: "badge-neutral" },
  shipping: { label: "Đang giao", badge: "badge-neutral" },
  completed: { label: "Hoàn tất", badge: "badge-success" },
  cancelled: { label: "Đã hủy", badge: "badge-danger" },
};

export function createPlaceholderImage(title = "Nội thất") {
  const safe = String(title).slice(0, 28).replace(/[<>&"']/g, "");
  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="600" height="420" viewBox="0 0 600 420"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#f3ece1"/><stop offset="100%" stop-color="#e1d3bf"/></linearGradient></defs><rect width="600" height="420" fill="url(#g)"/><rect x="170" y="120" width="260" height="140" rx="18" fill="#8b5a2b" opacity="0.18"/><rect x="195" y="185" width="210" height="55" rx="10" fill="#8b5a2b" opacity="0.32"/><text x="300" y="315" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#6c431d">${safe}</text></svg>`;
  return `data:image/svg+xml;utf8,${encodeURIComponent(svg)}`;
}
