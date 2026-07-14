import React from 'react';
import { router } from '@inertiajs/react';
import { FiHome, FiPackage, FiUser, FiShield, FiLogOut } from 'react-icons/fi';

export default function AccountSidebar({ activeTab, setActiveTab }) {
    const handleLogout = () => router.post('/logout');

    const menuItems = [
        { id: 'dashboard', label: 'Dashboard', icon: <FiHome /> },
        { id: 'orders', label: 'My Orders', icon: <FiPackage /> },
        { id: 'profile', label: 'Profile Settings', icon: <FiUser /> },
        { id: 'password', label: 'Change Password', icon: <FiShield /> },
    ];

    return (
        <aside className="w-full md:w-64 flex-shrink-0">
            <div className="bg-teal-600 text-white rounded-xl shadow-sm p-4 md:sticky md:top-24">
                <nav className="flex flex-col gap-1">
                    {menuItems.map((item) => (
                        <button
                            key={item.id}
                            onClick={() => setActiveTab(item.id)}
                            className={`flex items-center gap-3 px-4 py-3 rounded-lg text-left transition-all duration-200 ${
                                activeTab === item.id ? 'bg-white/20 font-semibold text-white' : 'hover:bg-white/10 text-teal-50'
                            }`}
                        >
                            <span className="text-xl">{item.icon}</span>
                            {item.label}
                        </button>
                    ))}
                    <div className="border-t border-white/20 my-2"></div>
                    <button onClick={handleLogout} className="flex items-center gap-3 px-4 py-3 rounded-lg text-left hover:bg-red-500/20 text-red-100 hover:text-red-50 transition-all duration-200 w-full">
                        <span className="text-xl"><FiLogOut /></span> Logout
                    </button>
                </nav>
            </div>
        </aside>
    );
}