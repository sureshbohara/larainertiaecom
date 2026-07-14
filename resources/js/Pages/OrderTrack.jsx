import React, { useState } from 'react';
import { Head, router, Link } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';
import { 
    FiSearch, FiBox, FiCalendar, FiMapPin, FiCheckCircle, 
    FiClock, FiLoader, FiAlertTriangle, FiInfo, FiArrowLeft, FiMail, FiPhone
} from 'react-icons/fi';
import { BiPackage } from 'react-icons/bi';
export default function OrderTrack({ order, trackingUpdates, statusSteps, pageTitle }) {
    const [orderNumber, setOrderNumber] = useState('');
    const handleSearch = (e) => {
        e.preventDefault();
        if (orderNumber.trim()) {
            router.get(`/track-order/${encodeURIComponent(orderNumber.trim())}`, {}, { 
                preserveState: true,
                preserveScroll: true 
            });
        }
    };
    const getStepStatus = (step, currentStatus, steps) => {
        const currentIndex = steps.indexOf(currentStatus);
        const stepIndex = steps.indexOf(step);
        if (stepIndex < currentIndex) return 'completed';
        if (stepIndex === currentIndex) return 'current';
        return 'pending';
    };
    return (
        <>
            <Head title={pageTitle || 'Track Order'} />
            <FrontLayout>
                <Breadcrumb items={[{ title: 'Home', url: '/' }, { title: 'Track Order', url: '' }]} />
                
                <section className="py-8 bg-white min-h-screen">
                    <div className="max-w-4xl mx-auto px-4">
                        
                        <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">

                            <div className="p-6 bg-gradient-to-br from-teal-50 to-cyan-50 border-b border-teal-100">
                                <div className="flex items-center gap-4">
                                    <div className="w-12 h-12 bg-teal-500 rounded-xl flex items-center justify-center text-white text-2xl flex-shrink-0 shadow-sm">
                                        <BiPackage />
                                    </div>
                                    <div>
                                        <h2 className="text-xl font-bold text-gray-900">Track Your Order</h2>
                                        <p className="text-gray-600 text-sm mt-1">Enter your order number to see real-time status updates.</p>
                                    </div>
                                </div>
                            </div>

                            <div className="p-6">

                                <form onSubmit={handleSearch} className="flex flex-col md:flex-row gap-4 items-end">
                                    <div className="flex-1 w-full">
                                        <label className="block text-sm font-semibold text-gray-700 mb-1.5">
                                            <FiInfo className="inline w-4 h-4 mr-1 text-teal-600" /> Order Number
                                        </label>
                                        <input 
                                            type="text" 
                                            value={orderNumber}
                                            onChange={(e) => setOrderNumber(e.target.value)}
                                            className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all text-gray-800 placeholder-gray-400"
                                            placeholder="e.g., ORD-20260630-001"
                                            required
                                        />
                                    </div>
                                    <button 
                                        type="submit" 
                                        className="w-full md:w-auto px-8 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-all shadow-sm hover:shadow-md flex items-center justify-center gap-2 h-[46px]"
                                    >
                                        <FiSearch className="w-5 h-5" /> Track
                                    </button>
                                </form>


                                <div className="mt-6 pt-4 border-t border-dashed border-gray-200">
                                    <div className="flex items-start gap-3">
                                        <FiInfo className="w-5 h-5 text-teal-600 mt-0.5 flex-shrink-0" />
                                        <div>
                                            <p className="text-sm font-semibold text-gray-800 mb-1">Where to find your order number?</p>
                                            <div className="flex flex-wrap gap-4 text-sm text-gray-600">
                                                <span className="flex items-center gap-1.5"><FiMail className="text-gray-400" /> Check your confirmation email</span>
                                                <span className="flex items-center gap-1.5"><FiBox className="text-gray-400" /> View in your order history</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

            
                        {orderNumber && !order && (
                            <div className="bg-amber-50 border border-amber-200 text-amber-800 rounded-lg p-4 flex items-center gap-3 mb-6">
                                <FiAlertTriangle className="w-5 h-5 flex-shrink-0" />
                                <div>
                                    <p className="font-semibold">Order not found!</p>
                                    <p className="text-sm">Please check the order number and try again.</p>
                                </div>
                            </div>
                        )}

         
                        {order && (
                            <div className="space-y-6">
                            
                                <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                    <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 pb-4 border-b border-gray-100">
                                        <div>
                                            <h3 className="text-xl font-bold text-gray-900">Order {order.order_number}</h3>
                                            <p className="text-gray-500 text-sm mt-1 flex items-center gap-1.5">
                                                <FiCalendar className="w-4 h-4" /> Placed on {new Date(order.created_at).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })}
                                            </p>
                                        </div>
                                        <span className={`px-4 py-1.5 rounded-full text-sm font-bold uppercase tracking-wide ${
                                            order.status === 'delivered' ? 'bg-green-100 text-green-700' :
                                            order.status === 'pending' ? 'bg-amber-100 text-amber-700' :
                                            'bg-blue-100 text-blue-700'
                                        }`}>
                                            {order.status}
                                        </span>
                                    </div>

                      
                                    <h4 className="font-semibold text-gray-900 mb-3">Order Items</h4>
                                    <div className="overflow-x-auto mb-6">
                                        <table className="w-full text-left border-collapse">
                                            <thead>
                                                <tr className="border-b border-gray-200 text-xs uppercase text-gray-500 tracking-wider">
                                                    <th className="pb-3 font-semibold">Product</th>
                                                    <th className="pb-3 font-semibold">Price</th>
                                                    <th className="pb-3 font-semibold">Qty</th>
                                                    <th className="pb-3 font-semibold text-right">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody className="divide-y divide-gray-100">
                                                {order.orderDetails.map((item, idx) => (
                                                    <tr key={idx} className="hover:bg-gray-50 transition-colors">
                                                        <td className="py-4">
                                                            <div className="flex items-center gap-3">
                                                                {item.product_image ? (
                                                                    <img src={`/storage/${item.product_image}`} alt={item.product_name} className="w-12 h-12 rounded-lg object-cover border border-gray-200" />
                                                                ) : (
                                                                    <div className="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400"><FiBox /></div>
                                                                )}
                                                                <div>
                                                                    <p className="font-medium text-gray-900">{item.product_name}</p>
                                                                    {item.product_sku && <p className="text-xs text-gray-500">SKU: {item.product_sku}</p>}
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td className="py-4 text-gray-600">${Number(item.price).toFixed(2)}</td>
                                                        <td className="py-4 text-gray-600">{item.quantity}</td>
                                                        <td className="py-4 text-right font-semibold text-gray-900">${Number(item.total).toFixed(2)}</td>
                                                    </tr>
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>

                                    <div className="grid grid-cols-1 md:grid-cols-2 gap-8 pt-4 border-t border-gray-100">
                                        {/* Shipping Address */}
                                        <div>
                                            <h4 className="font-semibold text-gray-900 mb-2 flex items-center gap-2">
                                                <FiMapPin className="text-teal-600" /> Shipping Address
                                            </h4>
                                            <div className="text-sm text-gray-600 space-y-1 bg-gray-50 p-4 rounded-lg">
                                                <p className="font-semibold text-gray-900">{order.shipping_name}</p>
                                                <p>{order.shipping_address}</p>
                                                <p>{order.shipping_city}, {order.shipping_state} {order.shipping_zip}</p>
                                                <p>{order.shipping_country}</p>
                                                <p className="flex items-center gap-1.5 mt-2"><FiPhone className="w-3.5 h-3.5" /> {order.shipping_phone}</p>
                                            </div>
                                        </div>

                                        {/* Order Summary */}
                                        <div>
                                            <h4 className="font-semibold text-gray-900 mb-2">Order Summary</h4>
                                            <div className="bg-gray-50 p-4 rounded-lg space-y-2 text-sm">
                                                <div className="flex justify-between text-gray-600">
                                                    <span>Subtotal</span>
                                                    <span>${Number(order.subtotal).toFixed(2)}</span>
                                                </div>
                                                {order.tax_amount > 0 && (
                                                    <div className="flex justify-between text-gray-600">
                                                        <span>Tax</span>
                                                        <span>${Number(order.tax_amount).toFixed(2)}</span>
                                                    </div>
                                                )}
                                                {order.shipping_amount > 0 && (
                                                    <div className="flex justify-between text-gray-600">
                                                        <span>Shipping</span>
                                                        <span>${Number(order.shipping_amount).toFixed(2)}</span>
                                                    </div>
                                                )}
                                                {order.discount_amount > 0 && (
                                                    <div className="flex justify-between text-green-600 font-medium">
                                                        <span>Discount</span>
                                                        <span>-${Number(order.discount_amount).toFixed(2)}</span>
                                                    </div>
                                                )}
                                                <div className="flex justify-between pt-3 border-t border-gray-200 text-base font-bold text-gray-900">
                                                    <span>Total</span>
                                                    <span>${Number(order.total).toFixed(2)}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                           
                                <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                    <h3 className="text-lg font-bold text-gray-900 mb-6">Order Status</h3>
                                    <div className="relative pl-8 md:pl-12">
                                        {statusSteps.map((step, index) => {
                                            const status = getStepStatus(step, order.status, statusSteps);
                                            const update = trackingUpdates?.find(u => u.status === step);
                                            
                                            return (
                                                <div key={step} className="relative flex items-start mb-8 last:mb-0">
                                               
                                                    <div className={`absolute left-0 md:left-2 w-8 h-8 md:w-10 md:h-10 rounded-full flex items-center justify-center text-white z-10 shadow-sm transition-colors ${
                                                        status === 'completed' ? 'bg-green-500' :
                                                        status === 'current' ? 'bg-teal-500 animate-pulse' :
                                                        'bg-gray-300 text-gray-500'
                                                    }`}>
                                                        {status === 'completed' ? <FiCheckCircle className="w-5 h-5" /> :
                                                         status === 'current' ? <FiLoader className="w-5 h-5 animate-spin" /> :
                                                         <FiClock className="w-5 h-5" />}
                                                    </div>
                                                    
                                                  
                                                    {index < statusSteps.length - 1 && (
                                                        <div className={`absolute left-4 md:left-6 top-8 md:top-10 w-0.5 h-full -ml-px ${
                                                            status === 'completed' ? 'bg-green-500' : 'bg-gray-200'
                                                        }`} style={{ height: 'calc(100% + 16px)' }}></div>
                                                    )}

                                               
                                                    <div className="ml-6 flex-1 pt-1">
                                                        <p className={`font-semibold text-base ${status === 'pending' ? 'text-gray-400' : 'text-gray-900'}`}>
                                                            {step.charAt(0).toUpperCase() + step.slice(1)}
                                                        </p>
                                                        {update && (
                                                            <div className="mt-1">
                                                                <p className="text-sm text-gray-500">{update.date}</p>
                                                                <p className="text-sm text-gray-600 italic mt-0.5">{update.description}</p>
                                                            </div>
                                                        )}
                                                    </div>
                                                </div>
                                            );
                                        })}
                                    </div>
                                </div>

                                <Link href="/account" className="inline-flex items-center gap-2 text-teal-600 hover:text-teal-700 font-semibold transition-colors">
                                    <FiArrowLeft className="w-4 h-4" /> Back to My Orders
                                </Link>
                            </div>
                        )}

             
                        {!orderNumber && !order && (
                            <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                                <div className="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mx-auto mb-4 text-teal-500 text-4xl">
                                    <FiSearch />
                                </div>
                                <h3 className="text-xl font-bold text-gray-900 mb-2">Enter Your Order Number</h3>
                                <p className="text-gray-500 max-w-md mx-auto">
                                    Enter your order number in the search box above to track your order status and delivery updates in real-time.
                                </p>
                            </div>
                        )}

                    </div>
                </section>
            </FrontLayout>
        </>
    );
}