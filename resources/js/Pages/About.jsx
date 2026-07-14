import React from 'react';
import { Head, usePage } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';

export default function About() {
    const { setting } = usePage().props;

    const info2 = setting?.info2;
    const features = [
        { icon: '🛡️', title: '1 Year AL Jazeera', desc: 'Brand Warranty' },
        { icon: '↩️', title: '30 Day Return', desc: 'Easy Returns' },
        { icon: '💵', title: 'Cash on Delivery', desc: 'Pay when you receive' },
        { icon: '🚚', title: 'Free Shipping', desc: 'On orders over $50' }
    ];

    return (
        <>
        <Head title="About Us" />
        <FrontLayout>
            <Breadcrumb items={[{ title: 'Home', url: '/' }, { title: 'About Us', url: '' }]} />
            <section className="py-12 bg-white">
             <div className="max-w-7xl mx-auto px-4">
                <h1 className="text-3xl md:text-4xl font-bold text-gray-800 mb-4">About Us</h1>
                <div 
                    className="text-gray-600 text-base leading-relaxed prose prose-teal max-w-none text-left"
                    dangerouslySetInnerHTML={{ __html: info2 }}
                />
            </div>
        </section>

        <section className="py-12 bg-gray">
         <div className="max-w-7xl mx-auto px-4">
            
            <div className="text-center mb-10">
                <h2 className="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Why Shop With Us</h2>
                <p className="text-gray-600 mt-4">We offer the best shopping experience with these guarantees.</p>
            </div>


            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {features.map((item, idx) => (
                    <div 
                        key={idx} 
                        className="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-center group"
                    >
                        <div className="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">
                            {item.icon}
                        </div>
                        <h3 className="text-gray-900 font-semibold text-lg mb-2">{item.title}</h3>
                        <p className="text-gray-500 text-sm">{item.desc}</p>
                    </div>
                    ))}
            </div>
        </div>
    </section>
</FrontLayout>
</>
);
}