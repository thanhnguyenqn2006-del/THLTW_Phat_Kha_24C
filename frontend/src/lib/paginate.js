// Cắt mảng theo trang, trả về cùng dạng { data, meta } như API Laravel
export function paginate(items, page = 1, perPage = 8) {
  const total = items.length;
  const safePerPage = Math.max(1, Number(perPage) || 8);
  const last_page = Math.max(1, Math.ceil(total / safePerPage));
  const current_page = Math.min(Math.max(1, Number(page) || 1), last_page);
  const start = (current_page - 1) * safePerPage;

  return {
    data: items.slice(start, start + safePerPage),
    meta: { current_page, per_page: safePerPage, total, last_page },
  };
}
