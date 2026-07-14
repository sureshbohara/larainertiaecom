import React from 'react';
import { Link } from '@inertiajs/react';
import { formatPrice } from '../Utils/helpers';
import { FiTrash2, FiMinus, FiPlus } from 'react-icons/fi';

export default function CartItem({ item, onUpdate, onRemove }) {
  const imageUrl = item.image_url || (item.image ? `/storage/${item.image}` : '/default/noimage.png');

  const handleUpdate = (newQuantity) => {
    onUpdate(item.id, item.variant_id || null, newQuantity);
  };

  const handleRemove = () => {
    onRemove(item.id, item.variant_id || null);
  };

  return (
    <div className="flex flex-col sm:flex-row gap-4 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
      
      <div className="w-full sm:w-28 h-28 flex-shrink-0 bg-gray-50 rounded-lg overflow-hidden border border-gray-200">
        <Link href={`/products/${item.slug}`}>
          <img src={imageUrl} alt={item.name} className="w-full h-full object-contain p-2" />
        </Link>
      </div>

      <div className="flex-1 flex flex-col justify-between">
        <div>
          <Link href={`/products/${item.slug}`} className="font-bold text-gray-900 hover:text-teal-600 transition-colors line-clamp-2">
            {item.name}
          </Link>
          
          {item.variant_name && (
            <p className="text-sm text-gray-600 mt-2 flex items-center gap-2">
              <span className="bg-teal-50 text-teal-700 px-2.5 py-1 rounded-md text-xs font-bold border border-teal-100">
                Variant: {item.variant_name}
              </span>
            </p>
          )}
          
          <p className="text-xs text-gray-400 mt-1">SKU: {item.sku || 'N/A'}</p>
        </div>

        <div className="flex items-center justify-between mt-4">
          <span className="text-lg font-bold text-amber-600">{formatPrice(item.price)}</span>
          
          <div className="flex items-center gap-3">
            <div className="flex items-center border border-gray-300 rounded-lg overflow-hidden">
              <button 
                onClick={() => handleUpdate(item.quantity - 1)}
                className="px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-600 transition-colors disabled:opacity-50"
                disabled={item.quantity <= 1}
              >
                <FiMinus className="w-4 h-4" />
              </button>
              <span className="px-4 py-2 font-bold text-gray-900 min-w-[3rem] text-center bg-white border-x border-gray-300">
                {item.quantity}
              </span>
              <button 
                onClick={() => handleUpdate(item.quantity + 1)}
                className="px-3 py-2 bg-gray-50 hover:bg-gray-100 text-gray-600 transition-colors"
              >
                <FiPlus className="w-4 h-4" />
              </button>
            </div>

            <button 
              onClick={handleRemove}
              className="p-2.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all"
              title="Remove item"
            >
              <FiTrash2 className="w-5 h-5" />
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}