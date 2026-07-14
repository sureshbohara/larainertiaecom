import React from 'react';
import { Link } from '@inertiajs/react';
import { formatPrice } from '../Utils/helpers';
import { useCart } from '../Context/CartContext';
import { FiShoppingCart } from 'react-icons/fi';
import toast from 'react-hot-toast';

export default function ProductCard({ product }) {
  const { addToCart } = useCart();

  const handleAddToCart = (e) => {
    e.preventDefault();
    e.stopPropagation();

    const cartItem = {
      id: product.id,
      name: product.name,
      price: product.sales_price || product.previous_price,
      image: product.image,
      image_url: product.image_url,
      slug: product.slug,
      sku: product.sku,
      stock: product.stock,
      variant_id: null,
      variant_name: null,
    };
    
    addToCart(cartItem, 1);
    toast.success('Added to cart!');
  };

  const currentPrice = product.sales_price || product.previous_price;
  const oldPrice = product.previous_price;
  
  const discountPercent = oldPrice && currentPrice && oldPrice > currentPrice
    ? Math.round(((oldPrice - currentPrice) / oldPrice) * 100)
    : (product.discount || 0);

  const rating = product.average_rating || product.rating || 0;

  return (
    <div className="group bg-white rounded-lg overflow-hidden border border-gray-100 hover:border-teal-200 hover:shadow-xl transition-all duration-300 h-full flex flex-col relative">
      
      <Link href={`/products/${product.slug}`} className="relative block overflow-hidden bg-gray-50">
        
        <img
          src={product.image_url || `/storage/${product.image}`}
          alt={product.name}
          className="w-full h-48 md:h-56 object-contain"
        />

        {discountPercent > 0 && (
          <div className="absolute top-3 left-3 bg-orange-500 text-white text-xs font-bold px-2 py-1 rounded">
            -{discountPercent}%
          </div>
        )}

        <div className="absolute inset-x-0 bottom-0 p-3 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0 bg-gradient-to-t from-black/50 to-transparent">
          <button
            onClick={handleAddToCart}
            className="w-full bg-teal-600 hover:bg-teal-700 text-white py-2.5 rounded-md font-semibold text-sm flex items-center justify-center space-x-2 shadow-lg transition-all hover:scale-[1.02]"
          >
            <FiShoppingCart className="text-base" />
            <span>ADD TO CART</span>
          </button>
        </div>
      </Link>

      <div className="p-3 md:p-4 flex flex-col flex-1">
        <Link href={`/products/${product.slug}`}>
          <h3 className="font-medium text-gray-700 text-sm md:text-base hover:text-teal-600 transition-colors line-clamp-2 min-h-[2.5rem] leading-snug">
            {product.name}
          </h3>
        </Link>

        <div className="mt-2 flex items-center flex-wrap gap-2">
          <p className="text-orange-500 font-bold text-base md:text-lg">
            {formatPrice(currentPrice)}
          </p>
          {oldPrice && oldPrice > currentPrice && (
            <p className="text-gray-400 text-xs md:text-sm line-through">
              {formatPrice(oldPrice)}
            </p>
          )}
        </div>

        {rating > 0 && (
          <div className="mt-2 flex items-center space-x-1">
            {[...Array(5)].map((_, i) => (
              <svg 
                key={i} 
                className={`w-4 h-4 ${i < Math.floor(rating) ? 'text-yellow-400 fill-yellow-400' : 'text-gray-300'}`}
                viewBox="0 0 24 24"
              >
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
            ))}
            <span className="text-xs text-gray-500 ml-1">({rating})</span>
          </div>
        )}
      </div>
    </div>
  );
}