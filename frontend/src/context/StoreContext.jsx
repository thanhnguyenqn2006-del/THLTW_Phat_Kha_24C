"use client";

import { createContext, useCallback, useContext, useEffect, useState } from "react";
import { apiFetch, getMemberToken, setMemberToken } from "@/lib/api";

const StoreContext = createContext(null);

export function StoreProvider({ children }) {
  const [siteConfig, setSiteConfig] = useState({ settings: {}, menus: { header: [], footer: [] } });
  const [member, setMember] = useState(null);
  const [cart, setCart] = useState({ items: [], total_quantity: 0, subtotal: 0, discount_amount: 0, total_amount: 0 });
  const [toast, setToast] = useState(null);

  const showToast = useCallback((message, type = "success") => {
    setToast({ message, type });
    setTimeout(() => setToast(null), 3200);
  }, []);

  const refreshCart = useCallback(async () => {
    try {
      const res = await apiFetch("/cart");
      if (res?.data) setCart(res.data);
    } catch {
      // keep empty cart fallback
    }
  }, []);

  const refreshProfile = useCallback(async () => {
    if (!getMemberToken()) {
      setMember(null);
      return;
    }
    try {
      const res = await apiFetch("/profile");
      setMember(res?.data || null);
    } catch {
      setMemberToken(null);
      setMember(null);
    }
  }, []);

  useEffect(() => {
    let active = true;

    apiFetch("/site-config")
      .then((res) => active && res?.data && setSiteConfig(res.data))
      .catch(() => {});

    if (getMemberToken()) {
      apiFetch("/profile")
        .then((res) => active && setMember(res?.data || null))
        .catch(() => {
          setMemberToken(null);
          if (active) setMember(null);
        });
    }

    apiFetch("/cart")
      .then((res) => active && res?.data && setCart(res.data))
      .catch(() => {});

    return () => {
      active = false;
    };
  }, []);

  const loginMember = async (email, password) => {
    const res = await apiFetch("/auth/login", { method: "POST", body: { email, password } });
    setMemberToken(res.data.token);
    setMember(res.data.user);
    await refreshCart();
    return res.data;
  };

  const registerMember = async (payload) => {
    const res = await apiFetch("/auth/register", { method: "POST", body: payload });
    setMemberToken(res.data.token);
    setMember(res.data.user);
    await refreshCart();
    return res.data;
  };

  const logoutMember = async () => {
    try {
      await apiFetch("/auth/logout", { method: "POST" });
    } catch {
      // ignore expired token
    }
    setMemberToken(null);
    setMember(null);
    await refreshCart();
  };

  const addToCart = async (productId, quantity = 1) => {
    const res = await apiFetch("/cart/items", {
      method: "POST",
      body: { product_id: productId, quantity },
    });
    setCart(res.data);
    showToast("Đã thêm sản phẩm vào giỏ hàng");
    return res.data;
  };

  const updateCartQty = async (productId, quantity) => {
    const res = await apiFetch(`/cart/items/${productId}`, {
      method: "PUT",
      body: { quantity },
    });
    setCart(res.data);
    return res.data;
  };

  const removeCartItem = async (productId) => {
    const res = await apiFetch(`/cart/items/${productId}`, { method: "DELETE" });
    setCart(res.data);
    showToast("Đã xóa sản phẩm khỏi giỏ hàng");
    return res.data;
  };

  const applyCoupon = async (code) => {
    const res = await apiFetch("/coupons/apply", { method: "POST", body: { code } });
    await refreshCart();
    showToast(res.message || "Áp dụng mã giảm giá thành công");
    return res.data;
  };

  return (
    <StoreContext.Provider
      value={{
        siteConfig,
        member,
        setMember,
        cart,
        refreshCart,
        refreshProfile,
        loginMember,
        registerMember,
        logoutMember,
        addToCart,
        updateCartQty,
        removeCartItem,
        applyCoupon,
        showToast,
      }}
    >
      {children}
      {toast && (
        <div
          className="toast"
          style={{ background: toast.type === "error" ? "var(--danger)" : "var(--success)" }}
        >
          {toast.message}
        </div>
      )}
    </StoreContext.Provider>
  );
}

export function useStore() {
  return useContext(StoreContext);
}
