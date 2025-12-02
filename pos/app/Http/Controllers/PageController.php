<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReplyMessageMail;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
public function home()
{
    $today = Carbon::today()->toDateString();

    // Vouchers
    $vouchers = DB::table('vouchers')
        ->where('is_active', 1)
        ->where('for_all', 1)
        ->whereDate('start_date', '<=', $today)
        ->whereDate('expire_date', '>=', $today)
        ->get();
        
    // Banners
    $banners = DB::table('banners')->first();
    
    
    // Brands
    $brands = DB::table('brands')->get();
    
    // Categories + Subcategories
    $categories = DB::table('categories')->limit(6)->get();
    $categoryIds = $categories->pluck('id')->toArray();
    $subcategories = DB::table('sub_categories')->whereIn('category_id', $categoryIds)->get();
    foreach ($categories as $cat) {
        $cat->subcategories = $subcategories->where('category_id', $cat->id)->values();
    }
    
    $categoriesAll = DB::table('categories')->get();
    

    // Random Products
    $randomProducts = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->select(
            'products.*',
            'categories.discount as category_discount',
            'sub_categories.discount as sub_category_discount',
            'brands.brand_name'
        )
        ->inRandomOrder()
        ->limit(12)
        ->get();

    // Latest Products
    $latestProducts = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->select(
            'products.*',
            'categories.discount as category_discount',
            'sub_categories.discount as sub_category_discount',
            'brands.brand_name'
        )
        ->orderByDesc('products.id')
        ->limit(12)
        ->get();

    // Apply discount logic
    $applyDiscount = function($product) {
        $basePrice = floatval($product->price);
        $categoryDiscount = floatval($product->category_discount);
        $subCategoryDiscount = floatval($product->sub_category_discount);
        $productDiscount = floatval($product->discount_price);

        if ($categoryDiscount > 0) {
            $product->discount_price = intval($basePrice - ($basePrice * $categoryDiscount / 100));
        } elseif ($subCategoryDiscount > 0) {
            $product->discount_price = intval($basePrice - ($basePrice * $subCategoryDiscount / 100));
        } else {
            $product->discount_price = intval($product->discount_price);
        } 

        // Avg rating & review count
        $avgRating = DB::table('product_reviews')->where('product_id', $product->id)->avg('rating');
        $product->avg_rating = $avgRating !== null ? round((float)$avgRating, 1) : null;
        $product->review_count = DB::table('product_reviews')->where('product_id', $product->id)->count();

        return $product;
    };

    $randomProducts = $randomProducts->map($applyDiscount);
    $latestProducts = $latestProducts->map($applyDiscount);

     $heading = DB::table('about')->value('headline');
     

    return view('pages.home', [
        'vouchers' => $vouchers,
        'banners' => $banners,
        'brands' => $brands,
        'categoriesAll' => $categories,
        'categoryHead'=>$categoriesAll,
        'randomProducts' => $randomProducts,
        'latestProducts' => $latestProducts,
        'discountHeading' => $heading, 
    ]);
}


public function cart() {
    // Fetch 12 random products with category, subcategory, and brand info
    $randomProducts = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->select(
            'products.*',
            'categories.discount as category_discount',
            'sub_categories.discount as sub_category_discount',
            'brands.brand_name'
        )
        ->inRandomOrder()
        ->limit(4)
        ->get();

    return view('pages.cart', compact('randomProducts'));
}

public function checkout()
{
    $user = auth()->user();
     $today = Carbon::today()->toDateString();
    
    $addresses = DB::table('user_addresses')
        ->where('user_id', $user->id)
        ->get();
        
      // Vouchers
    $vouchers = DB::table('vouchers')
        ->where('is_active', 1)
        ->where('for_all', 1)
        ->whereDate('start_date', '<=', $today)
        ->whereDate('expire_date', '>=', $today)
        ->get();

    $shippingOptions = DB::table('shipping_options')->get();
    
     $randomProducts = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->select(
            'products.*',
            'categories.discount as category_discount',
            'sub_categories.discount as sub_category_discount',
            'brands.brand_name'
        )
        ->inRandomOrder()
        ->limit(4)
        ->get();

    return view('pages.checkout', compact('user', 'addresses', 'shippingOptions', 'randomProducts','vouchers'));
}

