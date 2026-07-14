import React from 'react';
import { Head, usePage, useForm } from '@inertiajs/react';
import { toast } from 'react-hot-toast';
import FrontLayout from '../Layouts/FrontLayout';
import Breadcrumb from '../Components/Shared/Breadcrumb';

export default function Contact() {
  const { setting } = usePage().props; 
  const { data, setData, post, processing, errors, reset } = useForm({
    name: '',
    phone: '',
    email: '',
    message: ''
  });
  const handleSubmit = (e) => {
    e.preventDefault();
    post('/contact-submit', {
      preserveScroll: true,
      onSuccess: (page) => {
        reset();
        const successMessage = page.props.flash?.success || 'Your message has been received. We will contact you soon!';
        toast.success(successMessage);
      },
      onError: () => {
        toast.error('Failed to send message. Please try again later.');
      }
    });
  };

  const contactInfo = [
    {
      icon: (
        <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
          </svg>
          ),
      title: 'Phone Number',
      lines: [setting?.phone, setting?.extra_phone].filter(Boolean)
    },
    {
      icon: (
        <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          ),
      title: 'Email',
      lines: [setting?.email, setting?.extra_email].filter(Boolean)
    },
    {
      icon: (
        <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          ),
      title: 'Address',
      lines: [setting?.address].filter(Boolean)
    },
    {
      icon: (
        <svg className="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          ),
      title: 'Work Hours',
      lines: [setting?.opening_hr || 'Sun - Fri: 9:00 AM - 6:00 PM'].filter(Boolean)
    }
  ];

  return (
    <>
    <Head title="Contact Us" />
    <FrontLayout>
      <Breadcrumb items={[{ title: 'Home', url: '/' }, { title: 'Contact Us', url: '' }]} />

      <section className="py-12 bg-white">
        <div className="max-w-7xl mx-auto px-4">
          <div className="text-center mb-12 max-w-3xl mx-auto">
            <h1 className="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Contact Us</h1>
            <p className="text-lg text-gray-600 font-medium">
              Reach out with any questions or feedback. We'll respond promptly.
            </p>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div className="lg:col-span-5 space-y-6">
              {contactInfo.map((item, index) => (
                <div 
                  key={index} 
                  className="bg-white p-4 rounded-lg shadow-sm border-l-4 border-teal-500 hover:shadow-md hover:translate-x-1 transition-all duration-300"
                >
                  <div className="flex items-center gap-3 mb-2">
                    <div className="bg-teal-500 p-3 rounded-full shadow-sm flex items-center justify-center">
                      {item.icon}
                    </div>
                    <h6 className="font-bold text-gray-800 uppercase text-sm tracking-wide">
                      {item.title}
                    </h6>
                  </div>
                  <div className="space-y-1">
                    {item.lines.map((line, i) => (
                      <p key={i} className="text-gray-600 text-sm leading-relaxed">
                        {line}
                      </p>
                      ))}
                    {item.lines.length === 0 && (
                      <p className="text-gray-400 text-sm italic">Not available</p>
                      )}
                  </div>
                </div>
                ))}
            </div>

            <div className="lg:col-span-7">
              <div className="bg-white p-8 rounded-lg shadow-md border-t-4 border-teal-500">
                <div className="mb-8 border-b border-gray-100 pb-4">
                  <h3 className="text-2xl font-bold text-gray-800 mb-2">Get In Touch</h3>
                  <p className="text-gray-600">Fill out the form below and we will get back to you.</p>
                </div>

                <form onSubmit={handleSubmit} className="space-y-5">
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                      <input 
                        type="text" 
                        name="name"
                        value={data.name}
                        onChange={(e) => setData('name', e.target.value)}
                        className={`w-full px-4 py-3 border rounded-md outline-none transition focus:ring-2 focus:ring-teal-500 focus:border-transparent bg-gray-50 ${errors.name ? 'border-red-500' : 'border-gray-300'}`}
                        placeholder="John Doe"
                        required
                      />
                      {errors.name && <span className="text-red-500 text-xs mt-1 block">{errors.name}</span>}
                    </div>

                    <div>
                      <input 
                        type="tel" 
                        name="phone"
                        value={data.phone}
                        onChange={(e) => setData('phone', e.target.value)}
                        className={`w-full px-4 py-3 border rounded-md outline-none transition focus:ring-2 focus:ring-teal-500 focus:border-transparent bg-gray-50 ${errors.phone ? 'border-red-500' : 'border-gray-300'}`}
                        placeholder="(555) 000-0000"
                      />
                      {errors.phone && <span className="text-red-500 text-xs mt-1 block">{errors.phone}</span>}
                    </div>
                  </div>

                  <div>
                    <input 
                      type="email" 
                      name="email"
                      value={data.email}
                      onChange={(e) => setData('email', e.target.value)}
                      className={`w-full px-4 py-3 border rounded-md outline-none transition focus:ring-2 focus:ring-teal-500 focus:border-transparent bg-gray-50 ${errors.email ? 'border-red-500' : 'border-gray-300'}`}
                      placeholder="name@example.com"
                      required
                    />
                    {errors.email && <span className="text-red-500 text-xs mt-1 block">{errors.email}</span>}
                  </div>

                  <div>
                    <textarea 
                      name="message"
                      value={data.message}
                      onChange={(e) => setData('message', e.target.value)}
                      rows="5"
                      className={`w-full px-4 py-3 border rounded-md outline-none transition focus:ring-2 focus:ring-teal-500 focus:border-transparent bg-gray-50 resize-none ${errors.message ? 'border-red-500' : 'border-gray-300'}`}
                      placeholder="How can we help you?"
                      required
                    />
                    {errors.message && <span className="text-red-500 text-xs mt-1 block">{errors.message}</span>}
                  </div>

                  <button 
                    type="submit" 
                    disabled={processing}
                    className="w-full bg-teal-600 text-white font-bold py-4 px-6 rounded-md hover:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 uppercase tracking-wider shadow-sm hover:shadow-md"
                  >
                    {processing ? (
                      <span className="flex items-center justify-center gap-2">
                        <svg className="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                          <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                          <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Sending...
                      </span>
                      ) : 'SEND MESSAGE'}
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>
    </FrontLayout>
    </>
    );
}