<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
{
    View::composer('*', function ($view) {
        // Categories for all views
        $categories = DB::table('categories')
            ->select('id', 'category_name')
            ->orderBy('category_name')
            ->get();

        // Fetch subcategories for these categories
        $categoryIds = $categories->pluck('id')->toArray();

        $subcategories = DB::table('sub_categories')
            ->whereIn('category_id', $categoryIds)
            ->get();

        // Map subcategories to categories
        foreach ($categories as $cat) {
            $cat->subcategories = $subcategories->where('category_id', $cat->id)->values();
        }

        // Random products for search
        $randomProductsSearch = DB::table('products')
            ->select('id', 'product_name')
            ->inRandomOrder()
            ->limit(8)
            ->get();

        // Shops / businesses
        $businesses = DB::table('shops')
            ->select('Name', 'URL')
            ->get();

        // Website and about
        $website = DB::table('website')->first();
        $about = DB::table('about')->select('short_about')->first();
        
        $footerBanner = DB::table('banners')
    ->select('ad_banner3', 'ad3_url')
    ->first();


        $view->with([
            'categories' => $categories,
            'randomProductsSearch' => $randomProductsSearch,
            'website' => $website,
            'shops' => $businesses,
            'aboutShort' => $about ? $about->short_about : '',
            'footerAds'=>$footerBanner
        ]);
    });
}

}
