import React from 'react';
import { useForm } from '@inertiajs/react';
import { FiUser, FiMail, FiPhone, FiMapPin, FiCalendar, FiInfo } from 'react-icons/fi';
import toast from 'react-hot-toast';
export default function ProfileTab({ user }) {
    const { data, setData, post, processing, errors } = useForm({
        name: user.name || '',
        email: user.email || '',
        phone: user.phone || '',
        address: user.address || '',
    });
    const handleSubmit = (e) => {
        e.preventDefault();
        post('/account/profile', {
            preserveScroll: true,
            onSuccess: () => toast.success('Profile updated successfully!'),
            onError: () => toast.error('Please check the form for errors.'),
        });
    };
    const InputField = ({ label, name, type = "text", icon: Icon, placeholder, instruction, required = false, disabled = false }) => (
        <div>
            <label htmlFor={name} className="block text-sm font-semibold text-gray-700 mb-1.5">
                {label} {required && <span className="text-red-500">*</span>}
            </label>
            <div className="relative">
                <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <Icon className="h-5 w-5 text-gray-400" />
                </div>
                <input
                    type={type}
                    id={name}
                    name={name}
                    value={data[name]}
                    onChange={(e) => setData(name, e.target.value)}
                    disabled={disabled}
                    className={`w-full pl-11 pr-4 py-3 border rounded-xl transition-all duration-200 outline-none text-gray-800 placeholder-gray-400 ${
                        disabled 
                            ? 'bg-gray-100 border-gray-200 text-gray-500 cursor-not-allowed' 
                            : `bg-white border-gray-300 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 ${errors[name] ? 'border-red-500 focus:border-red-500 focus:ring-red-500/10' : 'hover:border-gray-400'}`
                    }`}
                    placeholder={placeholder}
                />
            </div>
            {errors[name] ? (
                <p className="text-red-500 text-xs mt-1.5 flex items-center gap-1 font-medium">
                    <span>⚠️</span> {errors[name]}
                </p>
            ) : instruction ? (
                <p className="text-gray-500 text-xs mt-1.5 flex items-center gap-1.5">
                    <FiInfo className="w-3.5 h-3.5 flex-shrink-0" /> {instruction}
                </p>
            ) : null}
        </div>
    );

    return (
        <div>
            <div className="mb-8">
                <h2 className="text-2xl font-bold text-gray-900">Profile Settings</h2>
                <p className="text-gray-500 mt-1">Manage your personal information and delivery preferences.</p>
            </div>
            
            <form onSubmit={handleSubmit} className="space-y-6">
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <InputField 
                        label="Full Name" 
                        name="name" 
                        icon={FiUser} 
                        placeholder="John Doe" 
                        instruction="As it appears on your official ID."
                        required 
                    />
                    <InputField 
                        label="Email Address" 
                        name="email" 
                        type="email" 
                        icon={FiMail} 
                        placeholder="john@example.com" 
                        instruction="Used for login and order notifications."
                        required 
                    />
                </div>

        
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <InputField 
                        label="Phone Number" 
                        name="phone" 
                        type="tel" 
                        icon={FiPhone} 
                        placeholder="+1 (555) 123-4567" 
                        instruction="Include country code for SMS delivery updates."
                    />
                    <div>
                        <label className="block text-sm font-semibold text-gray-700 mb-1.5">Member Since</label>
                        <div className="relative">
                            <div className="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <FiCalendar className="h-5 w-5 text-gray-400" />
                            </div>
                            <input 
                                type="text" 
                                value={new Date(user.created_at).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })} 
                                disabled 
                                className="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-500 cursor-not-allowed outline-none" 
                            />
                        </div>
                        <p className="text-gray-500 text-xs mt-1.5 flex items-center gap-1.5">
                            <FiInfo className="w-3.5 h-3.5 flex-shrink-0" /> Account creation date cannot be changed.
                        </p>
                    </div>
                </div>

    
                <div>
                    <label htmlFor="address" className="block text-sm font-semibold text-gray-700 mb-1.5">
                        Shipping Address
                    </label>
                    <div className="relative">
                        <div className="absolute top-3.5 left-3.5 pointer-events-none">
                            <FiMapPin className="h-5 w-5 text-gray-400" />
                        </div>
                        <textarea
                            id="address"
                            name="address"
                            value={data.address}
                            onChange={(e) => setData('address', e.target.value)}
                            rows="3"
                            className={`w-full pl-11 pr-4 py-3 border rounded-xl transition-all duration-200 outline-none text-gray-800 placeholder-gray-400 resize-none ${
                                errors.address 
                                    ? 'border-red-500 focus:border-red-500 focus:ring-4 focus:ring-red-500/10' 
                                    : 'bg-white border-gray-300 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 hover:border-gray-400'
                            }`}
                            placeholder="123 Main St, Apt 4B, New York, NY 10001"
                        />
                    </div>
                    {errors.address ? (
                        <p className="text-red-500 text-xs mt-1.5 flex items-center gap-1 font-medium">
                            <span>⚠️</span> {errors.address}
                        </p>
                    ) : (
                        <p className="text-gray-500 text-xs mt-1.5 flex items-center gap-1.5">
                            <FiInfo className="w-3.5 h-3.5 flex-shrink-0" /> This will be pre-filled as the default delivery address at checkout.
                        </p>
                    )}
                </div>

        
                <div className="pt-4 border-t border-gray-100">
                    <button 
                        type="submit" 
                        disabled={processing} 
                        className="inline-flex items-center justify-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5 disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none"
                    >
                        {processing ? (
                            <>
                                <svg className="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                                </svg>
                                Saving Changes...
                            </>
                        ) : (
                            <>
                                Save Changes
                            </>
                        )}
                    </button>
                </div>
            </form>
        </div>
    );
}