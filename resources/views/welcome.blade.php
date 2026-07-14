resources/js/
├── app.jsx                      # Main entry point (Inertia setup)
├── bootstrap.js                 # Axios setup
│
├── Pages/                   
│    ├── Home.jsx                # Homepage
│    ├── ProductDetails.jsx      # Product details page
│    ├── Cart.jsx                # Cart page
│    ├── Checkout.jsx            # Checkout page
│    ├── About.jsx               # About us page
│    ├── Contact.jsx             # Contact us page
│    ├── Login.jsx               # Login page
│    └── Register.jsx            # Register page
│
├── Layouts/                     # Page Wrappers (Header + Content + Footer)
│    ├── FrontLayout.jsx         # Main website ko layout (Logged in & Guest)
│    └── GuestLayout.jsx         # Login/Register ko lagi (No header/footer)
│
├── Components/                  #  Reusable UI components
│    ├── Shared/                 # Common UI parts
│    │    ├── Header.jsx
│    │    ├── Navbar.jsx
│    │    └── Footer.jsx
│    │
│    ├── HomeSections/           # Homepage specific sections
│    │    ├── BannerSection.jsx
│    │    ├── CategorySection.jsx
│    │    ├── BrandSection.jsx
│    │    ├── PopularProductSection.jsx
│    │    └── LatestProductSection.jsx,TrustBannerAndGenderSection.jsx
│    │
│    ├── ProductCard.jsx         # Product card (Home, Category Used)
│    └── CartItem.jsx            # Single cart item
│
├── Hooks/                       # Custom React Hooks (Reusable Logic)
│    ├── useCart.js              # Cart add/remove/update logic
│    └── useDebounce.js          # Search bar 
│
├── Context/                     # Global State Management
│    └── CartContext.jsx         # Cart items globally manage
│
├── Utils/                       #  Helper functions & Constants
│    ├── helpers.js              # formatPrice(), formatDate()
│    └── constants.js            # Status codes, Roles, etc.
│
└── css/                         # Styling
└── app.css                 # Tailwind/CSS imports




# ============================================
# STEP 1: INSTALLATION COMMANDS 
# ============================================

# Laravel project
cd your-project-folder

# Inertia server-side install
composer require inertiajs/inertia-laravel

# React dependencies
npm install @inertiajs/react react react-dom

# Vite React plugin
npm install @vitejs/plugin-react --save-dev

# Tailwind CSS
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
npm install react-icons
npm install swiper
npm install react-hot-toast


# Optional packages
npm install react-icons axios

# Inertia middleware
php artisan inertia:middleware

# Development run
npm run dev
php artisan serve


# ============================================
# STEP 2: vite.config.js (Project root)
# ============================================
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.jsx',
            refresh: true,
       }),
        react(),
   ],
});


// ============================================
// STEP 3: tailwind.config.js (Project root)
// ============================================

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.jsx",
    ],
    theme: {
        extend: {},
   },
   plugins: [],
}


// ============================================
// STEP 4: postcss.config.js (Project root)
// ============================================

export default {
    plugins: {
        tailwindcss: {},
        autoprefixer: {},
   },
}

/* ============================================
   STEP 5: resources/css/app.css
   ============================================ */

@tailwind base;
@tailwind components;
@tailwind utilities;

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}


<!-- ============================================
STEP 6: resources/views/app.blade.php
============================================ -->

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
@viteReactRefresh
@vite(['resources/js/app.jsx', 'resources/css/app.css'])
@inertiaHead
</head>
<body>
@inertia
</body>
</html>


// ============================================
// STEP 7: resources/js/bootstrap.js
// ============================================

import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';


// ============================================
// STEP 8: resources/js/app.jsx
// ============================================

import './bootstrap';
import '../css/app.css';
import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { CartProvider } from './Context/CartContext';
import { Toaster } from 'react-hot-toast'; 

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
 title: (title) => `${title} - ${appName}`,
 resolve: (name) => resolvePageComponent(`./Pages/${name}.jsx`, import.meta.glob('./Pages/**/*.jsx')),
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(
            <CartProvider>
                <App {...props} />
                <Toaster position="top-right" /> {/* Toaster थप्नुहोस् */}
            </CartProvider>
        );
    },
    progress: {
        color: '#4B5563',
    },
});



// ============================================
// STEP 9: bootstrap/app.php (Laravel 11)
// ============================================

->withMiddleware(function (Middleware $middleware) {
    $middleware->web(append: [
        \App\Http\Middleware\HandleInertiaRequests::class,
   ]);
})



// ============================================
// STEP 10: resources/js/Layouts/FrontLayout.jsx
// ============================================

import React from 'react';
import Header from '../Components/Shared/Header';
import Navbar from '../Components/Shared/Navbar';
import Footer from '../Components/Shared/Footer';

export default function FrontLayout({ children }) {
    return (
        <>
        <Header />
        <Navbar />
        <main className="min-h-screen bg-gray-50">
        {children}
        </main>
        <Footer />
        </>
        );
   }



   // ============================================
// STEP 11: resources/js/Layouts/GuestLayout.jsx
// ============================================

   import React from 'react';

   export default function GuestLayout({ children }) {
    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
        <div className="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        {children}
        </div>
   </div>
   );
}


// ============================================
// STEP 12: resources/js/Components/Shared/Header.jsx
// ============================================

import React, { useState, useEffect } from 'react';
import { Link, usePage, router } from '@inertiajs/react';
import { FiSearch, FiShoppingCart, FiUser } from 'react-icons/fi';
import { useCart } from '../../Context/CartContext';
import { useDebounce } from '../../Hooks/useDebounce';

export default function Header() {
 const { auth } = usePage().props;
 const { cartItems } = useCart();
 const [search, setSearch] = useState('');
 const debouncedSearch = useDebounce(search, 500);

 useEffect(() => {
  if (debouncedSearch) {
   router.get('/search', { q: debouncedSearch }, { preserveState: true });
}
}, [debouncedSearch]);


 const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);

 return (
  <header className="bg-white shadow-sm sticky top-0 z-50">
  <div className="container mx-auto px-4 py-4 flex items-center justify-between gap-4">
  <Link href="/" className="text-2xl font-bold text-blue-600 whitespace-nowrap">
  MyStore
  </Link>

  <div className="flex-1 max-w-xl mx-8 hidden md:block">
  <div className="relative">
  <input
  type="text"
  placeholder="Search products..."
  value={search}
  onChange={(e) => setSearch(e.target.value)}
  className="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
  />
  <FiSearch className="absolute right-3 top-3 text-gray-400" />
  </div>
</div>

<div className="flex items-center space-x-6">
<Link href="/cart" className="relative">
<FiShoppingCart className="text-2xl text-gray-700" />
{totalItems > 0 && (
  <span className="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
  {totalItems}
  </span>
)}
</Link>

{auth?.user ? (
 <Link href="/dashboard">
 <FiUser className="text-2xl text-gray-700" />
 </Link>
 ) : (
 <Link href="/login">
 <FiUser className="text-2xl text-gray-700" />
 </Link>
)}
</div>
</div>
</header>
);
}

