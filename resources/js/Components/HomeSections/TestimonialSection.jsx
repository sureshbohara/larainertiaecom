import React from 'react';
import { FiStar, FiArrowRight } from 'react-icons/fi';
import { FaQuoteLeft } from 'react-icons/fa';

export default function TestimonialSection({ reviews }) {
    if (!reviews || reviews.length === 0) return null;
    
    const getInitials = (name) => {
        if (!name) return 'U';
        return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
    };
    
    const getAvatarColor = (name) => {
        const colors = [
            'from-teal-400 to-cyan-400',
            'from-purple-400 to-pink-400',
            'from-orange-400 to-red-400',
            'from-blue-400 to-indigo-400',
            'from-green-400 to-teal-400',
            'from-pink-400 to-rose-400',
        ];
        if (!name) return colors[0];
        return colors[name.length % colors.length];
    };

    return (
        <section className="bg-gradient-to-b from-white to-gray-50 py-5 md:py-[30px]">
            <div className="max-w-7xl mx-auto px-4">
                <div className="flex items-center justify-between mb-8 pb-3 border-b border-gray-200">
                    <h2 className="text-xl md:text-2xl font-bold text-gray-900">
                        What Our Clients Say
                    </h2>
                    <a href="/reviews" className="text-gray-600 hover:text-teal-600 font-medium text-sm flex items-center space-x-1 transition-colors">
                        <span>See All</span>
                        <FiArrowRight className="text-sm" />
                    </a>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    {reviews.slice(0, 6).map((t) => (
                        <div 
                            key={t.id} 
                            className="group bg-white rounded-2xl p-8 shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-teal-200 relative overflow-hidden"
                        >
                            <div className="absolute top-4 right-4 text-gray-100 group-hover:text-teal-50 transition-colors duration-500">
                                <FaQuoteLeft className="w-12 h-12 opacity-50" />
                            </div>

                            <div className="flex gap-1 mb-6">
                                {[...Array(5)].map((_, i) => (
                                    <FiStar 
                                        key={i} 
                                        className={`w-5 h-5 ${i < (t.rating || 0) ? 'text-amber-400 fill-amber-400' : 'text-gray-200'}`} 
                                    />
                                ))}
                            </div>

                            <p className="text-gray-600 italic mb-8 leading-relaxed relative z-10 line-clamp-4">
                                "{t.review}"
                            </p>

                            <div className="flex items-center gap-4 pt-6 border-t border-gray-100">
                                <div className={`w-12 h-12 rounded-full bg-gradient-to-br ${getAvatarColor(t.name)} flex items-center justify-center text-white font-bold text-sm shadow-lg flex-shrink-0`}>
                                    {getInitials(t.name)}
                                </div>
                                <div className="min-w-0">
                                    <h4 className="font-bold text-gray-900 text-sm truncate">{t.name}</h4>
                                    <p className="text-xs text-teal-600 font-medium truncate">{t.address || 'Verified Buyer'}</p>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}