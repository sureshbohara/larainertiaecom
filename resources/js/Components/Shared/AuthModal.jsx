import React, { useState } from 'react';
import { useForm, Link } from '@inertiajs/react';
import { FiX, FiEye, FiEyeOff, FiMail, FiLock, FiUser, FiPhone, FiMapPin, FiArrowRight } from 'react-icons/fi';

export default function AuthModal({ isOpen, onClose }) {
  if (!isOpen) return null;
  const [mode, setMode] = useState('login');
  const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
  });
  const [showLoginPassword, setShowLoginPassword] = useState(false);

  const registerForm = useForm({
    name: '',
    email: '',
    phone: '',
    address: '',
    password: '',
    password_confirmation: '',
  });
  const [showRegPassword, setShowRegPassword] = useState(false);
  const [showRegConfirmPassword, setShowRegConfirmPassword] = useState(false);

  const handleLoginSubmit = (e) => {
    e.preventDefault();
    loginForm.post('/login', {
      preserveScroll: true,
      onSuccess: () => {
        onClose();
        loginForm.reset();
      },
    });
  };
  const handleRegisterSubmit = (e) => {
    e.preventDefault();
    registerForm.post('/register', {
      preserveScroll: true,
      onSuccess: () => {
        onClose();
        registerForm.reset();
      },
    });
  };

  const inputClass = "w-full pl-11 pr-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100 transition-all text-gray-800 placeholder-gray-400 font-medium";
  const errorClass = "text-red-500 text-xs mt-1.5 flex items-center gap-1 font-medium pl-1";

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center p-4">

      <div 
        className="absolute inset-0 bg-gray-900/70 backdrop-blur-sm transition-opacity" 
        onClick={onClose}
      ></div>
      
      <div className="relative bg-white rounded-3xl shadow-2xl w-full max-w-md border border-gray-100 animate-fadeIn flex flex-col max-h-[90vh]">
        
        <button 
          onClick={onClose}
          className="absolute top-4 right-4 text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors p-2 rounded-full z-10"
          aria-label="Close modal"
        >
          <FiX className="w-5 h-5" />
        </button>

        <div className="overflow-y-auto p-6 md:p-8 custom-scrollbar">
          
          <div className="text-center mb-8">
            <h2 className="text-2xl font-bold text-gray-900 tracking-tight">
              {mode === 'login' ? 'Welcome Back' : 'Create Account'}
            </h2>
            <p className="text-gray-500 mt-2 text-sm">
              {mode === 'login' ? 'Enter your details to access your account' : 'Fill in your details to get started'}
            </p>
          </div>

          {mode === 'login' ? (
            <form onSubmit={handleLoginSubmit} className="space-y-5">
              <div>
                <div className="relative">
                  <FiMail className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <input
                    type="email"
                    aria-label="Email Address"
                    value={loginForm.data.email}
                    onChange={(e) => loginForm.setData('email', e.target.value)}
                    className={inputClass}
                    placeholder="Email Address"
                  />
                </div>
                {loginForm.errors.email && <p className={errorClass}><span>⚠️</span> {loginForm.errors.email}</p>}
              </div>
             
              <div>
                <div className="relative">
                  <FiLock className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <input
                    type={showLoginPassword ? 'text' : 'password'}
                    aria-label="Password"
                    value={loginForm.data.password}
                    onChange={(e) => loginForm.setData('password', e.target.value)}
                    className={`${inputClass} pr-12`}
                    placeholder="Password"
                  />
                  <button
                    type="button"
                    onClick={() => setShowLoginPassword(!showLoginPassword)}
                    className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-teal-600 transition-colors"
                    tabIndex="-1"
                    aria-label="Toggle password visibility"
                  >
                    {showLoginPassword ? <FiEyeOff className="w-5 h-5" /> : <FiEye className="w-5 h-5" />}
                  </button>
                </div>
                {loginForm.errors.password && <p className={errorClass}><span>⚠️</span> {loginForm.errors.password}</p>}
              </div>

              <div className="flex items-center justify-between pt-1">
                <label className="flex items-center gap-2.5 cursor-pointer group">
                  <input
                    type="checkbox"
                    checked={loginForm.data.remember}
                    onChange={(e) => loginForm.setData('remember', e.target.checked)}
                    className="w-4 h-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500 transition-colors"
                  />
                  <span className="text-sm text-gray-600 group-hover:text-gray-800 transition-colors font-medium">Remember me</span>
                </label>
              </div>

              <button
                type="submit"
                disabled={loginForm.processing}
                className="w-full bg-gradient-to-r from-teal-500 to-cyan-500 hover:from-teal-600 hover:to-cyan-600 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-teal-500/20 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center gap-2 mt-2"
              >
                {loginForm.processing ? (
                  <svg className="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                  </svg>
                ) : (
                  <>Sign In <FiArrowRight className="w-5 h-5" /></>
                )}
              </button>
            </form>
          ) : (
            <form onSubmit={handleRegisterSubmit} className="space-y-5">
              
            
              <div>
                <div className="relative">
                  <FiUser className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <input
                    type="text"
                    aria-label="Full Name"
                    value={registerForm.data.name}
                    onChange={(e) => registerForm.setData('name', e.target.value)}
                    className={inputClass}
                    placeholder="Full Name"
                  />
                </div>
                {registerForm.errors.name && <p className={errorClass}><span>⚠️</span> {registerForm.errors.name}</p>}
              </div>

            
              <div>
                <div className="relative">
                  <FiMail className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <input
                    type="email"
                    aria-label="Email Address"
                    value={registerForm.data.email}
                    onChange={(e) => registerForm.setData('email', e.target.value)}
                    className={inputClass}
                    placeholder="Email Address"
                  />
                </div>
                {registerForm.errors.email && <p className={errorClass}><span>⚠️</span> {registerForm.errors.email}</p>}
              </div>

         
              <div>
                <div className="relative">
                  <FiPhone className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <input
                    type="tel"
                    aria-label="Phone Number"
                    value={registerForm.data.phone}
                    onChange={(e) => registerForm.setData('phone', e.target.value)}
                    className={inputClass}
                    placeholder="Phone Number"
                  />
                </div>
                {registerForm.errors.phone && <p className={errorClass}><span>⚠️</span> {registerForm.errors.phone}</p>}
              </div>

    
              <div>
                <div className="relative">
                  <FiLock className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <input
                    type={showRegPassword ? 'text' : 'password'}
                    aria-label="Password"
                    value={registerForm.data.password}
                    onChange={(e) => registerForm.setData('password', e.target.value)}
                    className={`${inputClass} pr-12`}
                    placeholder="Password"
                  />
                  <button 
                    type="button" 
                    onClick={() => setShowRegPassword(!showRegPassword)} 
                    className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-teal-600 transition-colors" 
                    tabIndex="-1" 
                    aria-label="Toggle password visibility"
                  >
                    {showRegPassword ? <FiEyeOff className="w-5 h-5" /> : <FiEye className="w-5 h-5" />}
                  </button>
                </div>
                {registerForm.errors.password && <p className={errorClass}><span>⚠️</span> {registerForm.errors.password}</p>}
              </div>


              <div>
                <div className="relative">
                  <FiLock className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <input
                    type={showRegConfirmPassword ? 'text' : 'password'}
                    aria-label="Confirm Password"
                    value={registerForm.data.password_confirmation}
                    onChange={(e) => registerForm.setData('password_confirmation', e.target.value)}
                    className={`${inputClass} pr-12`}
                    placeholder="Confirm Password"
                  />
                  <button 
                    type="button" 
                    onClick={() => setShowRegConfirmPassword(!showRegConfirmPassword)} 
                    className="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-teal-600 transition-colors" 
                    tabIndex="-1" 
                    aria-label="Toggle confirm password visibility"
                  >
                    {showRegConfirmPassword ? <FiEyeOff className="w-5 h-5" /> : <FiEye className="w-5 h-5" />}
                  </button>
                </div>
                {registerForm.errors.password_confirmation && <p className={errorClass}><span>⚠️</span> {registerForm.errors.password_confirmation}</p>}
              </div>

              <button
                type="submit"
                disabled={registerForm.processing}
                className="w-full bg-gradient-to-r from-teal-500 to-cyan-500 hover:from-teal-600 hover:to-cyan-600 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-teal-500/20 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center gap-2 mt-2"
              >
                {registerForm.processing ? (
                  <svg className="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                  </svg>
                ) : (
                  <>Create Account <FiArrowRight className="w-5 h-5" /></>
                )}
              </button>
            </form>
          )}

    
          <div className="text-center mt-8 pt-6 border-t border-gray-100">
            {mode === 'login' ? (
              <p className="text-gray-600 text-sm">
                Don't have an account?{' '}
                <button onClick={() => setMode('register')} className="text-teal-600 hover:text-teal-700 font-bold hover:underline transition-colors">
                  Create account
                </button>
              </p>
            ) : (
              <p className="text-gray-600 text-sm">
                Already have an account?{' '}
                <button onClick={() => setMode('login')} className="text-teal-600 hover:text-teal-700 font-bold hover:underline transition-colors">
                  Sign in
                </button>
              </p>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}