public function checkoutBuyNow()
{

    $shippingOptions = DB::table('shipping_options')->get();

    return view('pages.buyNow', compact('shippingOptions'));
}

public function applyVoucher(Request $request)
{
    $userId = auth()->id(); // current logged in user
    $voucher = DB::table('vouchers')
        ->where('voucher_name', $request->voucher)
        ->where('is_active', 1)
        ->whereDate('start_date', '<=', now())
        ->whereDate('expire_date', '>=', now())
        ->first();

    if (!$voucher) {
        return response()->json(['success' => false, 'message' => 'Invalid or expired voucher']);
    }

    // Ã¢Å“â€¦ If voucher not for all, check if assigned to current user
    if (!$voucher->for_all && $voucher->user_id != $userId) {
        return response()->json(['success' => false, 'message' => 'This voucher is not assigned to you']);
    }

    // Ã¢Å“â€¦ Check shopping limit
    if ($voucher->shopping_limit && $request->subtotal < $voucher->shopping_limit) {
        return response()->json(['success' => false, 'message' => 'Order does not meet minimum shopping limit of Tk ' . $voucher->shopping_limit]);
    }

    // Ã¢Å“â€¦ Check usage limit
    $usedCount = DB::table('voucher_uses')
        ->where('voucher_id', $voucher->id)
        ->where('user_id', $userId)
        ->count();

    if ($usedCount >= $voucher->usage_limit) {
        return response()->json(['success' => false, 'message' => 'You have already used this voucher the maximum allowed times']);
    }

    // Ã¢Å“â€¦ All checks passed, return voucher amount
    return response()->json([
        'success' => true,
        'voucher_id' => $voucher->id,
        'amount' => $voucher->amount,
        'shopping_limit' => $voucher->shopping_limit,
        'message' => 'Voucher applied successfully! Tk ' . $voucher->amount . ' discount available'
    ]);
}


public function greet() {
    return view('pages.greet');
}
 // Show Contact Page
    public function contact()
    {
        $website = DB::table('website')->first();
        return view('pages.contact', ['website' => $website]);
    }

    // Handle Contact Form Submission
public function storeMessage(Request $request)
{
    // Allowed domains
    $allowedDomains = [
        'gmail.com',
        'yahoo.com',
        'outlook.com',
        'hotmail.com',
        'icloud.com',
        'live.com',
        'aol.com',
    ];

    // Validate
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => ['required', 'email', function($attribute, $value, $fail) use ($allowedDomains) {
            $domain = substr(strrchr($value, "@"), 1); // get domain
            if (!in_array(strtolower($domain), $allowedDomains)) {
                $fail('Email domain is not allowed. Use a trusted email like Gmail or Yahoo.');
            }
        }],
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    // Save the message
    DB::table('contact_messages')->insert([
        'name' => $request->name,
        'email' => $request->email,
        'subject' => $request->subject,
        'message' => $request->message,
        'is_read' => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Send feedback email to sender
    Mail::raw("Dear {$request->name},\n\nThank you for contacting us. We have received your message regarding '{$request->subject}'. Our team will get back to you shortly.\n\nBest regards,\nBazaar Team", function ($message) use ($request) {
        $message->to($request->email)
                ->subject('Bazaar: Message Received');
    });

    return back()->with('success', 'Message sent successfully! A confirmation email has been sent to your inbox.');
}

public function about() {
    // Get about content (assuming only one row)
    $about = DB::table('about')->first();

    // Get website info (for logo)
    $website = DB::table('website')->first();

    return view('pages.about', [
        'about' => $about,
        'website' => $website,
    ]);
}

// Terms Page
    public function terms()
    {
        $page = DB::table('pages')->where('slug', 'terms')->first();
        $website = DB::table('website')->first();

        if (!$page) {
            abort(404, 'Terms page not found');
        }

        return view('pages.terms', [
            'page' => $page,
            'website' => $website,
        ]);
    }

    // Privacy Page
    public function privacy()
    {
        $page = DB::table('pages')->where('slug', 'privacy')->first();
        $website = DB::table('website')->first();

        if (!$page) {
            abort(404, 'Privacy page not found');
        }

        return view('pages.privacy', [
            'page' => $page,
            'website' => $website,
        ]);
    }


// List all messages
public function messages(Request $request)
    {
        $query = DB::table('contact_messages')->orderBy('created_at', 'desc');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search){
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('subject', 'like', "%$search%");
            });
        }

        $messages = $query->simplePaginate(10)->withQueryString();
        
        return view('messages.index', compact('messages'));
    }

