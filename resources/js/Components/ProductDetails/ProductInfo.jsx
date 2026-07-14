import React from 'react';
import { Link } from '@inertiajs/react';
export default function ProductInfo({ 
  product, selectedVariant, setSelectedVariant, currentPrice, oldPrice, stock, sku, discount, savings, handleAddToCart 
}) {
  return (
    <div className="lg:col-span-6">
      <h1 className="text-2xl md:text-3xl font-bold text-gray-900 mb-3">{product.name}</h1>
       <div className="flex flex-wrap items-center gap-4 mb-2 text-sm border-b border-gray-100 pb-4">
        <div className="flex items-center gap-1.5 bg-amber-50 px-2.5 py-1 rounded-md">
          <span className="text-amber-500 text-base tracking-tight">★★★★★</span>
          <span className="font-bold text-gray-800">{product.average_rating || '0.0'}</span>
        </div>
        <span className="text-gray-500 font-medium">{product.reviews?.length || 0} Reviews</span>
        <span className="text-gray-300">•</span>
        <span className="text-gray-500 font-medium">{product.view_count}+ Views</span>
      </div>

      <div className="bg-gray-50 border border-gray-200 rounded-lg p-5 mb-5">
        <div className="flex items-center justify-between mb-2">
          <div className="flex items-baseline gap-3">
            <span className="text-3xl font-bold text-amber-600">${Number(currentPrice).toFixed(2)}</span>
            {oldPrice > currentPrice && (
              <span className="text-lg text-gray-400 line-through">${Number(oldPrice).toFixed(2)}</span>
            )}
          </div>
          {savings > 0 && (
            <span className="bg-teal-500 text-white px-3 py-1 rounded-md text-sm font-semibold">
              Save ${savings}
            </span>
          )}
        </div>
      </div>

      <div className="text-gray-700 mb-6 leading-relaxed">
        <p>{product.excerpt}</p>
      </div>

      <div className="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 space-y-3">
        <div className="flex items-center gap-3 text-sm">
          <span className="font-semibold text-gray-700 w-24">Availability:</span>
          <span className={stock > 0 ? 'text-teal-600 font-semibold' : 'text-red-500 font-semibold'}>
            {stock > 0 ? `In Stock (${stock} items)` : 'Out of Stock'}
          </span>
        </div>
        <div className="flex items-center gap-3 text-sm">
          <span className="font-semibold text-gray-700 w-24">SKU:</span>
          <span className="text-gray-700">{sku || 'N/A'}</span>
        </div>
        {product.category && (
          <div className="flex items-center gap-3 text-sm">
            <span className="font-semibold text-gray-700 w-24">Category:</span>
            <Link 
              href={`/search/${product.category.slug}`} 
              className="text-amber-600 hover:text-amber-700 hover:underline font-medium transition-colors"
            >
              {product.category.name}
            </Link>
          </div>
        )}
        {product.brand && (
          <div className="flex items-center gap-3 text-sm">
            <span className="font-semibold text-gray-700 w-24">Brand:</span>
            <span className="text-amber-600 hover:underline cursor-pointer">{product.brand.name}</span>
          </div>
        )}
      </div>

      {product.variants && product.variants.length > 0 && (
        <div className="mb-6">
          <label className="block font-semibold text-gray-900 mb-2">Select Variant:</label>
          <p className="text-sm text-gray-500 mb-3">Choose your preferred option</p>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
            {product.variants.map((variant, idx) => (
              <button 
                key={variant.id} 
                onClick={() => setSelectedVariant(variant)} 
                className={`flex justify-between items-center p-4 border-2 rounded-lg transition-all ${
                  selectedVariant?.id === variant.id 
                    ? 'border-amber-500 bg-amber-50' 
                    : 'border-gray-200 hover:border-amber-300 hover:bg-gray-50'
                }`}
              >
                <div>
                  <span className="block font-semibold text-gray-900 text-sm">{variant.sku || `Option ${idx + 1}`}</span>
                  <span className="text-xs text-gray-500">{variant.stock} in stock</span>
                </div>
                <span className={`font-bold text-lg ${selectedVariant?.id === variant.id ? 'text-amber-600' : 'text-gray-600'}`}>
                  ${Number(variant.price).toFixed(2)}
                </span>
              </button>
            ))}
          </div>
        </div>
      )}

      <button 
        onClick={handleAddToCart} 
        disabled={stock <= 0} 
        className={`w-full py-4 rounded-lg font-bold text-base transition-all shadow-lg ${
          stock > 0 
            ? 'bg-teal-500 hover:bg-amber-600 text-white hover:shadow-xl' 
            : 'bg-gray-300 text-gray-500 cursor-not-allowed'
        }`}
      >
        {stock > 0 ? 'ADD TO CART' : 'OUT OF STOCK'}
      </button>
    </div>
  );
}