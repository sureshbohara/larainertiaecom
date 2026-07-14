import React from 'react';
import { Link } from '@inertiajs/react';

export default function Breadcrumb({ items }) {
  return (
    <section className="bg-gray-50 py-4">
      <div className="max-w-7xl mx-auto px-4">
        <nav aria-label="breadcrumb">
          <ol className="flex flex-wrap gap-2 text-sm list-none p-0 m-0">
            {items.map((item, index) => {
              const isLast = index === items.length - 1;
              return (
                <li key={index} className={`flex items-center ${isLast ? 'text-gray-600 font-medium' : 'text-gray-700'}`}>
                  {!isLast && item.url ? (
                    <>
                      <Link href={item.url} className="hover:text-blue-600 hover:underline transition-colors">
                        {item.title}
                      </Link>
                      <span className="mx-2 text-gray-400">&gt;</span>
                    </>
                  ) : (
                    <span aria-current="page">{item.title}</span>
                  )}
                </li>
              );
            })}
          </ol>
        </nav>
      </div>
    </section>
  );
}