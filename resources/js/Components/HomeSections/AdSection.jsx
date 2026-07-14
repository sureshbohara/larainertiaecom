import React from 'react';
import { Link } from '@inertiajs/react';

export default function AdSection() {
    const adImage = 'https://hardwarepasal.com/src/img/notice/2026-05-31-10-46-16_pvhg3KUGRD_notice.png';
    const adLink = '/search';
    
    return (
        <section className="bg-white py-5 md:py-[30px]" aria-label="Special promotion">
            <div className="max-w-7xl mx-auto px-4">
                <div className="overflow-hidden rounded-2xl shadow-lg">
                    <Link href={adLink} className="block group">
                        <div className="relative">
                            <img 
                                src={adImage} 
                                alt="Power tools on special offer" 
                                className="w-full h-auto object-contain mx-auto"
                                onError={(e) => {
                                    e.target.onerror = null;
                                    e.target.src = '/default/noimage.png';
                                }}
                            />
                            <div className="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors duration-300 pointer-events-none"></div>
                        </div>
                    </Link>
                </div>
            </div>
        </section>
    );
}