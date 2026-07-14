import React from 'react';
import { FiBox, FiClock, FiDollarSign } from 'react-icons/fi';
import { Line } from 'react-chartjs-2';
import { Chart as ChartJS, CategoryScale, LinearScale, PointElement, LineElement, Tooltip } from 'chart.js';

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Tooltip);

export default function DashboardTab({ user, totalOrders, pendingOrders, totalSpent, orderStats }) {
    const chartData = {
        labels: orderStats.map(stat => stat.month),
        datasets: [{
            label: 'Orders',
            data: orderStats.map(stat => stat.count),
            borderColor: 'rgb(13, 148, 136)', 
            backgroundColor: 'rgba(13, 148, 136, 0.1)',
            tension: 0.4,
            fill: true,
        }],
    };

    return (
        <div className="space-y-6">
            <div className="bg-teal-50 border border-teal-100 rounded-xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 className="text-2xl font-bold text-gray-900">Hello, {user.name}! 👋</h2>
                    <p className="text-gray-600 mt-1">
                        {totalOrders > 0 ? `You have ${pendingOrders} pending order(s) and ${totalOrders} total orders.` : 'Welcome! Start shopping to see your orders here.'}
                    </p>
                </div>
                <div className="text-right text-sm text-gray-500">
                    <p>{new Date().toLocaleDateString('en-US', { weekday: 'long' })}</p>
                    <p>{new Date().toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })}</p>
                </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <StatCard icon={<FiBox />} title="Total Orders" value={totalOrders} color="text-teal-600" />
                <StatCard icon={<FiClock />} title="Pending" value={pendingOrders} color="text-amber-500" />
                <StatCard icon={<FiDollarSign />} title="Total Spent" value={`$${Number(totalSpent).toFixed(2)}`} color="text-green-600" />
            </div>

            <div className="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <h3 className="text-lg font-bold text-gray-900 mb-4">Order Summary (Last 6 Months)</h3>
                <Line data={chartData} options={{ responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }} />
            </div>
        </div>
    );
}

function StatCard({ icon, title, value, color }) {
    return (
        <div className="bg-white border border-gray-200 rounded-xl p-6 text-center shadow-sm hover:shadow-md transition-shadow">
            <div className={`text-3xl mb-3 flex justify-center ${color}`}>{icon}</div>
            <h4 className="text-gray-500 text-sm font-medium mb-1">{title}</h4>
            <p className={`text-2xl font-bold ${color}`}>{value}</p>
        </div>
    );
}