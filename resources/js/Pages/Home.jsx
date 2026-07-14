import React from 'react';
import { Head } from '@inertiajs/react';
import FrontLayout from '../Layouts/FrontLayout';
import BannerSection from '../Components/HomeSections/BannerSection';
import BrandSection from '../Components/HomeSections/BrandSection';
import PopularProductSection from '../Components/HomeSections/PopularProductSection';
import LatestProductSection from '../Components/HomeSections/LatestProductSection';
import TrustBannerAndGenderSection from '../Components/HomeSections/TrustBannerAndGenderSection';
import TestimonialSection from '../Components/HomeSections/TestimonialSection';
import InfoSection from '../Components/HomeSections/InfoSection';
import AdSection from '../Components/HomeSections/AdSection';

export default function Home({ banners, brands, popularProducts, latestProducts, forMenCategory, forWomenCategory, reviews }) {
   return (
      <>
         <Head title="Home" />
         <FrontLayout>
            <BannerSection banners={banners} />
            <InfoSection />
            <AdSection />
            <PopularProductSection products={popularProducts} />
            <BrandSection brands={brands} />
            <TrustBannerAndGenderSection 
               forMenCategory={forMenCategory} 
               forWomenCategory={forWomenCategory} 
            />
            <LatestProductSection products={latestProducts} />
            <TestimonialSection reviews={reviews} />
         </FrontLayout>
      </>
   );
}