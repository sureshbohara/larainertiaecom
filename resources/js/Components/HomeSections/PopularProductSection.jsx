import React from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation, Autoplay } from 'swiper/modules';
import { FiChevronLeft, FiChevronRight, FiArrowRight } from 'react-icons/fi';
import ProductCard from '../ProductCard';

import 'swiper/css';
import 'swiper/css/navigation';

export default function PopularProductSection({ products }) {
    if (!products || products.length === 0) return null;

    return (
        <section className="bg-gray-50 py-5 md:py-[30px]">
            <div className="max-w-7xl mx-auto px-4">
                <div className="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
                    <h2 className="text-xl md:text-2xl font-bold text-gray-900">
                        Perfumes & Fragrances
                    </h2>
                    <a href="/search" className="text-gray-600 hover:text-teal-600 font-medium text-sm flex items-center space-x-1 transition-colors">
                        <span>See All</span>
                        <FiArrowRight className="text-sm" />
                    </a>
                </div>

                <div className="relative group/slider">
                    <Swiper
                        modules={[Navigation, Autoplay]}
                        slidesPerView={2} 
                        spaceBetween={10}
                        breakpoints={{
                            640: { slidesPerView: 3, spaceBetween: 5 }, 
                            768: { slidesPerView: 3, spaceBetween: 5 }, 
                            1024: { slidesPerView: 4, spaceBetween: 10 },
                            1280: { slidesPerView: 5, spaceBetween: 10 }, 
                        }}
                        navigation={{ 
                            nextEl: '.popular-button-next', 
                            prevEl: '.popular-button-prev' 
                        }}
                        autoplay={{ 
                            delay: 4000, 
                            disableOnInteraction: false, 
                            pauseOnMouseEnter: true 
                        }}
                        loop={products.length > 2}
                        className="pb-4"
                    >
                        {products.map((product) => (
                            <SwiperSlide key={product.id} className="h-auto">
                                <ProductCard product={product} />
                            </SwiperSlide>
                        ))}
                    </Swiper>
                
                    <div className="popular-button-prev hidden md:flex absolute left-2 top-1/2 -translate-y-1/2 z-20 w-10 h-10 items-center justify-center bg-white border border-gray-200 rounded-full text-gray-700 opacity-0 group-hover/slider:opacity-100 hover:bg-teal-600 hover:text-white hover:border-teal-600 shadow-lg transition-all duration-300 cursor-pointer">
                        <FiChevronLeft className="text-xl" />
                    </div>
                    <div className="popular-button-next hidden md:flex absolute right-2 top-1/2 -translate-y-1/2 z-20 w-10 h-10 items-center justify-center bg-white border border-gray-200 rounded-full text-gray-700 opacity-0 group-hover/slider:opacity-100 hover:bg-teal-600 hover:text-white hover:border-teal-600 shadow-lg transition-all duration-300 cursor-pointer">
                        <FiChevronRight className="text-xl" />
                    </div>
                </div>
            </div>
        </section>
    );
}