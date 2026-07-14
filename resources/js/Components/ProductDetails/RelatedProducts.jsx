import React from 'react';
import ProductCard from '../ProductCard';

export default function RelatedProducts({ relatedProducts }) {
  if (!relatedProducts || relatedProducts.length === 0) return null;

  return (
    <div className="mt-12">
      <div className="bg-amber-500 text-white text-center py-3 rounded-t-lg mb-4">
        <h3 className="text-xl font-bold">Related Products</h3>
      </div>
      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
        {relatedProducts.map(p => (
          <ProductCard key={p.id} product={p} />
        ))}
      </div>
    </div>
  );
}