import React from 'react';
import { Link } from '@inertiajs/react';
import { FiMapPin } from 'react-icons/fi';

export default function OrdersTab({ orders }) {
    if (!orders.data || orders.data.length === 0) {
        return (
            <div className="text-center py-12">
                <div className="text-6xl text-gray-300 mb-4">📦</div>
                <h3 className="text-xl font-bold text-gray-900 mb-2">No orders yet</h3>
                <Link href="/" className="inline-block bg-teal-600 text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-teal-700 transition-colors">Start Shopping</Link>
            </div>
        );
    }

    return (
        <div className="space-y-6">
            <h2 className="text-xl font-bold text-gray-900">My Orders</h2>
            <div className="overflow-x-auto">
                <table className="w-full text-left border-collapse">
                    <thead>
                        <tr className="border-b border-gray-200 text-sm text-gray-500 uppercase tracking-wider">
                            <th className="pb-3 font-semibold">Order ID</th>
                            <th className="pb-3 font-semibold">Date</th>
                            <th className="pb-3 font-semibold">Items</th>
                            <th className="pb-3 font-semibold">Status</th>
                            <th className="pb-3 font-semibold">Total</th>
                            <th className="pb-3 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-gray-100">
                        {orders.data.map((order) => (
                            <tr key={order.id} className="hover:bg-gray-50 transition-colors">
                                <td className="py-4 font-medium text-gray-900">#{order.order_number}</td>
                                <td className="py-4 text-gray-600">{new Date(order.created_at).toLocaleDateString()}</td>
                                <td className="py-4 text-gray-600">{order.order_details_count} items</td>
                                <td className="py-4">
                                    <span className={`px-3 py-1 rounded-full text-xs font-bold uppercase ${order.status === 'delivered' ? 'bg-green-100 text-green-700' : order.status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700'}`}>
                                        {order.status}
                                    </span>
                                </td>
                                <td className="py-4 font-bold text-gray-900">${Number(order.total).toFixed(2)}</td>
                                <td className="py-4 text-right">
                                    <Link href={`/track-order/${order.order_number}`} className="inline-flex items-center gap-1 text-teal-600 hover:text-teal-700 font-medium text-sm">
                                        <FiMapPin /> Track
                                    </Link>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
            
       
            {orders.links.length > 3 && (
                <div className="flex justify-center gap-2 mt-6 flex-wrap">
                    {orders.links.map((link, index) => (
                        link.url ? (
                            <Link key={index} href={link.url} className={`px-4 py-2 rounded-lg text-sm font-medium transition-colors ${link.active ? 'bg-teal-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'}`} dangerouslySetInnerHTML={{ __html: link.label }} />
                        ) : (
                            <span key={index} className="px-4 py-2 rounded-lg text-sm font-medium text-gray-400 bg-gray-50" dangerouslySetInnerHTML={{ __html: link.label }}></span>
                        )
                    ))}
                </div>
            )}
        </div>
    );
}