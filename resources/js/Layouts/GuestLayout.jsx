   import React from 'react';
   export default function GuestLayout({ children }) {
    return (
       <div 
          className="min-h-screen w-full flex items-center justify-center bg-cover bg-center bg-no-repeat relative"
          style={{ backgroundImage: "url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRZAd1OeGrz-gHaFo6iu3bYDHRDHayPOv_jiEqFOcFkT4NsMGkOqP-bMT0&s=10')" }}
      >
        <div className="bg-white p-8 rounded-lg shadow-md w-full max-w-lg">
            {children}
        </div>
    </div>
    );
}