// ============================================
// STEP 13: resources/js/Components/Shared/Navbar.jsx
// ============================================

import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import { FiMenu, FiX } from 'react-icons/fi';

export default function Navbar() {
 const [isOpen, setIsOpen] = useState(false);

 const navLinks = [
  { name: 'Home', href: '/' },
  { name: 'Best Sellers', href: '/best-sellers' },
  { name: 'About Us', href: '/about-us' },
  { name: 'Contact Us', href: '/contact-us' },
  { name: 'FAQs', href: '/faqs' },
];

return (
  <nav className="bg-blue-600 text-white">
  <div className="container mx-auto px-4">
  <div className="flex justify-between items-center py-3">
  <ul className="hidden md:flex space-x-8">
  {navLinks.map((link) => (
       <li key={link.name}>
       <Link href={link.href} className="hover:text-blue-200">{link.name}</Link>
  </li>
  ))}
  </ul>
  <button className="md:hidden" onClick={() => setIsOpen(!isOpen)}>
  {isOpen ? <FiX size={24} /> : <FiMenu size={24} />}
  </button>
</div>

{isOpen && (
     <ul className="md:hidden flex flex-col space-y-2 pb-4">
     {navLinks.map((link) => (
       <li key={link.name} onClick={() => setIsOpen(false)}>
       <Link href={link.href} className="block hover:text-blue-200">{link.name}</Link>
  </li>
))}
     </ul>
)}
</div>
</nav>
);
}




// resources/js/Components/Shared/Footer.jsx

import React from 'react';
import { Link } from '@inertiajs/react';
import { FiPhone, FiMail, FiMapPin, FiFacebook, FiInstagram, FiYoutube, FiTiktok } from 'react-icons/fi';

export default function Footer() {
 return (
  <>
            {/* Newsletter Section */}
  <section className="relative py-16 px-4" style={{
    background: 'linear-gradient(135deg, #2d1b3a 0%, #1a3a4a 50%, #1a4a4a 100%)'
}}>
<div className="max-w-7xl mx-auto text-center">
<h2 className="text-3xl md:text-4xl font-bold text-white mb-4">
Join Our Fragrance Community
</h2>
<p className="text-gray-300 mb-8 max-w-2xl mx-auto">
Subscribe to get special offers, free giveaways, and exclusive deals on premium 
organic skincare and fragrances.
</p>

                    {/* Subscribe Form */}
<form className="max-w-md mx-auto relative">
<div className="flex items-center bg-white/10 backdrop-blur-sm rounded-full border border-white/20 overflow-hidden">
<input
type="email"
placeholder="Enter your email address"
className="flex-1 px-6 py-3 bg-transparent text-white placeholder-gray-400 outline-none"
/>
<button
type="submit"
className="px-8 py-3 bg-gradient-to-r from-cyan-400 to-teal-400 text-white font-semibold rounded-r-full hover:from-cyan-500 hover:to-teal-500 transition-all duration-300"
>
SUBSCRIBE
</button>
</div>
</form>
</div>
</section>

{/* Main Footer */}
   <footer 
   className="relative py-16 px-4"
   style={{
     background: 'linear-gradient(135deg, #1a0f2e 0%, #0f2a3a 50%, #0a2a2a 100%)'
}}
>
<div className="max-w-7xl mx-auto">
<div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

{/* Column 1: Logo & Description */}
 <div className="text-center lg:text-left">
 {/* Logo */}
  <div className="mb-4">
  <div className="inline-block p-4 border-2 border-cyan-400 rounded-full">
  <h1 className="text-4xl font-bold text-cyan-400 tracking-wider">CHF</h1>
  </div>
</div>
<h3 className="text-white text-lg mb-4 font-semibold">
CAROLINE'S HOUSE OF FRAGRANCES
</h3>
<p className="text-gray-400 text-sm leading-relaxed">
Every product is made in small batches by hand, using only premium organic oils and botanicals. 
No mass production—just pure, fresh luxury crafted just for you.
</p>
</div>

{/* Column 2: Quick Links */}
 <div>
 <h3 className="text-white text-lg font-semibold mb-4 border-b-2 border-cyan-400 inline-block pb-1">
 QUICK LINKS
</h3>
<ul className="space-y-3">
{['About Us', 'Contact', 'Shipping Info', 'Return Policy', 'Help & Support', "FAQ's"].map((link) => (
    <li key={link}>
    <Link 
    href="#" 
    className="text-gray-400 hover:text-cyan-400 transition-colors duration-300 text-sm"
    >
    {link}
    </Link>
</li>
))}
</ul>
</div>

                        {/* Column 3: Categories */}
<div>
<h3 className="text-white text-lg font-semibold mb-4 border-b-2 border-cyan-400 inline-block pb-1">
CATEGORIES
</h3>
<ul className="space-y-3">
{[
    'Perfumes & Fragrances',
    'Unisex Perfumes',
    'Arabic Perfumes',
    'Oud & Bakhoor',
    'Perfume Oils (Attar)',
    'Body & Hair Mists'
].map((category) => (
<li key={category}>
<Link 
href="#" 
className="text-gray-400 hover:text-cyan-400 transition-colors duration-300 text-sm"
>
{category}
</Link>
</li>
))}
</ul>
</div>

{/* Column 4: Contact Us */}
 <div>
 <h3 className="text-white text-lg font-semibold mb-4 border-b-2 border-cyan-400 inline-block pb-1">
 CONTACT US
</h3>
<ul className="space-y-4">
                                {/* Phone */}
<li className="flex items-start space-x-3">
<FiPhone className="text-cyan-400 mt-1 flex-shrink-0" />
<div className="text-gray-400 text-sm">
<p>+1-800-372-4726</p>
<p>+1-516-365-3000</p>
</div>
</li>

                                {/* Email */}
<li className="flex items-start space-x-3">
<FiMail className="text-cyan-400 mt-1 flex-shrink-0" />
<div className="text-gray-400 text-sm">
<p>customerservice@carolineshouseoffragrances.com</p>
<p>wholesale@carolineshouseoffragrances.com</p>
</div>
</li>

                                {/* Location */}
<li className="flex items-start space-x-3">
<FiMapPin className="text-cyan-400 mt-1 flex-shrink-0" />
<p className="text-gray-400 text-sm">New Orleans, LA</p>
</li>
</ul>

{/* Social Media Icons */}
  <div className="flex space-x-3 mt-6">
  {[FiFacebook, FiInstagram, FiYoutube, FiTiktok].map((Icon, index) => (
    <a
    key={index}
    href="#"
    className="w-10 h-10 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-cyan-400 hover:text-cyan-400 transition-all duration-300"
    >
    <Icon className="text-lg" />
    </a>
))}
</div>
</div>
</div>
</div>
</footer>

            {/* Bottom Bar */}
<div 
className="py-6 px-4 border-t border-gray-800"
style={{
     background: 'linear-gradient(135deg, #0f0a1a 0%, #0a1a2a 100%)'
}}
>
<div className="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">

                    {/* Copyright */}
<div className="text-gray-400 text-sm text-center md:text-left">
<p>© Copyright 2026 Caroline's House of Fragrances. Powered by <span className="text-cyan-400">EZ Web Solution</span></p>
</div>

{/* Payment Methods */}
     <div className="flex items-center space-x-4">
     <span className="text-gray-400 text-sm font-semibold">WE ACCEPT:</span>
     <div className="flex space-x-2">
                            {/* VISA */}
     <div className="bg-white px-3 py-1 rounded">
     <span className="text-blue-800 font-bold text-xs">VISA</span>
</div>
                            {/* PayPal */}
<div className="bg-blue-900 px-3 py-1 rounded">
<span className="text-white font-bold text-xs">PayPal</span>
</div>
                            {/* Mastercard */}
<div className="bg-gradient-to-r from-red-600 to-yellow-500 px-3 py-1 rounded">
<span className="text-white font-bold text-xs">MC</span>
</div>
</div>
</div>
</div>
</div>

            {/* Back to Top Button */}
<button
onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
className="fixed bottom-6 right-6 w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full shadow-lg flex items-center justify-center text-white hover:from-yellow-500 hover:to-orange-600 transition-all duration-300 z-50"
>
<svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 10l7-7m0 0l7 7m-7-7v18" />
</svg>
</button>
</>
);
}