// Read a message and mark as read
public function readMessage($id)
    {
        $message = DB::table('contact_messages')->where('id', $id)->first();

        if ($message && !$message->is_read) {
            DB::table('contact_messages')->where('id', $id)->update(['is_read' => 1]);
        }

        return response()->json(['data' => $message]);
    }
    
public function sendEmail(Request $request)
{
    $request->validate([
        'to_email' => 'required|email',
        'subject' => 'required|string',
        'message' => 'required|string',
    ]);

    try {
        Mail::to($request->to_email)->send(new ReplyMessageMail($request->subject, $request->message));
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()]);
    }
}

public function showAttr($id)
{
    // Get product details for discount calculation
    $product = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->select(
            'products.id',
            'products.price',
            'products.discount_price',
            'categories.discount as category_discount',
            'sub_categories.discount as sub_category_discount'
        )
        ->where('products.id', $id)
        ->first();

    if (!$product) {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found.'
        ], 404);
    }
    
    $basePrice = floatval($product->price);
    $categoryDiscount = floatval($product->category_discount);
    $subCategoryDiscount = floatval($product->sub_category_discount);
    $productDiscount = floatval($product->discount_price);

    if ($categoryDiscount > 0) {
        $product->discount_price = intval($basePrice - ($basePrice * $categoryDiscount / 100));
    } elseif ($subCategoryDiscount > 0) {
        $product->discount_price = intval($basePrice - ($basePrice * $subCategoryDiscount / 100));
    } else {
        $product->discount_price = intval($productDiscount);
    } 

    // Product attributes
    $attributes = DB::table('product_attributes')
        ->leftJoin('attributes', 'attributes.id', '=', 'product_attributes.attribute_id')
        ->select(
            'product_attributes.*',
            'attributes.attribute_name as attribute_name',
            'attributes.img_url as attribute_img'
        )
        ->where('product_attributes.product_id', $id)
      ->where('product_attributes.has_stock', '<>', 0)
        ->get();

    if ($attributes->isEmpty()) {
        return response()->json([
            'status' => 'error',
            'message' => 'No attributes found for this product.'
        ], 404);
    }

    // Apply discount calculation
    $basePrice = floatval($product->price);
    $categoryDiscount = floatval($product->category_discount);
    $subCategoryDiscount = floatval($product->sub_category_discount);
    $productDiscount = floatval($product->discount_price);

    foreach ($attributes as $attr) {
        $attrPrice = floatval($attr->price);

        if ($categoryDiscount > 0) {
            $attr->discount_price = intval( $attrPrice - ($attrPrice * $categoryDiscount / 100));
        } elseif ($subCategoryDiscount > 0) {
            $attr->discount_price = intval( $attrPrice - ($attrPrice * $subCategoryDiscount / 100));
        } else {
            $attr->discount_price = intval( $attr->discount_price);
        }
    }

    // Group by attribute type
    $grouped = $attributes->groupBy('attribute_name')->map(function($group) {
        return [
            'name' => $group->first()->attribute_name,
            'options' => $group->map(function($item) {
                return [
                    'id' => $item->id,
                    'option_name' => $item->option_name,
                    'price' => $item->price,
                    'has_stock' => $item->has_stock,
                    'discount_price' => $item->discount_price ?? 0,
                    'img' => $item->attribute_img
                ];
            })->values()
        ];
    })->values();

    return response()->json([
        'status' => 'success',
        'product_id' => $id,
        'attributesGrouped' => $grouped
    ]);
}


    
    
