import React from 'react';
import { useForm } from '@inertiajs/react';
import { FiInfo } from 'react-icons/fi';
import toast from 'react-hot-toast';

export default function PasswordTab() {
    const { data, setData, post, processing, errors, reset } = useForm({
        current_password: '', 
        password: '', 
        password_confirmation: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/account/password', {
            preserveScroll: true,
            onSuccess: () => { 
                toast.success('Password changed successfully!'); 
                reset(); 
            },
            onError: () => toast.error('Please check the form for errors.'),
        });
    };
    return (
        <div>
            <h2 className="text-xl font-bold text-gray-900 mb-1">Change Password</h2>
            <p className="text-gray-500 mb-6">Ensure your account is using a strong, unique password.</p>
            
            <form onSubmit={handleSubmit} className="space-y-5">
                
                <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">Current Password *</label>
                    <input 
                        type="password" 
                        value={data.current_password} 
                        onChange={e => setData('current_password', e.target.value)} 
                        className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none" 
                        required 
                    />
                    {errors.current_password ? (
                        <p className="text-red-500 text-xs mt-1">⚠️ {errors.current_password}</p>
                    ) : (
                        <p className="text-gray-500 text-xs mt-1 flex items-center gap-1">
                            <FiInfo className="w-3.5 h-3.5 flex-shrink-0" /> Enter the password you currently use to log in.
                        </p>
                    )}
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">New Password *</label>
                        <input 
                            type="password" 
                            value={data.password} 
                            onChange={e => setData('password', e.target.value)} 
                            className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none" 
                            required 
                            minLength="6" 
                        />
                        {errors.password ? (
                            <p className="text-red-500 text-xs mt-1">⚠️ {errors.password}</p>
                        ) : (
                            <p className="text-gray-500 text-xs mt-1 flex items-center gap-1">
                                <FiInfo className="w-3.5 h-3.5 flex-shrink-0" /> Minimum 6 characters. Use letters, numbers, and symbols.
                            </p>
                        )}
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Confirm New Password *</label>
                        <input 
                            type="password" 
                            value={data.password_confirmation} 
                            onChange={e => setData('password_confirmation', e.target.value)} 
                            className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none" 
                            required 
                        />
                        {errors.password_confirmation ? (
                            <p className="text-red-500 text-xs mt-1">⚠️ {errors.password_confirmation}</p>
                        ) : (
                            <p className="text-gray-500 text-xs mt-1 flex items-center gap-1">
                                <FiInfo className="w-3.5 h-3.5 flex-shrink-0" /> Must match the new password exactly.
                            </p>
                        )}
                    </div>
                </div>

                <div className="bg-teal-50 border border-teal-100 rounded-lg p-3 flex items-start gap-2">
                    <FiInfo className="w-4 h-4 text-teal-600 mt-0.5 flex-shrink-0" />
                    <p className="text-xs text-teal-700">
                        <strong>Security Tip:</strong> For maximum security, avoid using passwords that you use on other websites.
                    </p>
                </div>

                <button 
                    type="submit" 
                    disabled={processing} 
                    className="bg-teal-600 hover:bg-teal-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md disabled:opacity-70 disabled:cursor-not-allowed"
                >
                    {processing ? 'Updating...' : 'Update Password'}
                </button>
            </form>
        </div>
    );
}