// ============================================
// STEP 15: resources/js/Components/HomeSections/BannerSection.jsx
// ============================================

import React from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation, Pagination, Autoplay, EffectFade } from 'swiper/modules';
import { FiChevronLeft, FiChevronRight } from 'react-icons/fi';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';

export default function BannerSection({ banners }) {
 if (!banners || banners.length === 0) return null;

 return (
  <section className="relative w-full">
  <Swiper
  modules={[Navigation, Pagination, Autoplay, EffectFade]}
  spaceBetween={0}
  slidesPerView={1}
  navigation={{
     nextEl: '.swiper-button-next-custom',
     prevEl: '.swiper-button-prev-custom',
}}
pagination={{ clickable: true, el: '.swiper-pagination-custom' }}
autoplay={{ delay: 4000, disableOnInteraction: false }}
effect="fade"
fadeEffect={{ crossFade: true }}
loop={true}
className="w-full h-[400px] md:h-[500px] lg:h-[600px]"
>
{banners.map((banner) => (
     <SwiperSlide key={banner.id}>
     <div className="relative w-full h-full overflow-hidden">
     <img src={`/storage/${banner.image}`} alt={banner.title} className="absolute inset-0 w-full h-full object-cover" />
     <div className="absolute inset-0 bg-black/40"></div>
     <div className="absolute inset-0 flex flex-col items-center justify-center text-center px-4 z-10">
     <h2 className="text-white text-3xl md:text-5xl lg:text-6xl font-bold mb-4 drop-shadow-lg">
     {banner.title}
</h2>
{banner.description && (
    <p className="text-gray-200 text-lg md:text-xl max-w-2xl drop-shadow-md">{banner.description}</p>
)}
{banner.button_text && banner.button_link && (
    <a href={banner.button_link} className="mt-6 px-8 py-3 bg-cyan-400 text-gray-900 font-bold rounded-full hover:bg-cyan-300 transition-colors duration-300 shadow-lg">
    {banner.button_text}
    </a>
)}
</div>
</div>
</SwiperSlide>
))}

<div className="swiper-button-prev-custom absolute left-4 top-1/2 -translate-y-1/2 z-20 w-12 h-12 flex items-center justify-center bg-white/20 backdrop-blur-sm rounded-full text-white hover:bg-cyan-400 hover:text-gray-900 transition-all duration-300 cursor-pointer">
<FiChevronLeft className="text-2xl" />
</div>
<div className="swiper-button-next-custom absolute right-4 top-1/2 -translate-y-1/2 z-20 w-12 h-12 flex items-center justify-center bg-white/20 backdrop-blur-sm rounded-full text-white hover:bg-cyan-400 hover:text-gray-900 transition-all duration-300 cursor-pointer">
<FiChevronRight className="text-2xl" />
</div>
<div className="swiper-pagination-custom !bottom-6 z-20"></div>
</Swiper>


<style>{`
    .swiper-pagination-custom .swiper-pagination-bullet {
     width: 12px;
     height: 12px;
     background: rgba(255, 255, 255, 0.5);
     opacity: 1;
     transition: all 0.3s ease;
}
.swiper-pagination-custom .swiper-pagination-bullet-active {
     background: #22d3ee;
     width: 30px;
     border-radius: 6px;
}
`}</style>
</section>
);
}

// ============================================
// STEP 16: resources/js/Components/HomeSections/CategorySection.jsx
// ============================================

import React from 'react';
import { Link } from '@inertiajs/react';

export default function CategorySection({ categories }) {
    if (!categories || categories.length === 0) return null;

    return (
        <section className="py-12 bg-white">
        <div className="container mx-auto px-4">
        <h2 className="text-3xl font-bold text-center mb-8">Shop by Category</h2>
        <div className="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        {categories.map(category => (
         <Link
         key={category.id}
         href={`/search/${category.slug}`}
         className="text-center group"
         >
         <div className="bg-gray-100 rounded-full p-6 group-hover:bg-blue-100 transition">
         {category.image && (
           <img
           src={`/storage/${category.image}`}
           alt={category.name}
           className="w-16 h-16 mx-auto object-cover rounded-full"
           />
      )}
      </div>
      <p className="mt-2 font-semibold">{category.name}</p>
      </Link>
 ))}
</div>
</div>
</section>
);
}


// ============================================
// STEP 17: resources/js/Components/HomeSections/BrandSection.jsx
// ============================================

import React from 'react';