public function details($id)
{
    $product = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->select(
            'products.*',
            'categories.category_name',
            'categories.discount as category_discount',
            'sub_categories.sub_category_name',
            'sub_categories.discount as sub_category_discount',
            'brands.brand_name'
        )
        ->where('products.id', $id)
        ->first();

    if (!$product) {
        abort(404, 'Product not found');
    }

    // Product attributes
    $attributes = DB::table('product_attributes')
        ->leftJoin('attributes', 'attributes.id', '=', 'product_attributes.attribute_id')
        ->select(
            'product_attributes.*',
            'attributes.attribute_name',
            'attributes.img_url as attribute_img'
        )
        ->where('product_attributes.product_id', $id)
        ->get();

    $basePrice = floatval($product->price);
    $categoryDiscount = floatval($product->category_discount);
    $subCategoryDiscount = floatval($product->sub_category_discount);
    $productDiscount = floatval($product->discount_price);

    if ($categoryDiscount > 0) {
        $product->discount_price = intval($basePrice - ($basePrice * $categoryDiscount / 100));
        foreach ($attributes as $attr) {
            $attrPrice = floatval($attr->price);
            $attr->discount_price = intval($attrPrice - ($attrPrice * $categoryDiscount / 100));
        }
    } elseif ($subCategoryDiscount > 0) {
        $product->discount_price = intval($basePrice - ($basePrice * $subCategoryDiscount / 100));
        foreach ($attributes as $attr) {
            $attrPrice =  floatval($attr->price);
            $attr->discount_price = intval($attrPrice - ($attrPrice * $subCategoryDiscount / 100));
        }
    } else {
        $product->discount_price = intval($productDiscount);
        foreach ($attributes as $attr) {
            if (floatval($attr->discount_price) > 0) {
                $attr->discount_price = intval($attr->discount_price);
            } 
        }
    } 

    // ✅ Recommended products (same category)
    $recommended = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->select(
            'products.*',
            'categories.discount as category_discount',
            'sub_categories.discount as sub_category_discount',
            'brands.brand_name'
        )
        ->where('products.category_id', $product->category_id)
        ->where('products.id', '!=', $id)
        ->inRandomOrder()
        ->limit(6)
        ->get();

    // ✅ Apply same discount calculation to recommended
    foreach ($recommended as $rec) {
        $recBasePrice = floatval($rec->price);
        $recCategoryDiscount = floatval($rec->category_discount);
        $recSubCategoryDiscount = floatval($rec->sub_category_discount);
        $recProductDiscount = floatval($rec->discount_price);

        if ($recCategoryDiscount > 0) {
            $rec->discount_price = intval($recBasePrice - ($recBasePrice * $recCategoryDiscount / 100));
        } elseif ($recSubCategoryDiscount > 0) {
            $rec->discount_price = intval($recBasePrice - ($recBasePrice * $recSubCategoryDiscount / 100));
        } elseif ($recProductDiscount > 0) {
            $rec->discount_price = intval($recProductDiscount);
        } else {
            $rec->discount_price = intval($recBasePrice);
        }
    }

    // Product reviews with users
    $reviews = DB::table('product_reviews')
        ->join('users', 'users.id', '=', 'product_reviews.user_id')
        ->where('product_reviews.product_id', $id)
        ->select('product_reviews.*', 'users.name as user_name')
        ->orderBy('product_reviews.created_at', 'desc')
        ->get();

    // Rating calculation
    $avg_rating = $reviews->avg('rating');
    $review_count = $reviews->count();

    return view('pages.details', compact(
        'product',
        'attributes',
        'recommended',
        'reviews',
        'avg_rating',
        'review_count'
    ));
}


public function submitReview(Request $request, $id)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|max:2000',
    ]);

    // Delete previous review if exists
    DB::table('product_reviews')
        ->where('product_id', $id)
        ->where('user_id', auth()->id())
        ->delete();

    // Insert new review
    DB::table('product_reviews')->insert([
        'product_id' => $id,
        'user_id' => auth()->id(),
        'rating' => $request->rating,
        'comment' => $request->comment,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Your review has been submitted.');
}


public function storeWish(Request $request)
{
    if (!Auth::check()) {
        // Return JSON for AJAX request instead of redirect
        return response()->json(['message' => 'Please login first','success'=>false]);
    }

    $userId = Auth::id();
    $productId = $request->input('product_id');

    $exists = DB::table('wishlists')
        ->where('user_id', $userId)
        ->where('product_id', $productId)
        ->exists();

    if ($exists) {
        return response()->json(['message' => 'Already in wishlist','success'=>true]);
    }

    DB::table('wishlists')->insert([
        'user_id' => $userId,
        'product_id' => $productId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json(['message' => 'Added to wishlist','success'=>true]);
}
public function wishList()
    {
        return view('pages.wishlist');
    }

}
