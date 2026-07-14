import React, { useState } from 'react';

export default function ProductGallery({ product, mainImage, setMainImage, discount }) {
  const rawGallery = product.gallery || [];
  const galleryImages = Array.isArray(rawGallery) ? rawGallery : [];
  
  const [isZoomed, setIsZoomed] = useState(false);
  const [zoomPosition, setZoomPosition] = useState({ x: 50, y: 50 });

  const handleMouseMove = (e) => {
    const { left, top, width, height } = e.currentTarget.getBoundingClientRect();
    const x = ((e.clientX - left) / width) * 100;
    const y = ((e.clientY - top) / height) * 100;
    setZoomPosition({ x, y });
  };

  return (
    <div className="lg:col-span-3">
      <div className="sticky top-20 bg-white border border-gray-200  p-3">
        <div 
          className="relative bg-gray-50 mb-4 aspect-square group border border-gray-200 cursor-zoom-in"
          onMouseEnter={() => setIsZoomed(true)}
          onMouseLeave={() => setIsZoomed(false)}
          onMouseMove={handleMouseMove}
        >
          <img 
            src={mainImage} 
            alt={product.name} 
            className={`w-full h-full object-contain transition-transform duration-100 ease-linear ${
              isZoomed ? 'scale-[2.5]' : 'scale-100 group-hover:scale-105'
            }`}
            style={isZoomed ? { transformOrigin: `${zoomPosition.x}% ${zoomPosition.y}%` } : {}}
            onError={(e) => {
              e.target.onerror = null;
              e.target.src = '/default/noimage.png'; 
            }}
          />
          
          {discount > 0 && (
            <span className="absolute top-3 right-3 bg-amber-500 text-white px-3 py-1 rounded-md text-sm font-bold shadow-sm z-10 pointer-events-none">
              {discount}% OFF
            </span>
          )}
        </div>
             
        {galleryImages.length > 0 && (
          <div className="grid grid-cols-4 gap-2">
            {galleryImages.map((img, idx) => {
              const imageUrl = `/storage/${img}`;
              return (
                <button 
                  key={idx} 
                  onClick={() => setMainImage(imageUrl)} 
                  className={`border-2 overflow-hidden aspect-square transition-all ${
                    mainImage === imageUrl ? 'border-amber-500 shadow-md' : 'border-gray-200 hover:border-amber-300'
                  }`}
                >
                  <img 
                    src={imageUrl} 
                    alt={`Thumb ${idx + 1}`} 
                    className="w-full h-full object-contain p-2" 
                    onError={(e) => { e.target.style.display = 'none'; }}
                  />
                </button>
              );
            })}
          </div>
        )}
      </div>
    </div>
  );
}