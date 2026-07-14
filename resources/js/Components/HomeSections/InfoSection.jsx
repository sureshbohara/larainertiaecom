import React from 'react';
import { Link, usePage } from '@inertiajs/react';

export default function InfoSection() {
    const { setting } = usePage().props;
    const title = setting?.title3 || 'Discover Our Process';
    const subTitle = setting?.sub_title3 || 'Experience Excellence';
    const info = setting?.info1 || '<p>We provide top-tier services tailored to your needs. Visit our studio to see our work firsthand and discuss your vision with our expert team.</p>';
    
    const leftImage = setting?.footer_gateway_img ? `/storage/${setting.footer_gateway_img}` : '/default/noimage.png';
    const rightImage = setting?.bg_image ? `/storage/${setting.bg_image}` : '/default/noimage.png';

    return (
        <section className="py-5 md:py-[30px] bg-white">
            <div className="max-w-7xl mx-auto px-4">
                <div className="flex flex-col lg:flex-row items-center gap-8 lg:gap-12">
                    <div className="hidden lg:block lg:w-1/3 relative">
                        <div className="relative rounded-2xl overflow-hidden group aspect-[4/5]">
                            <img 
                                src={leftImage} 
                                alt="Studio Info Left" 
                                className="w-full h-full object-cover transition-transform duration-700 ease-out"
                                onError={(e) => { e.target.src = '/default/noimage.png'; }}
                            />
                        </div>
                    </div>

                    <div className="w-full lg:w-1/3 px-2 lg:px-0">
                        <h5 className="text-teal-600 font-bold text-sm md:text-base uppercase tracking-wide mb-4 text-left">
                            {title}
                        </h5>
                        <h3 className="text-gray-900 text-2xl md:text-3xl lg:text-4xl font-bold leading-tight mb-6 text-left">
                            {subTitle}
                        </h3>
                        <div 
                            className="text-gray-600 text-base leading-relaxed mb-8 text-left prose prose-teal max-w-none"
                            dangerouslySetInnerHTML={{ __html: info }}
                        />
                        <Link 
                            href="/search" 
                            className="inline-block px-8 py-3 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold uppercase tracking-wider rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 w-full lg:w-auto text-center"
                        >
                            Schedule a Studio Visit
                        </Link>
                    </div>

                    <div className="hidden lg:block lg:w-1/3 relative">
                        <div className="relative rounded-2xl overflow-hidden group aspect-[4/5]">
                            <img 
                                src={rightImage} 
                                alt="Studio Info Right" 
                                className="w-full h-full object-cover"
                                onError={(e) => { e.target.src = '/default/noimage.png'; }}
                            />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}