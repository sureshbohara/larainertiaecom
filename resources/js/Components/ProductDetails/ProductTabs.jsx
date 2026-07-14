import React, { useState } from 'react';

export default function ProductTabs({ 
  product, activeTab, setActiveTab, showReviewForm, setShowReviewForm, reviewData, setReviewData, submitReview, renderStars 
}) {
  return (
    <div className="mt-10">
     <div className="border-b border-gray-200 mb-8">
      <nav className="flex gap-8 overflow-x-auto scrollbar-hide">
        {[
          { id: 'description', label: 'Description' },
          { id: 'specifications', label: 'Specifications', condition: product.specifications && product.specifications.length > 0 },
          { id: 'reviews', label: 'Reviews' },
          { id: 'video', label: 'Video', condition: product.video_link },
          { id: 'faqs', label: "FAQ's", condition: product.faqs && product.faqs.length > 0 }
        ].map((tab) => {
          if (tab.condition === false) return null;
          const isActive = activeTab === tab.id;
          return (
            <button 
              key={tab.id}
              onClick={() => setActiveTab(tab.id)} 
              className={`pb-4 text-sm font-bold tracking-wide uppercase transition-all duration-200 relative whitespace-nowrap ${
                isActive ? 'text-teal-700' : 'text-gray-500 hover:text-teal-600'
              }`}
            >
              {tab.label}
              {isActive && (
                <span className="absolute bottom-0 left-0 right-0 h-1 bg-teal-600 rounded-t-full"></span>
                )}
            </button>
            );
        })}
      </nav>
    </div>

    <div className="max-w-4xl">
      
      {activeTab === 'description' && (
        <div className="animate-fadeIn">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">Product Description</h3>
          <div className="text-gray-700 leading-relaxed space-y-4" dangerouslySetInnerHTML={{ __html: product.description }} />
        </div>
        )}

      {activeTab === 'specifications' && product.specifications && (
        <div className="animate-fadeIn">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">Technical Specifications</h3>
          <table className="w-full border-collapse">
            <tbody>
              {product.specifications.map((spec, idx) => (
                <tr key={idx} className={idx % 2 === 0 ? 'bg-gray-50' : 'bg-white'}>
                  <th className="p-3 border border-gray-200 text-left font-semibold text-gray-700 w-1/3">{spec.label}</th>
                  <td className="p-3 border border-gray-200 text-gray-600">{spec.value}</td>
                </tr>
                ))}
            </tbody>
          </table>
        </div>
        )}

      {activeTab === 'reviews' && (
        <div id="reviews" className="animate-fadeIn">
          <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
              <h3 className="text-lg font-semibold text-gray-900 mb-2">Customer Reviews</h3>
              <div className="flex items-center gap-3">
                <span className="text-3xl font-bold text-gray-900">{product.average_rating || '0'}</span>
                <div>
                  <div className="text-yellow-400 text-lg">★★★★★</div>
                  <span className="text-sm text-gray-500">Based on {product.reviews?.length || 0} reviews</span>
                </div>
              </div>
            </div>
            <button onClick={() => setShowReviewForm(!showReviewForm)} className="bg-amber-500 hover:bg-amber-600 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-md">
              Write a Review
            </button>
          </div>

          {showReviewForm && (
            <div className="bg-gray-50 p-6 rounded-lg mb-6 animate-fadeIn border border-gray-200">
              <h4 className="font-semibold text-gray-900 mb-4">Write Your Review</h4>
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                  <input type="text" value={reviewData.name} onChange={(e) => setReviewData({...reviewData, name: e.target.value})} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" placeholder="Enter your name" />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Your Rating</label>
                  <div className="flex flex-row-reverse justify-end gap-1">
                    {[5, 4, 3, 2, 1].map((star) => (
                      <React.Fragment key={star}>
                        <input type="radio" name="rating" id={`star${star}`} value={star} className="hidden" onChange={() => setReviewData({...reviewData, rating: star})} />
                        <label htmlFor={`star${star}`} className={`text-3xl cursor-pointer transition-transform hover:scale-110 ${reviewData.rating >= star ? 'text-yellow-400' : 'text-gray-300'}`}>★</label>
                      </React.Fragment>
                      ))}
                  </div>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Your Review</label>
                  <textarea rows="3" value={reviewData.text} onChange={(e) => setReviewData({...reviewData, text: e.target.value})} className="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none" placeholder="Share your experience..."></textarea>
                </div>
                <button onClick={submitReview} className="bg-amber-500 hover:bg-amber-600 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-md">Submit Review</button>
              </div>
            </div>
            )}

          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {product.reviews && product.reviews.length > 0 ? (
              product.reviews.map((review, idx) => {
                const reviewerName = review.user?.name || review.reviewer_name || review.name || 'Guest';
                const initials = reviewerName.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
                return (
                  <div key={idx} className="bg-white border border-gray-200 p-4 rounded-lg">
                    <div className="flex justify-between items-start mb-3">
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 text-white flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-sm">{initials}</div>
                        <div>
                          <strong className="block text-gray-900 text-sm">{reviewerName}</strong>
                          <span className="text-xs text-gray-400">{new Date(review.created_at).toLocaleDateString()}</span>
                        </div>
                      </div>
                      <span className="text-yellow-400 text-lg">{renderStars(review.rating)}</span>
                    </div>
                    <p className="text-gray-600 text-sm leading-relaxed">{review.review_text || review.content || review.review}</p>
                  </div>
                  );
              })
              ) : (
              <p className="text-gray-500 text-center col-span-2 py-8">No approved reviews yet. Be the first to review this product!</p>
              )}
            </div>
          </div>
          )}

        {activeTab === 'video' && product.video_link && (
          <div className="animate-fadeIn">
            <h3 className="text-lg font-semibold text-gray-900 mb-4">Product Video</h3>
            <div className="relative pb-[56.25%] h-0 overflow-hidden rounded-lg bg-black">
              <iframe src={product.video_link.includes('youtube') || product.video_link.includes('youtu.be') ? `https://www.youtube.com/embed/${product.video_link.split('v=')[1]?.split('&')[0] || product.video_link.split('/').pop()}` : product.video_link.replace('vimeo.com/', 'player.vimeo.com/video/')} className="absolute top-0 left-0 w-full h-full border-0" allowFullScreen title="Product Video" />
            </div>
          </div>
          )}

        {activeTab === 'faqs' && product.faqs && (
          <div className="animate-fadeIn space-y-3">
            <h3 className="text-lg font-semibold text-gray-900 mb-4">Frequently Asked Questions</h3>
            {product.faqs.map((faq, idx) => <FaqItem key={idx} question={faq.question} answer={faq.answer} />)}
            </div>
            )}
        </div>
        </div>
        );
        }

      function FaqItem({ question, answer }) {
        const [isOpen, setIsOpen] = useState(false);
        return (
          <div className="border border-gray-200 rounded-lg overflow-hidden bg-white mb-3">
            <button onClick={() => setIsOpen(!isOpen)} className="w-full text-left p-4 bg-gray-50 hover:bg-gray-100 font-medium text-gray-900 flex justify-between items-center transition-colors">
              <span>{question}</span>
              <span className={`text-xl transition-transform duration-300 ${isOpen ? 'rotate-45' : ''}`}>+</span>
            </button>
            <div className={`overflow-hidden transition-all duration-300 ease-in-out ${isOpen ? 'max-h-96' : 'max-h-0'}`}>
              <div className="p-4 text-gray-600 leading-relaxed border-t border-gray-200" dangerouslySetInnerHTML={{ __html: answer }} />
            </div>
          </div>
          );
      }