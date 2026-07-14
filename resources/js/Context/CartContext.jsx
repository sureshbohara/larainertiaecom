import React, { createContext, useState, useContext, useEffect } from 'react';

const CartContext = createContext();

export const CartProvider = ({ children }) => {
  const [cartState, setCartState] = useState(() => {
    const saved = localStorage.getItem('cart');
    if (saved) {
      try {
        const parsed = JSON.parse(saved);

        if (Array.isArray(parsed)) {
          return { items: parsed, discount: 0, appliedCoupon: null };
        }
        return parsed;
      } catch (e) {
        console.error("Error parsing cart from localStorage", e);
      }
    }
    return { items: [], discount: 0, appliedCoupon: null };
  });

  useEffect(() => {
    localStorage.setItem('cart', JSON.stringify(cartState));
  }, [cartState]);

  const cartItems = cartState.items || [];
  const discount = cartState.discount || 0;
  const appliedCoupon = cartState.appliedCoupon || null;


  const updateState = (newState) => setCartState(prev => ({ ...prev, ...newState }));

  const addToCart = (product, qty = 1) => {
    updateState({
      items: (() => {
        const existingIndex = cartItems.findIndex(
          item => item.id === product.id && item.variant_id === (product.variant_id || null)
        );
        if (existingIndex !== -1) {
          const updatedItems = [...cartItems];
          updatedItems[existingIndex].quantity += qty;
          return updatedItems;
        }
        return [...cartItems, { ...product, quantity: qty }];
      })()
    });
  };

  const removeFromCart = (productId, variantId = null) => {
    updateState({
      items: cartItems.filter(item => !(item.id === productId && item.variant_id === variantId))
    });
  };

  const updateQuantity = (productId, variantId = null, quantity) => {
    if (quantity <= 0) {
      removeFromCart(productId, variantId);
      return;
    }
    updateState({
      items: cartItems.map(item =>
        (item.id === productId && item.variant_id === variantId) 
          ? { ...item, quantity } 
          : item
      )
    });
  };

  const clearCart = () => updateState({ items: [], discount: 0, appliedCoupon: null });

  const applyDiscount = (amount, coupon) => {
    updateState({ discount: amount, appliedCoupon: coupon });
  };

  const removeDiscount = () => {
    updateState({ discount: 0, appliedCoupon: null });
  };

  const getTotal = () => {
    return (cartItems || []).reduce((total, item) => total + (item.price * item.quantity), 0);
  };

  return (
    <CartContext.Provider value={{
      cartItems,
      discount,
      appliedCoupon,
      addToCart,
      removeFromCart,
      updateQuantity,
      clearCart,
      applyDiscount,
      removeDiscount,
      getTotal
    }}>
      {children}
    </CartContext.Provider>
  );
};

export const useCart = () => useContext(CartContext);