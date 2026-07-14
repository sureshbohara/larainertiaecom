import React, { useState, useEffect } from 'react';
import { Head, usePage } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';
import AccountSidebar from '../Components/Account/AccountSidebar';
import DashboardTab from '../Components/Account/DashboardTab';
import OrdersTab from '../Components/Account/OrdersTab';
import ProfileTab from '../Components/Account/ProfileTab';
import PasswordTab from '../Components/Account/PasswordTab';
import toast from 'react-hot-toast';

export default function Account({ user, totalOrders, pendingOrders, totalSpent, orders, orderStats }) {
    const [activeTab, setActiveTab] = useState('dashboard');
    const { flash } = usePage().props;
    useEffect(() => {
        if (flash?.success) {
            toast.success(flash.success);
        }
    }, [flash]);
    const renderTab = () => {
        switch (activeTab) {
            case 'dashboard': return <DashboardTab user={user} totalOrders={totalOrders} pendingOrders={pendingOrders} totalSpent={totalSpent} orderStats={orderStats} />;
            case 'orders': return <OrdersTab orders={orders} />;
            case 'profile': return <ProfileTab user={user} />;
            case 'password': return <PasswordTab />;
            default: return <DashboardTab />;
        }
    };
    return (
        <>
            <Head title="My Account" />
            <FrontLayout>
                <Breadcrumb items={[{ title: 'Home', url: '/' }, { title: 'My Account', url: '' }]} />
                 <section className="py-8 bg-white">
                <div className="max-w-7xl mx-auto px-4">
                    <div className="flex flex-col md:flex-row gap-8">
             
                        <AccountSidebar activeTab={activeTab} setActiveTab={setActiveTab} />
                        
                        <div className="flex-1 bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">
                            {renderTab()}
                        </div>
                    </div>
                </div>
            </section>
            </FrontLayout>
        </>
    );
}