export default function BrandSection({ brands }) {
    if (!brands || brands.length === 0) return null;

    return (
        <section className="py-12 bg-gray-50">
        <div className="container mx-auto px-4">
        <h2 className="text-3xl font-bold text-center mb-8">Our Brands</h2>
        <div className="grid grid-cols-3 md:grid-cols-6 gap-4">
        {brands.map(brand => (
         <div key={brand.id} className="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
         {brand.image && (
            <img
            src={`/storage/${brand.image}`}
            alt={brand.name}
            className="w-full h-20 object-contain"
            />
       )}
       </div>
  ))}
</div>
</div>
</section>
);
}


// ============================================
// STEP 18: resources/js/Components/HomeSections/PopularProductSection.jsx
// ============================================

import React from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import { FiChevronLeft, FiChevronRight } from 'react-icons/fi';
import ProductCard from '../ProductCard';

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

export default function PopularProductSection({ products }) {
 if (!products || products.length === 0) return null;

 return (
  <section className="py-16 bg-white relative overflow-hidden">
  <div className="max-w-7xl mx-auto px-4">
  <div className="text-center mb-12">
  <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-3 tracking-wide">POPULAR PRODUCTS</h2>
  <div className="w-20 h-1 bg-cyan-400 mx-auto rounded-full"></div>
  </div>

  <div className="relative">
  <Swiper
  modules={[Navigation, Pagination, Autoplay]}
  spaceBetween={24}
  slidesPerView={1}
  breakpoints={{
       480: { slidesPerView: 2, spaceBetween: 20 },
       768: { slidesPerView: 3, spaceBetween: 24 },
       1024: { slidesPerView: 4, spaceBetween: 28 },
  }}
  navigation={{ nextEl: '.popular-button-next', prevEl: '.popular-button-prev' }}
  pagination={{ clickable: true, el: '.popular-pagination' }}
  autoplay={{ delay: 3500, disableOnInteraction: false, pauseOnMouseEnter: true }}
  loop={products.length > 4}
  className="pb-12 px-2"
  >
  {products.map((product) => (
       <SwiperSlide key={product.id} className="h-auto">
       <div className="h-full">
       <ProductCard product={product} />
       </div>
       </SwiperSlide>
  ))}
</Swiper>

<div className="popular-button-prev hidden md:flex absolute left-0 lg:-left-4 top-1/2 -translate-y-1/2 z-20 w-12 h-12 items-center justify-center bg-white border border-gray-200 rounded-full text-gray-700 hover:bg-cyan-400 hover:text-white hover:border-cyan-400 shadow-lg transition-all duration-300 cursor-pointer">
<FiChevronLeft className="text-2xl" />
</div>
<div className="popular-button-next hidden md:flex absolute right-0 lg:-right-4 top-1/2 -translate-y-1/2 z-20 w-12 h-12 items-center justify-center bg-white border border-gray-200 rounded-full text-gray-700 hover:bg-cyan-400 hover:text-white hover:border-cyan-400 shadow-lg transition-all duration-300 cursor-pointer">
<FiChevronRight className="text-2xl" />
</div>

<div className="popular-pagination md:hidden !bottom-0 z-20"></div>
</div>
</div>

<style>{`
                .popular-pagination .swiper-pagination-bullet {
                    width: 10px; height: 10px; background: #d1d5db; opacity: 1; transition: all 0.3s ease;
                }
                .popular-pagination .swiper-pagination-bullet-active {
                    background: #22d3ee; width: 28px; border-radius: 5px;
                }
`}</style>
</section>
);
}

// resources/js/Components/HomeSections/TrustBannerAndGenderSection.jsx

import React from 'react';
import { Link } from '@inertiajs/react';
import { FiLock, FiCheckCircle, FiTruck, FiBookOpen } from 'react-icons/fi';

export default function TrustBannerAndGenderSection() {
 return (
  <>

  <section className="py-8 px-4" style={{ background: '#f0f4ff' }}>
  <div className="max-w-7xl mx-auto">
  <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">


  <div className="flex items-center space-x-4">
  <div className="flex-shrink-0 w-14 h-14 rounded-xl flex items-center justify-center" 
  style={{ background: '#d4a5d4' }}>
  <FiLock className="text-white text-2xl" />
  </div>
  <div>
  <p className="font-bold text-gray-900 text-sm leading-tight">Safe & Secure</p>
  <p className="font-bold text-gray-900 text-sm leading-tight">Checkout</p>
</div>
</div>


<div className="flex items-center space-x-4">
<div className="flex-shrink-0 w-14 h-14 rounded-xl flex items-center justify-center" 
style={{ background: '#d4a5d4' }}>
<FiCheckCircle className="text-white text-2xl" />
</div>
<div>
<p className="font-bold text-gray-900 text-sm leading-tight">100% Authentic</p>
<p className="font-bold text-gray-900 text-sm leading-tight">Fragrances</p>
</div>
</div>


<div className="flex items-center space-x-4">
<div className="flex-shrink-0 w-14 h-14 rounded-xl flex items-center justify-center" 
style={{ background: '#d4a5d4' }}>
<FiTruck className="text-white text-2xl" />
</div>
<div>
<p className="font-bold text-gray-900 text-sm leading-tight">Items Ship</p>
<p className="font-bold text-gray-900 text-sm leading-tight">Same Day</p>
</div>
</div>


<div className="flex items-center space-x-4">
<div className="flex-shrink-0 w-14 h-14 rounded-xl flex items-center justify-center" 
style={{ background: '#d4a5d4' }}>
<FiBookOpen className="text-white text-2xl" />
</div>
<div>
<p className="font-bold text-gray-900 text-sm leading-tight">How to Choose</p>
<p className="font-bold text-gray-900 text-sm leading-tight">Your Scent</p>
</div>
</div>
</div>
</div>
</section>


<section className="py-12 px-4" style={{background: 'linear-gradient(135deg, #2d1b3a 0%, #1a2a4a 50%, #0a3a3a 100%)'}}>
<div className="max-w-7xl mx-auto">
<div className="grid grid-cols-1 lg:grid-cols-2 gap-8">


<div>
<h2 className="text-white text-xl font-bold mb-4 tracking-wider">FOR MEN</h2>


<div className="relative rounded-lg overflow-hidden mb-6">
<img 
src="https://images.unsplash.com/photo-1594035910387-fea47794261f?w=800&h=500&fit=crop" 
alt="For Men Fragrances" 
className="w-full h-80 object-cover grayscale"
/>
</div>


<div className="flex flex-wrap gap-2 mb-6">
{['FRESH & AQUATIC', 'WOODY & EARTHY', 'SPICY & ORIENTAL', 'GIFT SETS FOR HIM'].map((category) => (
    <Link
    key={category}
    href="#"
    className="px-4 py-2 border border-white/40 text-white text-xs font-semibold rounded hover:bg-white/10 transition-colors duration-300"
    >
    {category}
    </Link>
))}
</div>


<Link
href="#"
className="inline-block px-8 py-3 text-gray-900 font-semibold rounded hover:opacity-90 transition-opacity duration-300"
style={{ background: '#7dd3fc' }}
>
VIEW ALL FOR MEN
</Link>
</div>


<div>
<h2 className="text-white text-xl font-bold mb-4 tracking-wider">FOR WOMEN</h2>

{/* Women Image */}
  <div className="relative rounded-lg overflow-hidden mb-6">
  <img 
  src="https://images.unsplash.com/photo-1541643600914-78b084683601?w=800&h=500&fit=crop" 
  alt="For Women Fragrances" 
  className="w-full h-80 object-cover grayscale"
  />
  </div>


  <div className="flex flex-wrap gap-2 mb-6">
  {['FLORAL & ROMANTIC', 'FRUITY & SWEET', 'GOURMAND & VANILLA', 'GIFT SETS FOR HER'].map((category) => (
    <Link
    key={category}
    href="#"
    className="px-4 py-2 border border-white/40 text-white text-xs font-semibold rounded hover:bg-white/10 transition-colors duration-300"
    >
    {category}
    </Link>
))}
</div>


<Link
href="#"
className="inline-block px-8 py-3 text-gray-900 font-semibold rounded hover:opacity-90 transition-opacity duration-300"
style={{ background: '#7dd3fc' }}
>
VIEW ALL FOR WOMEN
</Link>
</div>
</div>
</div>
</section>
</>
);
}


