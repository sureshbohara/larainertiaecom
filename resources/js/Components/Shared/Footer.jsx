import React, { useEffect } from 'react';
import { Link, usePage, useForm } from '@inertiajs/react';
import { FiPhone, FiMail, FiMapPin, FiFacebook, FiInstagram, FiYoutube, FiTwitter, FiChevronRight } from 'react-icons/fi';
import { toast } from 'react-hot-toast';

export default function Footer() {
  const { setting, footerCategories, flash } = usePage().props;

  const { data, setData, post, processing, reset, errors } = useForm({
    email: ''
  });

  useEffect(() => {
    if (flash?.success) {
      toast.success(flash.success);
      reset('email'); 
    } else if (flash?.info) {
      toast(flash.info, { icon: 'ℹ️' });
      reset('email');
    } else if (flash?.error) {
      toast.error(flash.error || 'Something went wrong. Please try again.');
    }
  }, [flash]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      await post('/newsletter/subscribe', {
        preserveScroll: true,
      });
    } catch (error) {
      toast.error('Failed to subscribe. Please try again later.');
    }
  };

  const logoUrl = setting?.logo ? `/storage/${setting.logo}` : null;
  const siteName = setting?.system_name || "CAROLINE'S HOUSE OF FRAGRANCES";
  const footerText = setting?.info1 || "Every product is made in small batches by hand, using only premium organic oils and botanicals. No mass production—just pure, fresh luxury crafted just for you.";

  const phone1 = setting?.phone;
  const phone2 = setting?.extra_phone;
  const email1 = setting?.email;
  const email2 = setting?.extra_email;
  const address = setting?.address;

  const socials = {
    facebook: setting?.facebook,
    twitter: setting?.twitter,
    instagram: setting?.instagram,
    youtube: setting?.youtube,
  };

  const categories = footerCategories && footerCategories.length > 0 
    ? footerCategories 
    : [];

  const quickLinks = [
    { name: 'About Us', url: '/about-us' },
    { name: 'Contact Us', url: '/contact-us' },
    { name: 'Shipping Info', url: '/pages/shipping-info' },
    { name: 'Return Policy', url: '/pages/privacy-policy' },
    { name: 'Help & Support', url: '/pages/help-support' },
    { name: "FAQ's", url: '/faqs' },
    { name: "Blogs", url: '/blogs' }
  ];

  const getInitials = (name) => {
    return name.split(' ').map(n => n[0]).join('').replace(/[^A-Z]/g, '').substring(0, 3).toUpperCase() || 'CHF';
  };

  return (
    <>
      <section 
        className="relative py-10 px-4" 
        style={{ background: 'linear-gradient(135deg, #2d1b3a 0%, #1a3a4a 50%, #1a4a4a 100%)' }}
      >
        <div className="max-w-7xl mx-auto text-center">
          <h2 className="text-3xl md:text-4xl font-bold text-white mb-4">
            Join Our Fragrance Community
          </h2>
          <p className="text-gray-300 mb-8 max-w-2xl mx-auto">
            Subscribe to get special offers, free giveaways, and exclusive deals on premium 
            organic skincare and fragrances.
          </p>

     
          <form onSubmit={handleSubmit} className="max-w-md mx-auto relative">
            <div className="flex items-center bg-white/10 backdrop-blur-sm rounded-full border border-white/20 overflow-hidden focus-within:border-cyan-400/50 transition-colors duration-300">
              <input
                type="email"
                name="email"
                value={data.email}
                onChange={(e) => setData('email', e.target.value)}
                placeholder="Enter your email address"
                className={`flex-1 px-6 py-3 bg-transparent text-white placeholder-gray-400 outline-none text-sm ${errors.email ? 'text-red-300' : ''}`}
                required
              />
              <button
                type="submit"
                disabled={processing}
                className="px-8 py-3 bg-gradient-to-r from-cyan-400 to-teal-400 text-white font-semibold rounded-r-full hover:from-cyan-500 hover:to-teal-500 transition-all duration-300 text-sm tracking-wide disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {processing ? '...' : 'SUBSCRIBE'}
              </button>
            </div>
            
           
            {errors.email && (
              <p className="text-red-400 text-xs mt-2 text-left pl-6">{errors.email}</p>
            )}
          </form>

          <div className="flex justify-center items-center space-x-3 mt-8">
            {socials.facebook && (
              <a href={socials.facebook} target="_blank" rel="noopener noreferrer" className="w-10 h-10 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-cyan-400 hover:text-cyan-400 hover:bg-cyan-400/10 transition-all duration-300">
                <FiFacebook className="text-lg" />
              </a>
            )}
            {socials.twitter && (
              <a href={socials.twitter} target="_blank" rel="noopener noreferrer" className="w-10 h-10 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-cyan-400 hover:text-cyan-400 hover:bg-cyan-400/10 transition-all duration-300">
                <FiTwitter className="text-lg" />
              </a>
            )}
            {socials.instagram && (
              <a href={socials.instagram} target="_blank" rel="noopener noreferrer" className="w-10 h-10 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-cyan-400 hover:text-cyan-400 hover:bg-cyan-400/10 transition-all duration-300">
                <FiInstagram className="text-lg" />
              </a>
            )}
            {socials.youtube && (
              <a href={socials.youtube} target="_blank" rel="noopener noreferrer" className="w-10 h-10 rounded-full border border-gray-600 flex items-center justify-center text-gray-400 hover:border-cyan-400 hover:text-cyan-400 hover:bg-cyan-400/10 transition-all duration-300">
                <FiYoutube className="text-lg" />
              </a>
            )}
          </div>
        </div>
      </section>

    
      <footer 
        className="relative py-10 px-4"
        style={{ background: 'linear-gradient(135deg, #1a0f2e 0%, #0f2a3a 50%, #0a2a2a 100%)' }}
      >
        <div className="max-w-7xl mx-auto">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">

            {/* Brand & Info */}
            <div className="text-center lg:text-left">
              <div className="inline-flex items-center justify-center mb-6">
                {logoUrl ? (
                  <img 
                    src={logoUrl} 
                    alt={siteName} 
                    className="h-20 w-auto object-contain drop-shadow-2xl"
                    onError={(e) => {
                      e.target.style.display = 'none';
                      e.target.nextSibling.style.display = 'flex';
                    }}
                  />
                ) : null}

                <div className={`${logoUrl ? 'hidden' : 'flex'} items-center justify-center w-20 h-20 rounded-full border-2 border-cyan-400/50 bg-cyan-400/10 backdrop-blur-sm`}>
                  <h1 className="text-4xl font-bold text-cyan-400 tracking-widest">
                    {getInitials(siteName)}
                  </h1>
                </div>
              </div>

              <h3 className="text-white text-xl font-bold mb-4 tracking-wide uppercase">
                {siteName}
              </h3>
              
              <div 
                className="text-gray-400 text-sm leading-relaxed mb-6 text-left max-w-none"
                dangerouslySetInnerHTML={{ __html: footerText }}
              />
          
              <div className="flex flex-wrap gap-3 justify-center lg:justify-start">
                <div className="flex items-center gap-2 px-3 py-1.5 bg-white/5 rounded-lg border border-white/10">
                  <svg className="w-4 h-4 text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                  </svg>
                  <span className="text-xs text-gray-300">100% Organic</span>
                </div>
                <div className="flex items-center gap-2 px-3 py-1.5 bg-white/5 rounded-lg border border-white/10">
                  <svg className="w-4 h-4 text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                  </svg>
                  <span className="text-xs text-gray-300">Handcrafted</span>
                </div>
              </div>
            </div>

           
            <div className="bg-white/5 rounded-2xl p-6 border border-white/10 backdrop-blur-sm">
              <h3 className="text-white text-lg font-bold mb-6 flex items-center gap-2">
                <div className="w-1 h-6 bg-gradient-to-b from-cyan-400 to-teal-400 rounded-full"></div>
                QUICK LINKS
              </h3>
              <ul className="space-y-3">
                {quickLinks.map((link, index) => (
                  <li key={index}>
                    <Link 
                      href={link.url} 
                      className="group flex items-center text-gray-400 hover:text-cyan-400 transition-all duration-300 text-sm"
                    >
                      <FiChevronRight className="w-3 h-3 mr-2 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300" />
                      <span className="group-hover:translate-x-1 transition-transform duration-300">{link.name}</span>
                    </Link>
                  </li>
                ))}
              </ul>
            </div>

     
            {categories.length > 0 && (
              <div className="bg-white/5 rounded-2xl p-6 border border-white/10 backdrop-blur-sm">
                <h3 className="text-white text-lg font-bold mb-6 flex items-center gap-2">
                  <div className="w-1 h-6 bg-gradient-to-b from-cyan-400 to-teal-400 rounded-full"></div>
                  CATEGORIES
                </h3>
                <ul className="space-y-3">
                  {categories.map((cat) => (
                    <li key={cat.id}>
                      <Link 
                        href={`/search/${cat.slug}`} 
                        className="group flex items-center text-gray-400 hover:text-cyan-400 transition-all duration-300 text-sm"
                      >
                        <FiChevronRight className="w-3 h-3 mr-2 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300" />
                        <span className="group-hover:translate-x-1 transition-transform duration-300">{cat.name}</span>
                      </Link>
                    </li>
                  ))}
                </ul>
              </div>
            )}

         
            <div className="bg-white/5 rounded-2xl p-6 border border-white/10 backdrop-blur-sm">
              <h3 className="text-white text-lg font-bold mb-6 flex items-center gap-2">
                <div className="w-1 h-6 bg-gradient-to-b from-cyan-400 to-teal-400 rounded-full"></div>
                CONTACT US
              </h3>
              <ul className="space-y-5">
                {(phone1 || phone2) && (
                  <li className="flex items-start space-x-4 group">
                    <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-400/20 to-teal-400/20 flex items-center justify-center flex-shrink-0 group-hover:from-cyan-400/30 group-hover:to-teal-400/30 transition-all duration-300 border border-cyan-400/30">
                      <FiPhone className="text-cyan-400" />
                    </div>
                    <div className="text-gray-400 text-sm pt-2">
                      {phone1 && <p className="hover:text-white transition-colors font-medium">{phone1}</p>}
                      {phone2 && <p className="hover:text-white transition-colors font-medium">{phone2}</p>}
                    </div>
                  </li>
                )}

                {(email1 || email2) && (
                  <li className="flex items-start space-x-4 group">
                    <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-400/20 to-teal-400/20 flex items-center justify-center flex-shrink-0 group-hover:from-cyan-400/30 group-hover:to-teal-400/30 transition-all duration-300 border border-cyan-400/30">
                      <FiMail className="text-cyan-400" />
                    </div>
                    <div className="text-gray-400 text-sm pt-2 break-all">
                      {email1 && <p className="hover:text-white transition-colors font-medium">{email1}</p>}
                      {email2 && <p className="hover:text-white transition-colors font-medium mt-1">{email2}</p>}
                    </div>
                  </li>
                )}

                {address && (
                  <li className="flex items-start space-x-4 group">
                    <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-400/20 to-teal-400/20 flex items-center justify-center flex-shrink-0 group-hover:from-cyan-400/30 group-hover:to-teal-400/30 transition-all duration-300 border border-cyan-400/30">
                      <FiMapPin className="text-cyan-400" />
                    </div>
                    <p className="text-gray-400 text-sm pt-2 hover:text-white transition-colors font-medium">
                      {address}
                    </p>
                  </li>
                )}
              </ul>
            </div>

          </div>
        </div>
      </footer>

      <div 
        className="py-5 px-4 border-t border-white/10"
        style={{ background: 'linear-gradient(135deg, #0f0a1a 0%, #0a1a2a 100%)' }}
      >
        <div className="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
          <div className="text-gray-400 text-sm text-center md:text-left">
            <p>© Copyright {new Date().getFullYear()} <span className="text-white font-semibold">{siteName}</span>. All rights reserved.
           Powered by <span className="text-cyan-400 font-semibold">EZ Web Solution</span></p>
          </div>

          <div className="flex items-center space-x-6">
            <span className="text-gray-400 text-xs font-semibold tracking-wider uppercase">We Accept:</span>
            <div className="flex space-x-3">
              <div className="bg-white px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                <span className="text-blue-800 font-bold text-sm tracking-wider">VISA</span>
              </div>
              <div className="bg-blue-900 px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                <span className="text-white font-bold text-sm tracking-wider">PayPal</span>
              </div>
              <div className="bg-gradient-to-r from-red-600 to-yellow-500 px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                <span className="text-white font-bold text-sm tracking-wider">MC</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <button
        onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
        className="fixed bottom-6 right-6 w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full shadow-lg flex items-center justify-center text-white hover:from-yellow-500 hover:to-orange-600 hover:scale-110 transition-all duration-300 z-50"
      >
        <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
      </button>
    </>
  );
}