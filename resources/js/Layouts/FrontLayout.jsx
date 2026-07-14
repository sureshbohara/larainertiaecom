import React from 'react';
import Header from '../Components/Shared/Header';
import Footer from '../Components/Shared/Footer';
export default function FrontLayout({ children }) {
    return (
        <>
        <Header />
        <main className="min-h-screen bg-gray-50">
            {children}
        </main>
        <Footer />
        </>
        );
}