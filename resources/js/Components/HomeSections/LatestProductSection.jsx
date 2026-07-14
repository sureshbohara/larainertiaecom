import React from 'react';
import { FiArrowRight } from 'react-icons/fi';
import ProductCard from '../ProductCard';

export default function LatestProductSection({ products }) {
    if (!products || products.length === 0) return null;

    return (
        <section className="bg-gray-50 py-5 md:py-[30px]">
            <div className="max-w-7xl mx-auto px-4">
                <div className="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
                    <h2 className="text-xl md:text-2xl font-bold text-gray-900">
                        Gift Sets & Discovery
                    </h2>
                    <a href="/search" className="text-gray-600 hover:text-teal-600 font-medium text-sm flex items-center space-x-1 transition-colors">
                        <span>See All</span>
                        <FiArrowRight className="text-sm" />
                    </a>
                </div>

                <div className="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
                    {products.map((product) => (
                        <ProductCard key={product.id} product={product} />
                    ))}
                </div>
            </div>
        </section>
    );
}