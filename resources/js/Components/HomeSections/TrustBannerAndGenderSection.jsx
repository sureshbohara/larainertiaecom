import React from 'react';
import { Link } from '@inertiajs/react';
import { FiArrowRight, FiShoppingBag } from 'react-icons/fi';

export default function TrustBannerAndGenderSection({ forMenCategory, forWomenCategory }) {
    const renderCategory = (category, gradientColor) => {
        if (!category) return null;

        return (
            <div className="group relative">

                <div className="flex items-center gap-3 mb-4">
                    <div 
                        className="w-10 h-10 rounded-full flex items-center justify-center shadow-lg"
                        style={{ background: gradientColor }}
                    >
                        <FiShoppingBag className="text-white text-lg" />
                    </div>
                    <h2 className="text-white text-lg md:text-2xl font-bold tracking-wider">
                        {category.name?.toUpperCase()}
                    </h2>
                </div>


                <Link href={`/search/${category.slug}`} className="block mb-4">
                <div className="relative rounded-xl overflow-hidden shadow-2xl">
                    <img 
                        src={category.image ? `/storage/${category.image}` : '/default/noimage.png'} 
                        alt={category.name} 
                        className="w-full h-48 sm:h-56 md:h-64 lg:h-80 object-cover group-hover:scale-105 transition-transform duration-500"
                        onError={(e) => { e.target.src = '/default/noimage.png'; }}
                    />

                    <div className="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                    
                    <div className="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
                        <span className="text-white font-bold text-lg opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 bg-black/50 px-6 py-2 rounded-full">
                            Shop Now
                        </span>
                    </div>


                    <div 
                        className="absolute top-3 left-3 px-3 py-1 rounded-full text-white text-xs font-bold shadow-lg"
                        style={{ background: gradientColor }}
                    >
                        {category.children?.length || 0} Categories
                    </div>
                </div>
            </Link>

            
            {category.children && category.children.length > 0 && (
                <div className="flex flex-wrap gap-2 mb-5">
                    {category.children.slice(0, 5).map((child) => (
                        <Link
                            key={child.id}
                            href={`/search/${child.slug}`}
                            className="px-3 py-1.5 md:px-4 md:py-2 border border-white/30 text-white text-xs md:text-sm font-medium rounded-full hover:bg-white hover:text-gray-900 transition-all duration-300 backdrop-blur-sm"
                        >
                            {child.name}
                        </Link>
                        ))}
                    {category.children.length > 5 && (
                        <Link
                            href={`/search/${category.slug}`}
                            className="px-3 py-1.5 md:px-4 md:py-2 bg-white/20 text-white text-xs md:text-sm font-medium rounded-full hover:bg-white/30 transition-all duration-300"
                        >
                            +{category.children.length - 5} More
                        </Link>
                        )}
                </div>
                )}


            <Link
                href={`/search/${category.slug}`}
                className="group/btn inline-flex items-center gap-2 px-6 md:px-8 py-3 text-gray-900 font-bold text-sm md:text-base rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300"
                style={{ background: gradientColor }}
            >
                <span>VIEW ALL {category.name?.toUpperCase()}</span>
                <FiArrowRight className="text-lg group-hover/btn:translate-x-1 transition-transform duration-300" />
            </Link>
        </div>
        );
};

return (
    <section className="py-8 md:py-12" style={{ background: 'linear-gradient(135deg, #2d1b3a 0%, #1a2a4a 50%, #0a3a3a 100%)' }}>
        <div className="max-w-7xl mx-auto px-4">

           <div className="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
            <h2 className="text-xl md:text-2xl font-bold text-white">
                 Shop by Category
            </h2>
            <a href="/search" className="text-white hover:text-teal-600 font-medium text-sm flex items-center space-x-1 transition-colors">
                <span>See All</span>
                <FiArrowRight className="text-sm" />
            </a>
        </div>


        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
            {renderCategory(forMenCategory, 'linear-gradient(135deg, #3b82f6 0%, #1e40af 100%)')}
            {renderCategory(forWomenCategory, 'linear-gradient(135deg, #ec4899 0%, #be185d 100%)')}
        </div>
    </div>
</section>
);
}