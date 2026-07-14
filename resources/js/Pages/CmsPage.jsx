import React, { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';

export default function CmsPage({ page, setting, metaTitle, metaDescription, metaKeywords }) {
    const [activeFaqIndex, setActiveFaqIndex] = useState(null);

    const toggleFaq = (index) => {
        setActiveFaqIndex(activeFaqIndex === index ? null : index);
    };
    const pageTitle = page?.name || 'Page';
    return (
        <>
            <Head title={pageTitle} />
            {metaDescription && (
                <Head>
                    <meta name="description" content={metaDescription} />
                </Head>
            )}
            {metaKeywords && (
                <Head>
                    <meta name="keywords" content={metaKeywords} />
                </Head>
            )}
            <FrontLayout>
                <Breadcrumb items={[{ title: 'Home', url: '/' }, { title: pageTitle, url: '' }]} />
                
                <section className="py-12 bg-white">
                    <div className="max-w-7xl mx-auto px-4">
                        

                        {page?.excerpt && (
                            <div className="mb-8">
                                <p className="text-lg text-gray-600 leading-relaxed">
                                    {page.excerpt}
                                </p>
                            </div>
                        )}

                        {page?.description && (
                            <div className="mb-12 prose prose-lg max-w-none text-gray-700">
                                <div dangerouslySetInnerHTML={{ __html: page.description }} />
                            </div>
                        )}

                        {page?.highlight && Array.isArray(page.highlight) && page.highlight.length > 0 && (
                            <div className="mb-12">
                                <h3 className="text-xl font-bold text-gray-800 mb-6 pb-2 border-b-2 border-gray-200 flex items-center gap-2">
                                    <span className="text-teal-600">Highlights</span> Point
                                </h3>
                                <div className="space-y-4">
                                    {page.highlight.map((highlight, index) => (
                                        <div key={index} className="flex items-start">
                                            <div className="w-6 h-6 bg-teal-600 text-white rounded-full flex items-center justify-center mr-3 mt-0.5 flex-shrink-0">
                                                <svg className="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                            <div className="text-gray-700 font-medium leading-relaxed">
                                                {highlight}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                        {page?.faqs && Array.isArray(page.faqs) && page.faqs.length > 0 && (
                            <div className="mb-12">
                                <h3 className="text-xl font-bold text-gray-800 mb-6 pb-2 border-b-2 border-gray-200 flex items-center gap-2">
                                    <span className="text-teal-600">Common</span> Questions
                                </h3>
                                <div className="border-b border-gray-200">
                                    {page.faqs.map((faq, index) => (
                                        <div key={index} className="border-b border-gray-200 last:border-b-0">
                                            <button 
                                                onClick={() => toggleFaq(index)}
                                                className="w-full py-4 font-bold text-lg text-gray-800 cursor-pointer transition-colors flex justify-between items-center select-none hover:text-teal-600 text-left"
                                            >
                                                <span>{faq.label || ''}</span>
                                                <svg 
                                                    className={`w-4 h-4 text-gray-500 transition-transform duration-300 ${activeFaqIndex === index ? 'rotate-180 text-teal-600' : ''}`} 
                                                    fill="none" 
                                                    stroke="currentColor" 
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                            
                                            {activeFaqIndex === index && (
                                                <div className="pb-4 text-base text-gray-600 leading-relaxed animate-fadeIn">
                                                    <div dangerouslySetInnerHTML={{ __html: faq.detail || '' }} />
                                                </div>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                    </div>
                </section>
            </FrontLayout>
        </>
    );
}