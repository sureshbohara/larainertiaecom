import React, { useState } from 'react';
import { Head } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';

export default function FAQs({ faqs }) {
    const [activeIndex, setActiveIndex] = useState(0);

    const toggleAccordion = (index) => {
        setActiveIndex(activeIndex === index ? null : index);
    };

    return (
        <>
            <Head title="FAQs" />
            <FrontLayout>
                <Breadcrumb items={[{ title: 'Home', url: '/' }, { title: 'FAQs', url: '' }]} />
                
                <section className="py-4 bg-white">
                     <div className="max-w-7xl mx-auto px-4">
                        <h1 className="text-2xl font-bold mb-8 text-center text-gray-800">Frequently Asked Questions</h1>
                        
                        {faqs && faqs.length > 0 ? (
                            <div className="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                {faqs.map((faq, index) => {
                                    const isActive = activeIndex === index;
                                    
                                    return (
                                        <div key={faq.id} className="border-b border-gray-200 last:border-b-0">
                                            <button
                                                onClick={() => toggleAccordion(index)}
                                                className={`w-full flex justify-between items-center p-5 text-left transition-colors duration-200 
                                                    ${isActive ? 'bg-blue-50 text-blue-700' : 'bg-white text-gray-800 hover:bg-gray-50'}`}
                                            >
                                                <h3 className="font-semibold text-lg pr-4">{faq.question}</h3>
                                                <svg 
                                                    xmlns="http://www.w3.org/2000/svg" 
                                                    className={`h-6 w-6 flex-shrink-0 transition-transform duration-300 ${isActive ? 'rotate-180 text-blue-600' : 'text-gray-500'}`} 
                                                    fill="none" 
                                                    viewBox="0 0 24 24" 
                                                    stroke="currentColor"
                                                >
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        
                                            <div 
                                                className={`transition-all duration-300 ease-in-out overflow-hidden ${
                                                    isActive ? 'max-h-[1000px] opacity-100' : 'max-h-0 opacity-0'
                                                }`}
                                            >
                                                <div className="p-5 pt-0 text-gray-600 leading-relaxed">
                                                    {faq.answer}
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        ) : (
                            <p className="text-gray-600 text-center py-8">No FAQs available at the moment.</p>
                        )}
                    </div>
                </section>
            </FrontLayout>
        </>
    );
}