import React from 'react';
import { FiArrowRight } from 'react-icons/fi';
import { Link } from '@inertiajs/react';

export default function BrandSection({ brands }) {
    if (!brands || brands.length === 0) return null;
    
    return (
        <section className="bg-white py-5 md:py-[30px]">
            <div className="max-w-7xl mx-auto px-4">
                <div className="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
                    <h2 className="text-xl md:text-2xl font-bold text-gray-900">
                        Shop By Brand
                    </h2>
                    <a href="/search" className="text-gray-600 hover:text-teal-600 font-medium text-sm flex items-center space-x-1 transition-colors">
                        <span>See All</span>
                        <FiArrowRight className="text-sm" />
                    </a>
                </div>

                <div className="grid grid-cols-3 md:grid-cols-6 gap-4">
                    {brands.map(brand => (
                        <Link 
                            key={brand.id} 
                            href={`/search/${brand.slug}`}
                            className="group bg-white border border-gray-100 hover:border-teal-300 rounded-lg p-4 shadow-sm hover:shadow-md transition-all duration-300 flex items-center justify-center"
                        >
                            {brand.image && (
                                <img
                                    src={`/storage/${brand.image}`}
                                    alt={brand.name}
                                    title={brand.name}
                                    className="w-full h-20 object-contain grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-500"
                                    onError={(e) => {
                                        e.target.src = '/default/noimage.png';
                                    }}
                                />
                            )}
                        </Link>
                    ))}
                </div>
            </div>
        </section>
    );
}