import React from 'react';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Pagination, Autoplay, EffectFade } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';

export default function BannerSection({ banners }) {
    if (!banners || banners.length === 0) return null;
    
    return (
        <section className="relative w-full">
            <Swiper
                modules={[Pagination, Autoplay, EffectFade]}
                spaceBetween={0}
                slidesPerView={1}
                pagination={{ clickable: true, el: '.swiper-pagination-custom' }}
                autoplay={{ delay: 4000, disableOnInteraction: false }}
                effect="fade"
                fadeEffect={{ crossFade: true }}
                loop={true}
                className="w-full h-[200px] md:h-[500px] lg:h-[500px]"
            >
                {banners.map((banner) => (
                    <SwiperSlide key={banner.id}>
                        <div className="relative w-full h-full overflow-hidden">
                            <img 
                                src={`/storage/${banner.image}`} 
                                alt={banner.banner_title} 
                                className="w-full h-full object-cover"
                                onError={(e) => {
                                    e.target.src = '/default/noimage.png';
                                }}
                            />
                        </div>
                    </SwiperSlide>
                ))}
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