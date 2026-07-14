import React from 'react';

export default function WhyShopWithUs() {
  const features = [
    { icon: '🛡️', title: '1 Year AL Jazeera', desc: 'Brand Warranty' },
    { icon: '↩️', title: '30 Day Return', desc: 'Easy Returns' },
    { icon: '💵', title: 'Cash on Delivery', desc: 'Pay when you receive' },
    { icon: '🚚', title: 'Free Shipping', desc: 'On orders over $50' }
  ];

  return (
    <div className="lg:col-span-3">
      <div className="sticky top-20 bg-white border border-gray-200 rounded-lg p-5">
        <h4 className="text-lg font-bold text-gray-900 mb-4 pb-3 border-b-2 border-amber-500"> Why Shop With Us </h4>
        <div className="space-y-4">
          {features.map((item, idx) => (
            <div key={idx} className="flex items-start gap-3 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
              <span className="text-2xl">{item.icon}</span>
              <div>
                <strong className="block text-gray-900 text-sm font-semibold">{item.title}</strong>
                <p className="text-gray-500 text-xs mt-0.5">{item.desc}</p>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}