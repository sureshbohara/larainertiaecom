import React, { useState } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import { FiSearch, FiShoppingCart, FiUser, FiPackage, FiArrowRight } from 'react-icons/fi';
import { useCart } from '../../Context/CartContext';
import AuthModal from './AuthModal';

export default function Header() {
  const { setting, auth } = usePage().props;
  const { cartItems } = useCart();
  const [search, setSearch] = useState('');
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [isAuthModalOpen, setIsAuthModalOpen] = useState(false);
  const user = auth?.user;
  const handleSearch = (e) => {
    e.preventDefault();
    if (search.trim()) {
      router.get('/search', { search: search.trim() }, { preserveState: true });
      setIsMobileMenuOpen(false); 
      setSearch('');
    }
  };
  const handleLogout = () => {
    router.post('/logout');
  };
  const openAuthModal = (mode) => {
    setIsAuthModalOpen(true);
    setIsMobileMenuOpen(false);
  };
  const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
  const logoUrl = setting?.logo ? `/storage/${setting.logo}` : '/default/noimage.png';

  return (
    <>
    <header className="bg-white shadow-md sticky top-0 z-40">
      <div className="max-w-7xl mx-auto px-4">
        <div className="flex items-center justify-between gap-4 lg:gap-8">

          <Link href="/" className="flex-shrink-0 group" aria-label={setting?.system_name || 'Home'}>
          <div className="relative">
            <img 
              src={logoUrl} 
              alt={setting?.system_name || 'Logo'} 
              className="h-16 lg:h-20 w-auto object-contain"
            />
          </div>
        </Link>

        <div className="flex-1 max-w-2xl hidden md:block">
          <form onSubmit={handleSearch} className="relative">
            <input
              type="text"
              placeholder="What are you looking for?"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              className="w-full px-6 py-3 pr-16 rounded-full border-2 border-gray-200 focus:outline-none focus:border-teal-400 focus:ring-4 focus:ring-teal-100 transition-all text-gray-700 placeholder-gray-400 text-lg"
            />
            <button 
              type="submit" 
              className="absolute right-2 top-1/2 transform -translate-y-1/2 bg-amber-400 hover:bg-amber-500 text-white p-2.5 rounded-full transition-colors duration-300"
            >
              <FiSearch className="w-5 h-5" />
            </button>
          </form>
        </div>

        <div className="flex items-center space-x-3 lg:space-x-6">
          <Link href="/cart" className="relative group">
          <div className="flex items-center">
            <div className="relative">
              <FiShoppingCart className="text-3xl text-gray-600 group-hover:text-teal-600 transition-colors" />
              {totalItems > 0 && (
                <span className="absolute -top-2 -right-2 bg-amber-400 text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center animate-bounce">
                  {totalItems > 9 ? '9+' : totalItems}
                </span>
                )}
            </div>
          </div>
        </Link>

        <Link 
          href="/track-order" 
          className="hidden lg:flex items-center space-x-2 text-gray-600 hover:text-teal-600 transition-colors group"
          title="Track Your Order"
        >
          <FiPackage className="text-2xl group-hover:scale-110 transition-transform" />
          <span className="font-medium">Track Order</span>
        </Link>

        {user ? (
          <Link 
            href="/account"
            className="hidden sm:flex items-center space-x-2 bg-gradient-to-r from-teal-400 to-cyan-400 hover:from-teal-500 hover:to-cyan-500 text-white px-6 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300"
          >
            <FiUser className="text-xl" />
            <span>Welcome, {user.name}</span>
            <FiArrowRight className="text-sm" />
          </Link>
          ) : (
          <button 
            onClick={() => openAuthModal('login')}
            className="hidden sm:flex items-center space-x-2 bg-gradient-to-r from-teal-400 to-cyan-400 hover:from-teal-500 hover:to-cyan-500 text-white px-6 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300"
          >
            <FiUser className="text-xl" />
            <span>Login / Register</span>
            <FiArrowRight className="text-sm" />
          </button>
          )}


          <button 
            className="lg:hidden p-2 text-gray-600 hover:text-teal-600"
            onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
          >
            <div className="w-6 h-0.5 bg-current mb-1.5"></div>
            <div className="w-6 h-0.5 bg-current mb-1.5"></div>
            <div className="w-6 h-0.5 bg-current"></div>
          </button>
        </div>
      </div>

      {isMobileMenuOpen && (
        <div className="md:hidden mt-4 pb-4 border-t pt-4">
          <form onSubmit={handleSearch} className="relative mb-4">
            <input
              type="text"
              placeholder="What are you looking for?"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              className="w-full px-6 py-3 pr-16 rounded-full border-2 border-gray-200 focus:outline-none focus:border-teal-400 text-gray-700"
            />
            <button 
              type="submit" 
              className="absolute right-2 top-1/2 transform -translate-y-1/2 bg-amber-400 text-white p-2.5 rounded-full"
            >
              <FiSearch className="w-5 h-5" />
            </button>
          </form>

          <div className="flex flex-col space-y-3">
            <Link 
              href="/track-order" 
              className="flex items-center space-x-2 text-gray-600 py-2"
              onClick={() => setIsMobileMenuOpen(false)}
            >
              <FiPackage className="text-xl" />
              <span>Track Order</span>
            </Link>
            {user ? (
              <Link 
                href="/account"
                className="flex items-center justify-center space-x-2 bg-gradient-to-r from-teal-400 to-cyan-400 text-white px-6 py-3 rounded-full font-semibold hover:opacity-90 transition-opacity"
                onClick={() => setIsMobileMenuOpen(false)}
              >
                <FiUser />
                <span>Welcome, {user.name}</span>
              </Link>
              ) : (
              <button 
                onClick={() => {
                  openAuthModal('login');
                }}
                className="flex items-center justify-center space-x-2 bg-gradient-to-r from-teal-400 to-cyan-400 text-white px-6 py-3 rounded-full font-semibold"
              >
                <FiUser />
                <span>Login / Register</span>
              </button>
              )}
            </div>
          </div>
          )}
    </div>
  </header>

  <AuthModal isOpen={isAuthModalOpen} onClose={() => setIsAuthModalOpen(false)} />
    </>
    );
}