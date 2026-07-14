import React, { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';
import ProductGallery from '../Components/ProductDetails/ProductGallery';
import ProductInfo from '../Components/ProductDetails/ProductInfo';
import WhyShopWithUs from '../Components/ProductDetails/WhyShopWithUs';
import ProductTabs from '../Components/ProductDetails/ProductTabs';
import RelatedProducts from '../Components/ProductDetails/RelatedProducts';
import { useCart } from '../Context/CartContext';
import toast from 'react-hot-toast';

export default function ProductDetails({ product, relatedProducts }) {
  const { addToCart } = useCart();
  
   const [mainImage, setMainImage] = useState(
    product.image_url || (product.image ? `/storage/${product.image}` : '')
  );
  const [activeTab, setActiveTab] = useState('description');
  
  // Review form state
  const [showReviewForm, setShowReviewForm] = useState(false);
  const [reviewData, setReviewData] = useState({ name: '', rating: 0, text: '' });

  // Variant selection
  const initialVariant = product.variants?.find(v => v.is_default) || product.variants?.[0];
  const [selectedVariant, setSelectedVariant] = useState(initialVariant || null);

  // Dynamic pricing and stock based on selected variant
  const currentPrice = selectedVariant ? selectedVariant.price : (product.sales_price || product.price);
  const oldPrice = selectedVariant ? (selectedVariant.old_price || product.previous_price) : product.previous_price;
  const stock = selectedVariant ? selectedVariant.stock : product.stock;
  const sku = selectedVariant ? (selectedVariant.sku || product.sku) : product.sku;

  const discount = oldPrice > currentPrice ? Math.round(((oldPrice - currentPrice) / oldPrice) * 100) : 0;
  const savings = oldPrice > currentPrice ? (oldPrice - currentPrice).toFixed(2) : 0;

  // Breadcrumb
  const breadcrumbItems = [
    { title: 'Home', url: '/' },
    ...(product.category?.parent ? [{ title: product.category.parent.name, url: `/categories/${product.category.parent.slug}` }] : []),
    ...(product.category ? [{ title: product.category.name, url: `/categories/${product.category.slug}` }] : []),
    { title: product.name, url: '' }
  ];

  // Add to cart handler
  const handleAddToCart = () => {
    if (stock <= 0) return toast.error('This product is out of stock!');
    
    const cartProduct = {
      id: product.id,
      name: product.name,
      image: product.image,
      image_url: product.image_url,
      slug: product.slug,
      price: currentPrice,
      oldPrice: oldPrice,
      stock: stock,
      variant_id: selectedVariant?.id || null,
      variant_name: selectedVariant ? (selectedVariant.sku || `Option ${selectedVariant.id}`) : 'Default',
      sku: sku
    };
    
    addToCart(cartProduct, 1);
    toast.success('Added to cart!');
  };

  // Submit review handler
  const submitReview = () => {
    if (!reviewData.rating) return toast.error('Please select a star rating!');
    if (!reviewData.text.trim()) return toast.error('Please write your review!');
    if (!reviewData.name.trim()) return toast.error('Please enter your name!');

    const reviewUrl = `/product/${product.id}/review`;

    router.post(reviewUrl, {
      rating: reviewData.rating,
      review_text: reviewData.text,
      reviewer_name: reviewData.name
    }, {
      preserveScroll: true,
      onSuccess: () => {
        toast.success('Review submitted successfully! It will appear after admin approval.');
        setShowReviewForm(false);
        setReviewData({ name: '', rating: 0, text: '' });
      },
      onError: (errors) => {
        const errorMsg = Object.values(errors)[0];
        toast.error(errorMsg || 'Something went wrong. Please try again.');
      }
    });
  };

  // Star renderer
  const renderStars = (rating) => [...Array(5)].map((_, i) => (
    <span key={i} className={i < rating ? 'text-yellow-400' : 'text-gray-300'}>★</span>
  ));

  return (
    <>
      <Head title={product.meta_title || product.name} />
      <FrontLayout>
        <Breadcrumb items={breadcrumbItems} />

        <section className="py-8 bg-white">
          <div className="max-w-7xl mx-auto px-4">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
              
              {/* 1. Gallery Section */}
              <ProductGallery 
                product={product} 
                mainImage={mainImage} 
                setMainImage={setMainImage} 
                discount={discount} 
              />

              {/* 2. Product Info Section */}
              <ProductInfo 
                product={product}
                selectedVariant={selectedVariant}
                setSelectedVariant={setSelectedVariant}
                currentPrice={currentPrice}
                oldPrice={oldPrice}
                stock={stock}
                sku={sku}
                discount={discount}
                savings={savings}
                handleAddToCart={handleAddToCart}
              />

              {/* 3. Sidebar Section */}
              <WhyShopWithUs />
              
            </div>

            {/* 4. Tabs Section */}
            <ProductTabs 
              product={product}
              activeTab={activeTab}
              setActiveTab={setActiveTab}
              showReviewForm={showReviewForm}
              setShowReviewForm={setShowReviewForm}
              reviewData={reviewData}
              setReviewData={setReviewData}
              submitReview={submitReview}
              renderStars={renderStars}
            />

            {/* 5. Related Products Section */}
            <RelatedProducts relatedProducts={relatedProducts} />

          </div>
        </section>
      </FrontLayout>
    </>
  );
}