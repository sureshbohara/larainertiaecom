import React, { useState, useEffect } from 'react';
import { Head, useForm, router, usePage } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';
import { formatPrice } from '../Utils/helpers';
import { useCart } from '../Context/CartContext';
import toast from 'react-hot-toast';

export default function Checkout() {
  const { cartItems, getTotal, clearCart, discount, appliedCoupon } = useCart();
  const { auth } = usePage().props; 
  const user = auth?.user; 

  if (cartItems.length === 0) {
    router.visit('/cart');
    return null;
  }
  const [sameAsContact, setSameAsContact] = useState(true);
  const [paymentMethod, setPaymentMethod] = useState('cod'); 
  const { data, setData, post, processing, errors } = useForm({
    name: user?.name || '',
    email: user?.email || '',
    phone: user?.phone || '',
    address: user?.address || '',
    city: user?.city || '', 
    shipping_name: user?.name || '',
    shipping_email: user?.email || '',
    shipping_phone: user?.phone || '',
    shipping_address: user?.address || '',
    shipping_city: user?.city || '',
    note: '',
    payment_method: 'cod',
    cart_items: cartItems,
    total_amount: 0,
  });
  const subtotal = getTotal();
  const shipping = subtotal > 50 ? 0 : 5.00; 
  const total = Math.max(0, subtotal + shipping - discount);
  useEffect(() => {
    if (sameAsContact) {
      setData(prev => ({
        ...prev,
        shipping_name: prev.name,
        shipping_email: prev.email,
        shipping_phone: prev.phone,
        shipping_address: prev.address,
        shipping_city: prev.city,
        payment_method: paymentMethod,
        cart_items: cartItems,
        total_amount: total,
      }));
    }
  }, [data.name, data.email, data.phone, data.address, data.city, sameAsContact]);
  useEffect(() => {
    setData(prev => ({
      ...prev,
      payment_method: paymentMethod,
      cart_items: cartItems,
      total_amount: total,
    }));
  }, [paymentMethod, cartItems, total]);
  const handleSubmit = (e) => {
    e.preventDefault();
    post('/checkout', {
      preserveScroll: true,
      onSuccess: () => {
        clearCart();
        toast.success('Order placed successfully!');
        router.visit('/');
      },
      onError: () => toast.error('Please check the form for errors.')
    });
  };
  const breadcrumbItems = [
    { title: 'Home', url: '/' },
    { title: 'Cart', url: '/cart' },
    { title: 'Checkout', url: '' }
  ];
  return (
    <>
      <Head title="Checkout - Complete Your Order" />
      <FrontLayout>
        <Breadcrumb items={breadcrumbItems} />

        <section className="py-4 bg-white">
          <div className="max-w-7xl mx-auto px-4">
            <form onSubmit={handleSubmit}>
              <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
         
                <div className="lg:col-span-7 space-y-6">

                  <div className="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h2 className="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                      Contact Information
                    </h2>
                    <div className="space-y-4">

                      <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" value={data.name} onChange={e => setData('name', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="John Doe" required />
                        {errors.name && <p className="text-red-500 text-xs mt-1">{errors.name}</p>}
                      </div>

                      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                          <label className="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                          <input type="email" value={data.email} onChange={e => setData('email', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="john@example.com" required />
                          {errors.email && <p className="text-red-500 text-xs mt-1">{errors.email}</p>}
                        </div>
                        <div>
                          <label className="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                          <input type="tel" value={data.phone} onChange={e => setData('phone', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="(555) 123-4567" required />
                          {errors.phone && <p className="text-red-500 text-xs mt-1">{errors.phone}</p>}
                        </div>
                      </div>

                      <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <input type="text" value={data.address} onChange={e => setData('address', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="123 Main St, Apt 4B" required />
                        {errors.address && <p className="text-red-500 text-xs mt-1">{errors.address}</p>}
                      </div>

                      <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">City</label>
                        <input type="text" value={data.city} onChange={e => setData('city', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="New York" required />
                        {errors.city && <p className="text-red-500 text-xs mt-1">{errors.city}</p>}
                      </div>

                    </div>

                    
                  </div>

           
                  <div className="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <div className="flex items-center justify-between mb-4">
                      <h2 className="text-xl font-bold text-gray-900 flex items-center gap-2">
                        Shipping Address
                      </h2>
                      <label className="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" checked={sameAsContact} onChange={(e) => setSameAsContact(e.target.checked)} className="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500" />
                        <span className="text-sm font-medium text-gray-700">Same as Contact Information</span>
                      </label>
                    </div>

                    {!sameAsContact && (
                      <div className="space-y-4 animate-fadeIn">
                        <div>
                          <label className="block text-sm font-medium text-gray-700 mb-1">Shipping Name</label>
                          <input type="text" value={data.shipping_name} onChange={e => setData('shipping_name', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="Jane Smith" required={!sameAsContact} />
                          {errors.shipping_name && <p className="text-red-500 text-xs mt-1">{errors.shipping_name}</p>}
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                          <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">Shipping Email</label>
                            <input type="email" value={data.shipping_email} onChange={e => setData('shipping_email', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="jane@example.com" required={!sameAsContact} />
                            {errors.shipping_email && <p className="text-red-500 text-xs mt-1">{errors.shipping_email}</p>}
                          </div>
                          <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">Shipping Phone</label>
                            <input type="tel" value={data.shipping_phone} onChange={e => setData('shipping_phone', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="(555) 987-6543" required={!sameAsContact} />
                            {errors.shipping_phone && <p className="text-red-500 text-xs mt-1">{errors.shipping_phone}</p>}
                          </div>
                        </div>
                        <div>
                          <label className="block text-sm font-medium text-gray-700 mb-1">Shipping Address</label>
                          <input type="text" value={data.shipping_address} onChange={e => setData('shipping_address', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="456 Oak Ave" required={!sameAsContact} />
                          {errors.shipping_address && <p className="text-red-500 text-xs mt-1">{errors.shipping_address}</p>}
                        </div>
                        <div>
                          <label className="block text-sm font-medium text-gray-700 mb-1">Shipping City</label>
                          <input type="text" value={data.shipping_city} onChange={e => setData('shipping_city', e.target.value)} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all" placeholder="Los Angeles" required={!sameAsContact} />
                          {errors.shipping_city && <p className="text-red-500 text-xs mt-1">{errors.shipping_city}</p>}
                        </div>
                      </div>
                    )}

                    <div className="mt-4">
                      <label className="block text-sm font-medium text-gray-700 mb-1">Order Note (Optional)</label>
                      <textarea value={data.note} onChange={e => setData('note', e.target.value)} rows="3" className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition-all resize-none" placeholder="Leave the package at the back door..."></textarea>
                      {errors.note && <p className="text-red-500 text-xs mt-1">{errors.note}</p>}
                    </div>
                  </div>
                </div>

         
                <div className="lg:col-span-5">
                  <div className="bg-white p-6 rounded-xl border border-gray-200 shadow-sm sticky top-24">
                    <h2 className="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100 flex items-center gap-2">
                      Order Summary
                    </h2>
                    
                    <div className="space-y-4 mb-6 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                      {cartItems.map((item) => {
                        const uniqueKey = item.variant_id ? `${item.id}_${item.variant_id}` : `${item.id}`;
                        const imageUrl = item.image_url || (item.image ? `/storage/${item.image}` : '/default/noimage.png');
                        return (
                          <div key={uniqueKey} className="flex gap-3">
                            <div className="w-16 h-16 bg-gray-50 rounded-lg border border-gray-200 flex-shrink-0 overflow-hidden">
                              <img src={imageUrl} alt={item.name} className="w-full h-full object-contain p-1" />
                            </div>
                            <div className="flex-1 min-w-0">
                              <p className="text-sm font-semibold text-gray-900 truncate">{item.name}</p>
                              {item.variant_name && <p className="text-xs text-gray-500 mt-0.5">Variant: {item.variant_name}</p>}
                              <p className="text-xs text-gray-500 mt-0.5">Qty: {item.quantity}</p>
                            </div>
                            <div className="text-sm font-bold text-gray-900 whitespace-nowrap">
                              {formatPrice(item.price * item.quantity)}
                            </div>
                          </div>
                        );
                      })}
                    </div>

                    <div className="space-y-3 mb-6 pt-4 border-t border-gray-100">
                      <div className="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span className="font-medium">{formatPrice(subtotal)}</span>
                      </div>
                      <div className="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span className="font-medium">
                          {shipping === 0 ? <span className="text-green-600 font-semibold">Free</span> : formatPrice(shipping)}
                        </span>
                      </div>
                      
                      {discount > 0 && (
                        <div className="flex justify-between text-green-600 font-medium">
                          <span>Discount ({appliedCoupon?.code})</span>
                          <span>- {formatPrice(discount)}</span>
                        </div>
                      )}

                      <div className="flex justify-between items-center pt-3 border-t border-gray-200">
                        <span className="text-lg font-bold text-gray-900">Total</span>
                        <span className="text-2xl font-extrabold text-teal-700">{formatPrice(total)}</span>
                      </div>
                    </div>

                    <div className="mb-6">
                      <h3 className="text-sm font-bold text-gray-900 mb-3">Payment Method</h3>
                      <div className="space-y-2">
                        <label className={`flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition-all ${paymentMethod === 'cod' ? 'border-teal-500 bg-teal-50' : 'border-gray-200 hover:border-teal-300'}`}>
                          <input type="radio" name="payment_method" value="cod" checked={paymentMethod === 'cod'} onChange={(e) => setPaymentMethod(e.target.value)} className="w-4 h-4 text-teal-600 focus:ring-teal-500" />
                          <span className="text-sm font-medium text-gray-900 flex items-center gap-2">💵 Cash on Delivery</span>
                        </label>
                        <label className={`flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition-all ${paymentMethod === 'card' ? 'border-teal-500 bg-teal-50' : 'border-gray-200 hover:border-teal-300'}`}>
                          <input type="radio" name="payment_method" value="card" checked={paymentMethod === 'card'} onChange={(e) => setPaymentMethod(e.target.value)} className="w-4 h-4 text-teal-600 focus:ring-teal-500" />
                          <span className="text-sm font-medium text-gray-900 flex items-center gap-2">💳 Credit / Debit Card</span>
                        </label>
                      </div>
                    </div>

                    <button type="submit" disabled={processing} className="w-full bg-teal-600 hover:bg-teal-700 text-white text-center py-3.5 rounded-lg font-bold transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                      {processing ? (
                        <><svg className="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle><path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...</>
                      ) : (
                        <><svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg> Place Order</>
                      )}
                    </button>

                    <div className="mt-4 flex items-center justify-center gap-2 text-xs text-gray-500">
                      <svg className="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                      Secure 256-bit SSL Encrypted Checkout
                    </div>
                  </div>
                </div>

              </div>
            </form>
          </div>
        </section>
      </FrontLayout>
    </>
  );
}