// ============================================
// STEP 19: resources/js/Components/HomeSections/LatestProductSection.jsx
// ============================================

import React from 'react';
import ProductCard from '../ProductCard';

export default function LatestProductSection({ products }) {
 if (!products || products.length === 0) return null;

 return (
  <section 
  className="py-16"
  style={{
    background: 'linear-gradient(135deg, #2d1b3a 0%, #1a2a4a 50%, #0a3a3a 100%)'
}}
>
<div className="max-w-7xl mx-auto px-4">


<div className="text-center mb-12">
<h2 className="text-3xl md:text-4xl font-bold text-white mb-3 tracking-wide">
LATEST ARRIVALS
</h2>
<div className="w-20 h-1 bg-cyan-400 mx-auto rounded-full"></div>
</div>


<div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
{products.map((product) => (
 <ProductCard key={product.id} product={product} />
))}
</div>
</div>
</section>
);
}




import React from 'react';
import { FiStar } from 'react-icons/fi';

export default function TestimonialSection() {
    const testimonials = [
        { id: 1, name: 'Sarah M.', text: 'The fragrances are absolutely divine! Long-lasting and luxurious.', rating: 5 },
        { id: 2, name: 'John D.', text: 'Best organic skincare I have ever used. My skin feels amazing.', rating: 5 },
        { id: 3, name: 'Emily R.', text: 'Fast shipping and beautiful packaging. Will definitely buy again!', rating: 5 },
    ];

    return (
        <section className="py-16 bg-gray-50">
            <div className="max-w-7xl mx-auto px-4">
                <div className="text-center mb-12">
                    <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-3 tracking-wide">WHAT OUR CLIENTS SAY</h2>
                    <div className="w-20 h-1 bg-cyan-400 mx-auto rounded-full"></div>
                </div>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                    {testimonials.map((t) => (
                        <div key={t.id} className="bg-white p-8 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div className="flex text-yellow-400 mb-4">
                                {[...Array(t.rating)].map((_, i) => <FiStar key={i} fill="currentColor" />)}
                            </div>
                            <p className="text-gray-600 italic mb-6">"{t.text}"</p>
                            <h4 className="font-bold text-gray-900">- {t.name}</h4>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}


// ============================================
// resources/js/Components/ProductCard.jsx
// ============================================

import React from 'react';
import { Link } from '@inertiajs/react';
import { formatPrice } from '../Utils/helpers';
import { useCart } from '../Context/CartContext';
import { FiShoppingCart } from 'react-icons/fi';

export default function ProductCard({ product }) {
 const { addToCart } = useCart();

 const handleAddToCart = (e) => {
  e.preventDefault();
  e.stopPropagation();
  addToCart(product);
};

return (
  <div className="group bg-white rounded-lg overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 h-full flex flex-col">


  <Link href={`/products/${product.slug}`} className="relative block overflow-hidden">
  <img
  src={`/storage/${product.image}`}
  alt={product.name}
  className="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700"
  />


  <div className="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
  <button
  onClick={handleAddToCart}
  className="opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-4 group-hover:translate-y-0 w-12 h-12 bg-cyan-400 hover:bg-cyan-500 rounded-full flex items-center justify-center text-white shadow-lg"
  title="Add to Cart"
  >
  <FiShoppingCart className="text-xl" />
  </button>
</div>


{product.discount && (
     <div className="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">
     -{product.discount}%
     </div>
)}
</Link>


<div className="p-4 flex flex-col flex-1">
<Link href={`/products/${product.slug}`}>
<h3 className="font-semibold text-gray-900 text-base hover:text-cyan-600 transition-colors line-clamp-2 min-h-[3rem]">
{product.name}
</h3>
</Link>


<div className="mt-2 flex items-center space-x-2">
<p className="text-cyan-600 font-bold text-xl">
{formatPrice(product.price)}
</p>
{product.old_price && (
 <p className="text-gray-400 text-sm line-through">
 {formatPrice(product.old_price)}
 </p>
)}
</div>


<button
onClick={handleAddToCart}
className="mt-auto pt-3 w-full bg-gray-900 text-white py-2.5 rounded hover:bg-cyan-400 hover:text-gray-900 transition-all duration-300 font-semibold text-sm flex items-center justify-center space-x-2"
>
<FiShoppingCart />
<span>ADD TO CART</span>
</button>
</div>
</div>
);
}

// ============================================
// STEP 21: resources/js/Components/CartItem.jsx
// ============================================

import React from 'react';
import { formatPrice } from '../Utils/helpers';

export default function CartItem({ item, onUpdate, onRemove }) {
 return (
  <div className="flex items-center bg-white p-4 rounded-lg shadow mb-4">
  <img
  src={`/storage/${item.image}`}
  alt={item.name}
  className="w-20 h-20 object-cover rounded"
  />
  <div className="flex-1 ml-4">
  <h3 className="font-semibold">{item.name}</h3>
  <p className="text-blue-600 font-bold">{formatPrice(item.price)}</p>
  </div>
  <div className="flex items-center space-x-2">
  <button
  onClick={() => onUpdate(item.id, item.quantity - 1)}
  className="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
  >
  -
</button>
<span className="px-3">{item.quantity}</span>
<button
onClick={() => onUpdate(item.id, item.quantity + 1)}
className="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300"
>
+
</button>
</div>
<button
onClick={() => onRemove(item.id)}
className="ml-4 text-red-500 hover:text-red-700"
>
Remove
</button>
</div>
);
}


// ============================================
// STEP 22: resources/js/Hooks/useCart.js
// ============================================

import { useCart } from '../Context/CartContext';

export default useCart;


  // ============================================
// STEP 23: resources/js/Hooks/useDebounce.js
// ============================================

import { useState, useEffect } from 'react';

export default function useDebounce(value, delay) {
 const [debouncedValue, setDebouncedValue] = useState(value);

 useEffect(() => {
  const handler = setTimeout(() => {
   setDebouncedValue(value);
}, delay);

  return () => {
   clearTimeout(handler);
};
}, [value, delay]);

 return debouncedValue;
}



// ============================================
// STEP 24: resources/js/Context/CartContext.jsx
// ============================================
import React, { createContext, useState, useContext, useEffect } from 'react';

const CartContext = createContext();

export const CartProvider = ({ children }) => {
 const [cartItems, setCartItems] = useState(() => {
  const savedCart = localStorage.getItem('cart');
  return savedCart ? JSON.parse(savedCart) : [];
});

 useEffect(() => {
  localStorage.setItem('cart', JSON.stringify(cartItems));
}, [cartItems]);

 const addToCart = (product, qty = 1) => {
  setCartItems((prev) => {
   const existing = prev.find(item => item.id === product.id);
   if (existing) {
    return prev.map(item =>
     item.id === product.id
     ? { ...item, quantity: item.quantity + qty }
     : item
     );
}
return [...prev, { ...product, quantity: qty }];
});
};

const removeFromCart = (productId) => {
  setCartItems(cartItems.filter(item => item.id !== productId));
};

const updateQuantity = (productId, quantity) => {
  if (quantity <= 0) {
   removeFromCart(productId);
   return;
}
setCartItems(cartItems.map(item =>
   item.id === productId ? { ...item, quantity } : item
   ));
};

const clearCart = () => setCartItems([]);

const getTotal = () => {
  return cartItems.reduce((total, item) => total + (item.price * item.quantity), 0);
};

return (
  <CartContext.Provider value={{
   cartItems,
   addToCart,
   removeFromCart,
   updateQuantity,
   clearCart,
   getTotal
}}>
{children}
</CartContext.Provider>
);
};

export const useCart = () => useContext(CartContext);

// ============================================
// STEP 25: resources/js/Utils/helpers.js
// ============================================

export const formatPrice = (price) => {
 return new Intl.NumberFormat('en-NP', {
  style: 'currency',
  currency: 'NPR'
}).format(price);
};

export const formatDate = (date) => {
 return new Date(date).toLocaleDateString('en-US', {
  year: 'numeric',
  month: 'long',
  day: 'numeric'
});
};


  // ============================================
// STEP 26: resources/js/Utils/constants.js
// ============================================

export const ORDER_STATUS = {
 PENDING: 'pending',
 PROCESSING: 'processing',
 SHIPPED: 'shipped',
 DELIVERED: 'delivered',
 CANCELLED: 'cancelled'
};

export const USER_ROLES = {
 ADMIN: 'admin',
 CUSTOMER: 'customer'
};





  // ============================================
// STEP 27: resources/js/Pages/Home.jsx
// ============================================

import React from 'react';
import { Head } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import BannerSection from '../Components/HomeSections/BannerSection';
import CategorySection from '../Components/HomeSections/CategorySection';
import BrandSection from '../Components/HomeSections/BrandSection';
import PopularProductSection from '../Components/HomeSections/PopularProductSection';
import LatestProductSection from '../Components/HomeSections/LatestProductSection';
import TrustBannerAndGenderSection from '../Components/HomeSections/TrustBannerAndGenderSection';
import TestimonialSection from '../Components/HomeSections/TestimonialSection';
export default function Home({ banners, categories, brands, popularProducts, latestProducts }) {
 return (
  <>
  <Head title="Home" />
  <FrontLayout>
  <BannerSection banners={banners} />
  <CategorySection categories={categories} />
  <PopularProductSection products={popularProducts} />
  <TrustBannerAndGenderSection /> 
  <LatestProductSection products={latestProducts} />
  <BrandSection brands={brands} />
   <TestimonialSection />
  </FrontLayout>
  </>
  );
}



 // ============================================
// STEP 28: resources/js/Pages/ProductDetails.jsx
// ============================================

import React, { useState } from 'react';
import { Head } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import { formatPrice } from '../Utils/helpers';
import { useCart } from '../Context/CartContext';

export default function ProductDetails({ product }) {
 const [quantity, setQuantity] = useState(1);
 const { addToCart } = useCart();

 const handleAddToCart = () => {
  addToCart(product, quantity);
  alert('Added to cart!');
};

return (
  <>
  <Head title={product.name} />
  <FrontLayout>
  <div className="container mx-auto px-4 py-8">
  <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
  <div>
  <img src={`/storage/${product.image}`} alt={product.name} className="w-full rounded-lg shadow" />
  </div>
  <div>
  <h1 className="text-3xl font-bold mb-4">{product.name}</h1>
  <p className="text-3xl text-blue-600 font-bold mb-4">{formatPrice(product.price)}</p>
  <p className="text-gray-700 mb-6">{product.description}</p>

  <div className="flex items-center space-x-4 mb-6">
  <label>Quantity:</label>
  <input
  type="number"
  min="1"
  value={quantity}
  onChange={(e) => setQuantity(parseInt(e.target.value))}
  className="border rounded px-3 py-2 w-20"
  />
  </div>

  <button
  onClick={handleAddToCart}
  className="bg-blue-500 text-white px-8 py-3 rounded hover:bg-blue-600 transition"
  >
  Add to Cart
</button>
</div>
</div>
</div>
</FrontLayout>
</>
);
}


// ============================================
// STEP 29: resources/js/Pages/Cart.jsx
// ============================================

import React from 'react';
import { Head, Link } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import CartItem from '../Components/CartItem';
import { useCart } from '../Context/CartContext';
import { formatPrice } from '../Utils/helpers';

export default function Cart() {
 const { cartItems, updateQuantity, removeFromCart, getTotal } = useCart();

 return (
  <>
  <Head title="Shopping Cart" />
  <FrontLayout>
  <div className="container mx-auto px-4 py-8">
  <h1 className="text-3xl font-bold mb-8">Shopping Cart</h1>

  {cartItems.length === 0 ? (
      <div className="text-center py-12">
      <p className="text-gray-500 mb-4">Your cart is empty</p>
      <Link href="/" className="text-blue-500 hover:underline">
      Continue Shopping
      </Link>
      </div>
      ) : (
      <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div className="md:col-span-2">
      {cartItems.map(item => (
         <CartItem
         key={item.id}
         item={item}
         onUpdate={updateQuantity}
         onRemove={removeFromCart}
         />
    ))}
    </div>

    <div className="bg-white p-6 rounded-lg shadow h-fit">
    <h2 className="text-xl font-bold mb-4">Order Summary</h2>
    <div className="flex justify-between mb-2">
    <span>Subtotal:</span>
    <span>{formatPrice(getTotal())}</span>
    </div>
    <div className="flex justify-between mb-4 font-bold text-lg">
    <span>Total:</span>
    <span>{formatPrice(getTotal())}</span>
    </div>
    <Link
    href="/checkout"
    className="block w-full bg-blue-500 text-white text-center py-3 rounded hover:bg-blue-600 transition"
    >
    Proceed to Checkout
    </Link>
    </div>
    </div>
)}
</div>
</FrontLayout>
</>
);
}


// ============================================
// STEP 30: resources/js/Pages/Checkout.jsx
// ============================================

import React from 'react';
import { Head, useForm, router } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import { formatPrice } from '../Utils/helpers';
import { useCart } from '../../Context/CartContext';

export default function Checkout() {
 const { cartItems, getTotal, clearCart } = useCart();

 const { data, setData, post, processing, errors } = useForm({
  name: '',
  email: '',
  phone: '',
  address: '',
  city: '',
});

 const handleSubmit = (e) => {
  e.preventDefault();
  post('/checkout', {
   onSuccess: () => {
    clearCart(); 
    alert('Order placed successfully!');
    router.visit('/');
}
});
};

return (
  <>
  <Head title="Checkout" />
  <FrontLayout>
  <div className="container mx-auto px-4 py-8">
  <h1 className="text-3xl font-bold mb-8">Checkout</h1>

  <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
  <form onSubmit={handleSubmit} className="bg-white p-6 rounded-lg shadow">
  <h2 className="text-xl font-bold mb-4">Billing Details</h2>

  <div className="space-y-4">
  <div>
  <label className="block mb-1">Full Name</label>
  <input type="text" value={data.name} onChange={e => setData('name', e.target.value)} className="w-full border rounded px-3 py-2" />
  {errors.name && <p className="text-red-500 text-sm">{errors.name}</p>}
  </div>

  <div>
  <label className="block mb-1">Email</label>
  <input type="email" value={data.email} onChange={e => setData('email', e.target.value)} className="w-full border rounded px-3 py-2" />
  {errors.email && <p className="text-red-500 text-sm">{errors.email}</p>}
  </div>

  <div>
  <label className="block mb-1">Phone</label>
  <input type="tel" value={data.phone} onChange={e => setData('phone', e.target.value)} className="w-full border rounded px-3 py-2" />
  {errors.phone && <p className="text-red-500 text-sm">{errors.phone}</p>}
  </div>

  <div>
  <label className="block mb-1">Address</label>
  <textarea value={data.address} onChange={e => setData('address', e.target.value)} className="w-full border rounded px-3 py-2" rows="3" />
  {errors.address && <p className="text-red-500 text-sm">{errors.address}</p>}
  </div>

  <div>
  <label className="block mb-1">City</label>
  <input type="text" value={data.city} onChange={e => setData('city', e.target.value)} className="w-full border rounded px-3 py-2" />
  {errors.city && <p className="text-red-500 text-sm">{errors.city}</p>}
  </div>

  <button type="submit" disabled={processing} className="w-full bg-blue-500 text-white py-3 rounded hover:bg-blue-600 transition disabled:bg-gray-400">
  {processing ? 'Processing...' : 'Place Order'}
  </button>
  </div>
  </form>

  <div className="bg-white p-6 rounded-lg shadow h-fit">
  <h2 className="text-xl font-bold mb-4">Order Summary</h2>
  <div className="space-y-2 mb-4">
  {cartItems.map(item => (
    <div key={item.id} className="flex justify-between">
    <span>{item.name} x {item.quantity}</span>
    <span>{formatPrice(item.price * item.quantity)}</span>
    </div>
))}
</div>
<div className="border-t pt-4">
<div className="flex justify-between font-bold text-lg">
<span>Total:</span>
<span>{formatPrice(getTotal())}</span>
</div>
</div>
</div>
</div>
</div>
</FrontLayout>
</>
);
}

// ============================================
// STEP 31: resources/js/Pages/About.jsx
// ============================================

import React from 'react';
import { Head } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';

export default function About() {
 return (
  <>
  <Head title="About Us" />
  <FrontLayout>
  <div className="container mx-auto px-4 py-12">
  <h1 className="text-4xl font-bold text-center mb-8">About Us</h1>
  <div className="max-w-3xl mx-auto">
  <p className="text-lg text-gray-700 mb-4">
  Welcome to MyStore, your number one source for all products.
  We're dedicated to giving you the very best products, with a
  focus on quality, customer service, and uniqueness.
</p>
<p className="text-lg text-gray-700">
Founded in 2026, MyStore has come a long way from its
beginnings. We now serve customers all over Nepal and are
thrilled to be a part of the amazing world of e-commerce.
</p>
</div>
</div>
</FrontLayout>
</>
);
}


// ============================================
// STEP 32: resources/js/Pages/Contact.jsx
// ============================================

import React from 'react';
import { Head, useForm } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';

export default function Contact() {
 const { data, setData, post, processing, errors, recentlySuccessful } = useForm({
  name: '',
  email: '',
  message: '',
});

 const handleSubmit = (e) => {
  e.preventDefault();
  post('/contact-submit');
};

return (
  <>
  <Head title="Contact Us" />
  <FrontLayout>
  <div className="container mx-auto px-4 py-12">
  <h1 className="text-4xl font-bold text-center mb-8">Contact Us</h1>

  <div className="max-w-2xl mx-auto">
  {recentlySuccessful && (
       <div className="bg-green-100 text-green-700 p-4 rounded mb-4">
       Message sent successfully!
       </div>
  )}

  <form onSubmit={handleSubmit} className="bg-white p-8 rounded-lg shadow">
  <div className="space-y-4">
  <div>
  <label className="block mb-1">Name</label>
  <input
  type="text"
  value={data.name}
  onChange={e => setData('name', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  {errors.name && <p className="text-red-500 text-sm">{errors.name}</p>}
  </div>

  <div>
  <label className="block mb-1">Email</label>
  <input
  type="email"
  value={data.email}
  onChange={e => setData('email', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  {errors.email && <p className="text-red-500 text-sm">{errors.email}</p>}
  </div>

  <div>
  <label className="block mb-1">Message</label>
  <textarea
  value={data.message}
  onChange={e => setData('message', e.target.value)}
  className="w-full border rounded px-3 py-2"
  rows="5"
  />
  {errors.message && <p className="text-red-500 text-sm">{errors.message}</p>}
  </div>

  <button
  type="submit"
  disabled={processing}
  className="w-full bg-blue-500 text-white py-3 rounded hover:bg-blue-600 transition disabled:bg-gray-400"
  >
  {processing ? 'Sending...' : 'Send Message'}
  </button>
  </div>
  </form>
  </div>
  </div>
  </FrontLayout>
  </>
  );
}


// ============================================
// STEP 33: resources/js/Pages/Login.jsx
// ============================================

import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import GuestLayout from '../Layouts/GuestLayout';

export default function Login() {
 const { data, setData, post, processing, errors } = useForm({
  email: '',
  password: '',
});

 const handleSubmit = (e) => {
  e.preventDefault();
  post('/login');
};

return (
  <>
  <Head title="Login" />
  <GuestLayout>
  <h2 className="text-2xl font-bold text-center mb-6">Login</h2>

  <form onSubmit={handleSubmit} className="space-y-4">
  <div>
  <label className="block mb-1">Email</label>
  <input
  type="email"
  value={data.email}
  onChange={e => setData('email', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  {errors.email && <p className="text-red-500 text-sm">{errors.email}</p>}
  </div>

  <div>
  <label className="block mb-1">Password</label>
  <input
  type="password"
  value={data.password}
  onChange={e => setData('password', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  {errors.password && <p className="text-red-500 text-sm">{errors.password}</p>}
  </div>

  <button
  type="submit"
  disabled={processing}
  className="w-full bg-blue-500 text-white py-3 rounded hover:bg-blue-600 transition disabled:bg-gray-400"
  >
  {processing ? 'Logging in...' : 'Login'}
  </button>

  <p className="text-center text-gray-600">
  Don't have an account?{' '}
  <Link href="/register" className="text-blue-500 hover:underline">
  Register
  </Link>
  </p>
  </form>
  </GuestLayout>
  </>
  );
}


// ============================================
// STEP 34: resources/js/Pages/Register.jsx
// ============================================

import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import GuestLayout from '../Layouts/GuestLayout';

export default function Register() {
 const { data, setData, post, processing, errors } = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

 const handleSubmit = (e) => {
  e.preventDefault();
  post('/register');
};

return (
  <>
  <Head title="Register" />
  <GuestLayout>
  <h2 className="text-2xl font-bold text-center mb-6">Register</h2>

  <form onSubmit={handleSubmit} className="space-y-4">
  <div>
  <label className="block mb-1">Name</label>
  <input
  type="text"
  value={data.name}
  onChange={e => setData('name', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  {errors.name && <p className="text-red-500 text-sm">{errors.name}</p>}
  </div>

  <div>
  <label className="block mb-1">Email</label>
  <input
  type="email"
  value={data.email}
  onChange={e => setData('email', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  {errors.email && <p className="text-red-500 text-sm">{errors.email}</p>}
  </div>

  <div>
  <label className="block mb-1">Password</label>
  <input
  type="password"
  value={data.password}
  onChange={e => setData('password', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  {errors.password && <p className="text-red-500 text-sm">{errors.password}</p>}
  </div>

  <div>
  <label className="block mb-1">Confirm Password</label>
  <input
  type="password"
  value={data.password_confirmation}
  onChange={e => setData('password_confirmation', e.target.value)}
  className="w-full border rounded px-3 py-2"
  />
  </div>

  <button
  type="submit"
  disabled={processing}
  className="w-full bg-blue-500 text-white py-3 rounded hover:bg-blue-600 transition disabled:bg-gray-400"
  >
  {processing ? 'Registering...' : 'Register'}
  </button>

  <p className="text-center text-gray-600">
  Already have an account?{' '}
  <Link href="/login" className="text-blue-500 hover:underline">
  Login
  </Link>
  </p>
  </form>
  </GuestLayout>
  </>
  );
}



// ============================================
// STEP 35: app/Http/Controllers/Front/HomeController.php
// ============================================

<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

class HomeController extends Controller
{
 public function homePage()
 {
  $banners = Banner::where('status', 1)->orderBy('order_level', 'asc')->get();
  $categories = Category::where('status', 1)->where('parent_id', 0)->take(6)->get();
  $brands = Brand::where('status', 1)->take(6)->get();
  $popularProducts = Product::where('status', 1)->where('is_popular', 1)->take(8)->get();
  $latestProducts = Product::where('status', 1)->latest()->take(8)->get();

  return Inertia::render('Home', [
   'banners' => $banners,
   'categories' => $categories,
   'brands' => $brands,
   'popularProducts' => $popularProducts,
   'latestProducts' => $latestProducts,
]);
}

public function aboutPage()
{
  return Inertia::render('About');
}

public function contactPage()
{
  return Inertia::render('Contact');
}
}


npm run dev
php artisan serve










app/Http/Middleware/HandleInertiaRequests.php


public function share(Request $request): array
{
 return array_merge(parent::share($request), [
  'auth' => [
   'user' => $request->user(), 
],
'flash' => [
   'success' => $request->session()->get('success'),
   'error' => $request->session()->get('error'),
]
]);
}



<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use Inertia\Inertia;


Route::get('/', [HomeController::class, 'homePage'])->name('home');
Route::get('/about-us', [HomeController::class, 'aboutPage'])->name('about');
Route::get('/contact-us', [HomeController::class, 'contactPage'])->name('contact');


Route::get('/cart', function () {
 return Inertia::render('Cart');
})->name('cart');

Route::get('/checkout', function () {
 return Inertia::render('Checkout');
})->name('checkout');

Route::get('/products/{slug}', function ($slug) {
 $product = App\Models\Product::where('slug', $slug)->firstOrFail();
 return Inertia::render('ProductDetails', ['product' => $product]);
})->name('product.details');


Route::get('/login', function () {
 return Inertia::render('Login');
})->name('login');
Route::get('/register', function () {
 return Inertia::render('Register');
})->name('register');





resources/js/app.jsx

import './bootstrap';
import '../css/app.css';
import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { CartProvider } from './Context/CartContext';
import { Toaster } from 'react-hot-toast'; 

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
 title: (title) => `${title} - ${appName}`,
 resolve: (name) => resolvePageComponent(`./Pages/${name}.jsx`, import.meta.glob('./Pages/**/*.jsx')),
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(
            <CartProvider>
                <App {...props} />
                <Toaster position="top-right" /> {/* Toaster थप्नुहोस् */}
            </CartProvider>
        );
    },
    progress: {
        color: '#4B5563',
    },
});



ProductDetails.jsx ma
import toast from 'react-hot-toast';
const handleAddToCart = () => {
    addToCart(product, quantity);
    toast.success('Added to cart!'); 
};