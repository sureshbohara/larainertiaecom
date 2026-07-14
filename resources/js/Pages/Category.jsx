import React, { useState, useEffect } from 'react';
import { Head, router, Link } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';
import ProductCard from '../Components/ProductCard';
import { FiChevronDown, FiChevronUp, FiSearch } from 'react-icons/fi';

export default function Category({ 
  products, 
  availableBrands, 
  availableGenders, 
  availableTypes, 
  priceStats, 
  menuCategories, 
  pageTitle, 
  currentCategory,
  filters 
}) {
  const [localFilters, setLocalFilters] = useState(filters);
  const [openSections, setOpenSections] = useState({
    categories: true, gender: true, brand: true, type: true, price: true
  });

  useEffect(() => {
    setLocalFilters(filters);
  }, [filters]);

  const handleFilterChange = (key, value) => {
    const newFilters = { ...localFilters, [key]: value, page: 1 }; 
    setLocalFilters(newFilters);
    
    const queryParams = new URLSearchParams();
    Object.keys(newFilters).forEach(key => {
      if (newFilters[key] !== null && newFilters[key] !== '' && newFilters[key] !== '0') {
        queryParams.append(key, newFilters[key]);
      }
    });

    router.get(window.location.pathname + '?' + queryParams.toString(), {}, {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    });
  };

  const handleSearchSubmit = (e) => {
    e.preventDefault();
    handleFilterChange('search', localFilters.search);
  };

  const clearFilters = () => {
    const clearedFilters = {
      search: '', category: '', brand: '', gender: '', type: '', price: '', sort: '0', page: 1
    };
    setLocalFilters(clearedFilters);
    
    router.get(window.location.pathname, {}, {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    });
  };

  const toggleSection = (section) => {
    setOpenSections(prev => ({ ...prev, [section]: !prev[section] }));
  };

  // Breadcrumb logic
  const breadcrumbItems = [{ title: 'Home', url: '/' }];
  if (currentCategory) {
    if (currentCategory.parent) {
      breadcrumbItems.push({ title: currentCategory.parent.name, url: `/search/${currentCategory.parent.slug}` });
    }
    breadcrumbItems.push({ title: currentCategory.name, url: '' });
  } else {
    breadcrumbItems.push({ title: pageTitle, url: '' });
  }

  return (
    <>
      <Head title={`${pageTitle} - Shop`} />
      <FrontLayout>
        <Breadcrumb items={breadcrumbItems} />

        <section className="py-8 bg-white min-h-screen">
          <div className="max-w-7xl mx-auto px-4">
            <div className="flex flex-col lg:flex-row gap-8">
              
             
              <aside className="w-full lg:w-1/4 flex-shrink-0 hidden md:block">
                <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-5 sticky top-24">
                  <div className="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                    <h3 className="font-bold text-lg text-gray-900">Filters</h3>
                    <button onClick={clearFilters} className="text-sm text-red-500 hover:text-red-700 font-medium transition-colors">
                      Clear All
                    </button>
                  </div>

               
                  {menuCategories && menuCategories.length > 0 && (
                    <div className="mb-6 border-b border-gray-100 pb-4">
                      <button onClick={() => toggleSection('categories')} className="flex items-center justify-between w-full font-semibold text-gray-800 mb-3 hover:text-teal-600 transition-colors">
                        Categories {openSections.categories ? <FiChevronUp /> : <FiChevronDown />}
                      </button>
                      {openSections.categories && (
                        <div className="space-y-2">
                          {menuCategories.map(cat => (
                            <label key={cat.id} className="flex items-center gap-2 cursor-pointer group">
                              <input type="radio" name="category" value={cat.slug} checked={localFilters.category === cat.slug} onChange={(e) => handleFilterChange('category', e.target.value)} className="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500" />
                              <span className="text-sm text-gray-600 group-hover:text-teal-600 flex-1">{cat.name}</span>
                              <span className="text-xs text-gray-400">({cat.products_count_with_children})</span>
                            </label>
                          ))}
                        </div>
                      )}
                    </div>
                  )}

                
                  {availableGenders && Object.keys(availableGenders).length > 0 && (
                    <div className="mb-6 border-b border-gray-100 pb-4">
                      <button onClick={() => toggleSection('gender')} className="flex items-center justify-between w-full font-semibold text-gray-800 mb-3 hover:text-teal-600 transition-colors">
                        Gender {openSections.gender ? <FiChevronUp /> : <FiChevronDown />}
                      </button>
                      {openSections.gender && (
                        <div className="space-y-2">
                          {Object.entries(availableGenders).map(([gender, count]) => (
                            <label key={gender} className="flex items-center gap-2 cursor-pointer group">
                              <input type="radio" name="gender" value={gender} checked={localFilters.gender === gender} onChange={(e) => handleFilterChange('gender', e.target.value)} className="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500" />
                              <span className="text-sm text-gray-600 group-hover:text-teal-600 flex-1 capitalize">{gender}</span>
                              <span className="text-xs text-gray-400">({count})</span>
                            </label>
                          ))}
                        </div>
                      )}
                    </div>
                  )}

              
                  {availableBrands && availableBrands.length > 0 && (
                    <div className="mb-6 border-b border-gray-100 pb-4">
                      <button onClick={() => toggleSection('brand')} className="flex items-center justify-between w-full font-semibold text-gray-800 mb-3 hover:text-teal-600 transition-colors">
                        Brand {openSections.brand ? <FiChevronUp /> : <FiChevronDown />}
                      </button>
                      {openSections.brand && (
                        <div className="space-y-2 max-h-60 overflow-y-auto custom-scrollbar pr-1">
                          {availableBrands.map(brand => (
                            <label key={brand.id} className="flex items-center gap-2 cursor-pointer group">
                              <input type="radio" name="brand" value={brand.id} checked={localFilters.brand == brand.id} onChange={(e) => handleFilterChange('brand', e.target.value)} className="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500" />
                              <span className="text-sm text-gray-600 group-hover:text-teal-600 flex-1">{brand.name}</span>
                              <span className="text-xs text-gray-400">({brand.products_count})</span>
                            </label>
                          ))}
                        </div>
                      )}
                    </div>
                  )}

             
                  {availableTypes && Object.keys(availableTypes).length > 0 && (
                    <div className="mb-6 border-b border-gray-100 pb-4">
                      <button onClick={() => toggleSection('type')} className="flex items-center justify-between w-full font-semibold text-gray-800 mb-3 hover:text-teal-600 transition-colors">
                        Type {openSections.type ? <FiChevronUp /> : <FiChevronDown />}
                      </button>
                      {openSections.type && (
                        <div className="space-y-2">
                          {Object.entries(availableTypes).map(([type, count]) => (
                            <label key={type} className="flex items-center gap-2 cursor-pointer group">
                              <input type="radio" name="type" value={type} checked={localFilters.type === type} onChange={(e) => handleFilterChange('type', e.target.value)} className="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500" />
                              <span className="text-sm text-gray-600 group-hover:text-teal-600 flex-1 capitalize">{type}</span>
                              <span className="text-xs text-gray-400">({count})</span>
                            </label>
                          ))}
                        </div>
                      )}
                    </div>
                  )}

              
                  {priceStats && priceStats.min_price !== null && (
                    <div className="mb-2">
                      <button onClick={() => toggleSection('price')} className="flex items-center justify-between w-full font-semibold text-gray-800 mb-3 hover:text-teal-600 transition-colors">
                        Price Range {openSections.price ? <FiChevronUp /> : <FiChevronDown />}
                      </button>
                      {openSections.price && (
                        <div className="space-y-2">
                          {[{ value: '0-10', label: 'Under $10' }, { value: '10-25', label: '$10 - $25' }, { value: '25-50', label: '$25 - $50' }, { value: '50+', label: '$50+' }].map(range => (
                            <label key={range.value} className="flex items-center gap-2 cursor-pointer group">
                              <input type="radio" name="price" value={range.value} checked={localFilters.price === range.value} onChange={(e) => handleFilterChange('price', e.target.value)} className="w-4 h-4 text-teal-600 border-gray-300 focus:ring-teal-500" />
                              <span className="text-sm text-gray-600 group-hover:text-teal-600">{range.label}</span>
                            </label>
                          ))}
                        </div>
                      )}
                    </div>
                  )}
                </div>
              </aside>

   
              <div className="flex-1">
  
                <div className="bg-white rounded-xl border border-gray-200  p-3 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                  <h1 className="text-xl font-bold text-gray-900">
                    {pageTitle} 
                    <span className="text-sm font-normal text-gray-500 ml-2">({products.total} results)</span>
                  </h1>
                  
                  <div className="flex items-center gap-3 w-full sm:w-auto">
      
   
                    <select 
                      value={localFilters.sort || '0'}
                      onChange={(e) => handleFilterChange('sort', e.target.value)}
                      className="w-full sm:w-auto px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none bg-white cursor-pointer transition-all"
                    >
                      <option value="0">Most Popular</option>
                      <option value="1">Newest First</option>
                      <option value="2">A - Z</option>
                      <option value="4">Review Rating</option>
                      <option value="5">Price: Low to High</option>
                      <option value="6">Price: High to Low</option>
                    </select>
                  </div>
                </div>

       
                {products.data.length > 0 ? (
                  <>
                    <div className="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-3 gap-4 md:gap-6">
                      {products.data.map(product => (
                        <ProductCard key={product.id} product={product} />
                      ))}
                    </div>

         
                    <div className="mt-10 flex justify-center">
                      <Pagination links={products.links} />
                    </div>
                  </>
                ) : (
                  <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
                    <div className="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                      <FiSearch className="w-8 h-8 text-gray-400" />
                    </div>
                    <h3 className="text-lg font-bold text-gray-900 mb-2">No products found</h3>
                    <p className="text-gray-500 mb-6">Try adjusting your filters or search terms.</p>
                    <button onClick={clearFilters} className="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-6 py-2.5 rounded-lg font-medium transition-all shadow-md hover:shadow-lg">
                      Clear All Filters
                    </button>
                  </div>
                )}
              </div>

            </div>
          </div>
        </section>
      </FrontLayout>
    </>
  );
}

// Reusable Pagination Component for Inertia
function Pagination({ links }) {
  if (!links || links.length <= 3) return null; // Only 1 page

  return (
    <div className="flex items-center gap-1 flex-wrap justify-center">
      {links.map((link, key) => {
        if (link.label.includes('Previous')) {
          return (
            <Link key={key} href={link.url || '#'} className={`px-4 py-2 rounded-lg border text-sm font-medium transition-colors ${link.url ? 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50' : 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed'}`} preserveScroll>
              ← Prev
            </Link>
          );
        }
        if (link.label.includes('Next')) {
          return (
            <Link key={key} href={link.url || '#'} className={`px-4 py-2 rounded-lg border text-sm font-medium transition-colors ${link.url ? 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50' : 'bg-gray-100 border-gray-200 text-gray-400 cursor-not-allowed'}`} preserveScroll>
              Next →
            </Link>
          );
        }
        return (
          <Link key={key} href={link.url || '#'} className={`px-4 py-2 rounded-lg border text-sm font-medium transition-colors ${link.active ? 'bg-teal-600 border-teal-600 text-white' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'}`} preserveScroll>
            {link.label}
          </Link>
        );
      })}
    </div>
  );
}