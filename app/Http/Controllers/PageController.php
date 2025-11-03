<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactMessage;
use App\Mail\ContactSubmitted;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::with('user')
            ->available()
            ->inRandomOrder()
            ->limit(8)
            ->get();
            
        $categories = ProductCategory::all();
        
        return view('pages.home', compact('featuredProducts', 'categories'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function products(Request $request)
    {
        $query = Product::with('user')->available();
        
        if ($request->has('category')) {
            $query->byCategory($request->category);
        }
        
        if ($request->has('search')) {
            $query->search($request->search);
        }
        
        $products = $query->latest()->paginate(12);
        $categories = ProductCategory::all();
        
        return view('pages.products', compact('products', 'categories'));
    }

    public function services()
    {
        return view('pages.services');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        // Try to send an email to the support address (fallback to configured mail.from)
        try {
            $support = config('mail.from.address', 'support@agrilink.com');
            Mail::to($support)->send(new ContactSubmitted($contact));
        } catch (\Exception $e) {
            // don't break the user flow if mail fails; log for debugging
            logger()->error('Contact form mail failed: ' . $e->getMessage());
        }

        return redirect()->route('contact')->with('status', 'Your message has been sent. We will get back to you shortly.');
    }

    public function marketplace(Request $request)
    {
        $query = Product::with('user')->available();

        if ($request->has('search')) {
            $query->search($request->search);
        }

        $products = $query->latest()->paginate(12);
        return view('marketplace.index', compact('products'));
    }
}