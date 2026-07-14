import React, { useState } from 'react';
import { Head, Link, usePage } from '@inertiajs/react'; 
import axios from 'axios';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';
import CartItem from '../Components/CartItem';
import { useCart } from '../Context/CartContext';
import { formatPrice } from '../Utils/helpers';
import toast from 'react-hot-toast';
import AuthModal from '../Components/Shared/AuthModal';

export default function Cart() {
  const { auth } = usePage().props; 
  const { cartItems, updateQuantity, removeFromCart, getTotal, discount, appliedCoupon, applyDiscount, removeDiscount } = useCart();
  const [deliveryMethod, setDeliveryMethod] = useState('standard');
  const [couponCode, setCouponCode] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const [isAuthModalOpen, setIsAuthModalOpen] = useState(false);
  const breadcrumbItems = [
    { title: 'Home', url: '/' },
    { title: 'Shopping Cart', url: '' }
  ];

  const deliveryOptions = {
    standard: { label: 'Standard Delivery', price: 5.00 },
    express: { label: 'Express Delivery', price: 12.00 },
    nextDay: { label: 'Next-Day Delivery', price: 15.00 },
    sameDay: { label: 'Same-Day Delivery', price: 25.00 },
  };

  const subtotal = getTotal();
  const shipping = (deliveryMethod === 'standard' && subtotal > 50) ? 0 : deliveryOptions[deliveryMethod].price;
  const total = Math.max(0, (subtotal + shipping - discount));

  const handleApplyCoupon = () => {
    if (!couponCode.trim()) return toast.error('Please enter a coupon code');

    setIsLoading(true);
    axios.post('/cart/apply-coupon', {
      coupon_code: couponCode,
      subtotal: subtotal
    })
    .then((response) => {
      applyDiscount(response.data.discount, response.data.coupon);
      toast.success(response.data.success);
    })
    .catch((error) => {
      const errorMsg = error.response?.data?.error || 'Invalid or expired coupon code.';
      toast.error(errorMsg);
    })
    .finally(() => {
      setIsLoading(false);
    });
  };

  return (
    <>
      <Head title="Shopping Cart" />
      <FrontLayout>
        <Breadcrumb items={breadcrumbItems} />
        <section className="py-8 bg-white">
        <div className="max-w-7xl mx-auto px-4">

          <h1 className="text-2xl font-extrabold text-gray-900 mb-6 flex items-center gap-3">
            Shopping Cart
          </h1>

          {cartItems.length === 0 ? (
            <div className="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300 shadow-sm">
              <div className="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" className="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={1.5}>
                  <path strokeLinecap="round" strokeLinejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
              </div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">Your cart is empty</h3>
              <p className="text-gray-500 mb-6">Looks like you haven't added anything to your cart yet.</p>
              <Link href="/" className="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-bold transition-all shadow-md hover:shadow-lg">
                Continue Shopping
              </Link>
            </div>
          ) : (
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
              <div className="lg:col-span-2 space-y-4">
                {cartItems.map(item => (
                  <CartItem
                    key={item.variant_id ? `${item.id}_${item.variant_id}` : `${item.id}`}
                    item={item}
                    onUpdate={updateQuantity}
                    onRemove={removeFromCart}
                  />
                ))}
              </div>

              <div className="lg:col-span-1">
                <div className="bg-white p-6 rounded-xl border border-gray-200 shadow-sm sticky top-24">
                  <h2 className="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Order Summary</h2>
                  
                  <div className="space-y-4 mb-6">
                    <div className="flex justify-between text-gray-600">
                      <span>Subtotal</span>
                      <span className="font-medium">{formatPrice(subtotal)}</span>
                    </div>

                    <div>
                      <label className="block text-sm font-medium text-gray-700 mb-1.5">Delivery Method</label>
                      <select 
                        value={deliveryMethod}
                        onChange={(e) => setDeliveryMethod(e.target.value)}
                        className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none text-sm bg-white transition-all cursor-pointer"
                      >
                        {Object.entries(deliveryOptions).map(([key, option]) => (
                          <option key={key} value={key}>
                            {option.label} - {formatPrice(option.price)}
                          </option>
                        ))}
                      </select>
                    </div>

                    <div>
                      {!appliedCoupon ? (
                        <>
                          <label className="block text-sm font-medium text-gray-700 mb-1.5">Coupon Code</label>
                          <div className="flex gap-2">
                            <input 
                              type="text" 
                              value={couponCode}
                              onChange={(e) => setCouponCode(e.target.value.toUpperCase())}
                              placeholder="ENTER CODE" 
                              className="flex-1 p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none text-sm font-semibold uppercase tracking-wide placeholder:normal-case placeholder:font-normal placeholder:text-gray-400"
                            />
                            <button 
                              onClick={handleApplyCoupon}
                              disabled={isLoading}
                              className="px-4 py-2.5 bg-gray-900 text-white text-sm font-bold rounded-lg hover:bg-gray-800 transition-colors shadow-sm disabled:opacity-50"
                            >
                              {isLoading ? '...' : 'Apply'}
                            </button>
                          </div>
                        </>
                      ) : (
                        <div className="bg-green-50 border border-green-200 p-3 rounded-lg flex items-center justify-between">
                          <div className="flex items-center gap-2 text-green-800">
                            <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                              <path strokeLinecap="round" strokeLinejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span className="text-sm font-bold">{appliedCoupon.code} Applied</span>
                          </div>
                          <button onClick={removeDiscount} className="text-red-500 hover:text-red-700 text-xs font-bold">Remove</button>
                        </div>
                      )}
                    </div>

                    <div className="flex justify-between text-gray-600 pt-2 border-t border-gray-100">
                      <span>Shipping</span>
                      <span className="font-medium">
                        {shipping === 0 ? <span className="text-green-600 font-semibold">Free</span> : formatPrice(shipping)}
                      </span>
                    </div>

                    {discount > 0 && (
                      <div className="flex justify-between text-green-600 font-medium">
                        <span>Discount</span>
                        <span>- {formatPrice(discount)}</span>
                      </div>
                    )}
                    
                    {shipping > 0 && deliveryMethod === 'standard' && (
                      <p className="text-xs text-amber-700 bg-amber-50 p-3 rounded-lg border border-amber-100 flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                          <path strokeLinecap="round" strokeLinejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Add {formatPrice(50 - subtotal)} more to get FREE standard shipping!</span>
                      </p>
                    )}
                    
                    <div className="border-t border-gray-200 pt-4 flex justify-between items-center">
                      <span className="text-lg font-bold text-gray-900">Total</span>
                      <span className="text-2xl font-extrabold text-teal-700">{formatPrice(total)}</span>
                    </div>
                  </div>

       
                  {auth?.user ? (
                    <Link href="/checkout" className="block w-full bg-teal-600 hover:bg-teal-700 text-white text-center py-3.5 rounded-lg font-bold transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                      Proceed to Checkout
                      <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                        <path strokeLinecap="round" strokeLinejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                      </svg>
                    </Link>
                  ) : (
                    <button 
                      onClick={() => setIsAuthModalOpen(true)}
                      className="block w-full bg-amber-500 hover:bg-amber-600 text-white text-center py-3.5 rounded-lg font-bold transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2"
                    >
                      Login to Checkout
                      <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                        <path strokeLinecap="round" strokeLinejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                      </svg>
                    </button>
                  )}
                  
                  <div className="mt-4 flex items-center justify-center gap-2 text-xs text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                      <path strokeLinecap="round" strokeLinejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    Secure 256-bit SSL Encrypted Checkout
                  </div>
                </div>
              </div>
            </div>
          )}
        </div>

        </section>
        <AuthModal isOpen={isAuthModalOpen} onClose={() => setIsAuthModalOpen(false)} />
        
      </FrontLayout>
    </>
  );
}