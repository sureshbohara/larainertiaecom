<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Review;
use App\Models\ProductReview;
use App\Models\Faqs;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ContactMessage;
use App\Models\Subscriber;
class HomeController extends Controller
{

    public function homePage(){
        $banners = Banner::select('id', 'image', 'banner_title', 'order_level')->active()->ordered()->get();

        $brands = Brand::select('id', 'image', 'name', 'slug')->where('display_on', 'home')->active()->ordered()->get();

        $popularProducts = Product::select('id', 'image', 'name', 'slug', 'previous_price', 'sales_price', 'stock','sku')->active()->where('is_section', 'Best Selling')->orderBy('view_count', 'desc')->limit(10)->get();

        $latestProducts = Product::select('id', 'image', 'name', 'slug', 'previous_price', 'sales_price', 'stock','sku')->active()->where('is_section', 'New Arrivals')->orderBy('created_at', 'desc')->limit(10)->get();
        
        $forMenCategory = Category::where('id', 7)->with(['children' => fn($q) => $q->active()->ordered()])->active()->first();

        $forWomenCategory = Category::where('id', 12)->with(['children' => fn($q) => $q->active()->ordered()])->active()->first();

        $reviews = Review::select('id', 'name', 'address', 'rating', 'review', 'content', 'display_on', 'status')->where('display_on', 'Home')->active()->ordered()->get();

        return Inertia::render('Home', [
            'banners' => $banners,
            'brands' => $brands,
            'popularProducts' => $popularProducts,
            'latestProducts' => $latestProducts,
            'forMenCategory' => $forMenCategory,
            'forWomenCategory' => $forWomenCategory,
            'reviews' => $reviews,
        ]);
    }

    public function productDetailsPage($slug){
        $product = Product::with([
            'category.parent', 'brand', 'variants',
            'reviews' => fn($query) => $query->where('status', '1')->orderBy('created_at', 'desc')
        ])->active()->where('slug', $slug)->firstOrFail();
        $product->increment('view_count');
        $relatedProducts = Product::active()
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->orderBy('created_at', 'desc') 
        ->limit(5)
        ->get(['id', 'image', 'name', 'slug', 'previous_price', 'sales_price', 'stock']);
        return Inertia::render('ProductDetails', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }


    public function storeReview(Request $request, $productId){
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|max:2000',
            'reviewer_name' => 'nullable|string|max:255',
        ]);
        ProductReview::create([
            'product_id' => $productId,
            'user_id' => auth()->id(),
            'reviewer_name' => auth()->check() ? auth()->user()->name : $request->reviewer_name,
            'rating' => $request->rating,
            'review_text' => $request->review_text,
            'status' => 0, 
        ]);
        return response()->json([
            'success' => 'Review submitted successfully! It will appear after admin approval.'
        ]);
    }


    public function faqsPage(){
        $faqs = Faqs::active()->ordered()->get();
        return Inertia::render('FAQs', ['faqs' => $faqs]);
    }
    

    public function aboutPage(){
        return Inertia::render('About');
    }
    

    public function contactPage(){
        return Inertia::render('Contact', [
            'setting' => \App\Models\Setting::first() 
        ]);
    }

    public function contactSubmit(ContactFormRequest $request){
        try {
            Mail::to('boharas371@gmail.com')->send(new ContactMessage($request->validated()));
            return back()->with('success', 'Your message has been received. We will contact you soon!');
        } catch (\Exception $e) {
            Log::error('Contact Mail Error: ' . $e->getMessage());
            return back()->with('error', 'Mail sending failed. Please try again later.');
        }
    }



    public function subscribeNewsletter(Request $request){
        $request->validate([
            'email' => 'required|email|max:255',
        ]);
        $email = $request->input('email');
        $subscriber = Subscriber::where('email', $email)->first();
        if ($subscriber) {
            if (!$subscriber->is_subscribed) {
                $subscriber->update([
                    'is_subscribed' => true,
                    'subscribed_at' => now(),
                ]);
                return back()->with('success', 'Welcome back! You have been re-subscribed to our newsletter.');
            }
            return back()->with('info', 'You are already subscribed to our newsletter!');
        }
        Subscriber::create([
            'email' => $email,
            'is_subscribed' => true,
            'subscribed_at' => now(),
        ]);
        return back()->with('success', 'Thank you for subscribing! You will receive our exclusive offers soon.');
    }

    


    
}