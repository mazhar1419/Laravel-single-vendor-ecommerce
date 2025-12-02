<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
public function index(Request $request)
{
    $query = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->select(
            'products.id', 
            'products.sku', 
            'products.product_name', 
            'products.price', 
            'products.img_url',
            'categories.category_name',
            'brands.brand_name'
        );

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('products.id', $search)
              ->orWhere('products.product_name', 'like', "%$search%")
              ->orWhere('categories.category_name', 'like', "%$search%")
              ->orWhere('brands.brand_name', 'like', "%$search%");
        });
    }

    // Use simplePaginate for joined queries
    $products = $query->simplePaginate(10)->withQueryString();

    return view('products.index', compact('products'));
}


   public function create()
{
    $categories = DB::table('categories')->get();
    $brands = DB::table('brands')->get();
    $attributes = DB::table('attributes')->get();

    return view('products.create', compact('categories', 'brands', 'attributes'));
}

public function store(Request $request)
{
    // Merge checkboxes defaults
    $request->merge([
        'has_attribute' => $request->boolean('has_attribute') ? 1 : 0
    ]);

    // Prepare product data
    $data = $request->only([
        'product_name', 'category_id', 'brand_id', 'short_description','long_description','keywords',
        'qty', 'has_attribute', 'price', 'discount_price', 'sku','sub_category_id'
    ]);

    $uploadPath = '/home/user_name/public_html/uploads/products/';
    $safeName = preg_replace('/[^a-zA-Z0-9-_]/', '_', strtolower($data['product_name']));

    // Handle images (resize + save as webp)
    for ($i = 1; $i <= 4; $i++) {
        $inputName = ($i == 1) ? "img_url" : "img_url_$i";

        if ($request->hasFile($inputName)) {
            $file = $request->file($inputName);
            $imageResource = imagecreatefromstring(file_get_contents($file->getRealPath()));

            if ($imageResource !== false) {
                $width = imagesx($imageResource);
                $height = imagesy($imageResource);
                $newWidth = 800;
                $newHeight = intval(($height / $width) * $newWidth);
                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($resizedImage, $imageResource, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                $fileName = $safeName . "_{$i}_" . time() . ".webp";
                imagewebp($resizedImage, $uploadPath . $fileName, 80);

                imagedestroy($imageResource);
                imagedestroy($resizedImage);

                $data[$inputName] = 'uploads/products/' . $fileName;
            }
        }
    }

    // Insert product
    $productId = DB::table('products')->insertGetId($data);

    // Handle product attributes
    if ($request->has_attribute && $request->filled('p_attributes')) {
        $attributes = $request->input('p_attributes'); // <-- use input()
        foreach ($attributes as $attr) {
            $optionId = $attr['option_id'] ?? null;
            $optionName = $attr['option_name'] ?? null;
            $price = $attr['price'] ?? 0;
            $discountPrice = $attr['discount_price'] ?? null;

            if ($optionId && $optionName) {
                DB::table('product_attributes')->insert([
                    'product_id'     => $productId,
                    'attribute_id'   => $optionId,
                    'option_name'    => $optionName,
                    'price'          => $price,
                    'discount_price' => $discountPrice
                ]);
            }
        }
    }

    return redirect()->route('products.index')->with('success', 'Product added successfully.');
}


   public function edit($id)
{
    $product = DB::table('products')->where('id', $id)->first();
    $categories = DB::table('categories')->get();
    $brands = DB::table('brands')->get();
    $attributes = DB::table('attributes')->get();
    $productAttributes = DB::table('product_attributes')
        ->where('product_id', $id)
        ->get();

    // Only subcategories for selected category
    $subCategories = DB::table('sub_categories')
        ->where('category_id', $product->category_id)
        ->get();
        

    return view('products.edit', compact('product', 'categories', 'brands', 'attributes', 'productAttributes', 'subCategories'));
}


public function update(Request $request, $id)
{
    // Ensure checkboxes default to 0 if not sent
    $request->merge([
        'out_qty' => $request->boolean('out_qty') ? 1 : 0,
        'has_attribute' => $request->boolean('has_attribute') ? 1 : 0
    ]);

    // Prepare base product data
    $data = $request->only([
        'product_name', 'category_id', 'brand_id', 'short_description', 'out_qty','keywords',
        'qty', 'has_attribute', 'price', 'discount_price', 'sku', 'long_description','sub_category_id'
    ]);

    $uploadPath = '/home/user_name/public_html/uploads/products/';
    $safeName = preg_replace('/[^a-zA-Z0-9-_]/', '_', strtolower($data['product_name']));

    // Handle images (resize + webp)
    for ($i = 1; $i <= 4; $i++) {
        $inputName = ($i == 1) ? "img_url" : "img_url_$i";

        if ($request->hasFile($inputName)) {
            $file = $request->file($inputName);
            $imageResource = imagecreatefromstring(file_get_contents($file->getRealPath()));

            if ($imageResource !== false) {
                // Resize
                $width = imagesx($imageResource);
                $height = imagesy($imageResource);
                $newWidth = 800;
                $newHeight = intval(($height / $width) * $newWidth);
                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($resizedImage, $imageResource, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                // Save as webp
                $fileName = $safeName . "_{$i}_" . time() . ".webp";
                imagewebp($resizedImage, $uploadPath . $fileName, 80);

                imagedestroy($imageResource);
                imagedestroy($resizedImage);

                $data[$inputName] = 'uploads/products/' . $fileName;
            }
        }
    }

    // Update the product record
    DB::table('products')->where('id', $id)->update($data);

// Step 1: Get current has_stock values (indexed by attribute_id + option_name)
$existingStock = DB::table('product_attributes')
    ->where('product_id', $id)
    ->get()
    ->keyBy(function ($item) {
        return $item->attribute_id . '::' . $item->option_name;
    });

// Step 2: Delete existing rows (except for has_stock we'll preserve)
DB::table('product_attributes')->where('product_id', $id)->delete();

// Step 3: Insert new attributes, keeping previous has_stock if available
if ($request->has_attribute && $request->filled('p_attributes')) {
    $attributes = $request->input('p_attributes');

    foreach ($attributes as $attr) {
        $optionId = $attr['option_id'] ?? null;
        $optionName = $attr['option_name'] ?? null;
        $price = $attr['price'] ?? 0;
        $discountPrice = $attr['discount_price'] ?? null;

        if ($optionId && $optionName) {
            // Try to get old stock value
            $stockKey = $optionId . '::' . $optionName;
            $hasStock = isset($existingStock[$stockKey]) ? $existingStock[$stockKey]->has_stock : 1; // default to 1

            DB::table('product_attributes')->insert([
                'product_id'     => $id,
                'attribute_id'   => $optionId,
                'option_name'    => $optionName,
                'price'          => $price ?? null,
                'discount_price' => $discountPrice,
                'has_stock'      => $hasStock,
            ]);
        }
    }
}


    return redirect()->route('products.index')->with('success', 'Product updated successfully.');
}


    public function details($id)
    {
        $product = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('sub_categories', 'products.sub_category_id', '=', 'sub_categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select('products.*', 'categories.category_name', 'brands.brand_name','sub_categories.sub_category_name')
            ->where('products.id', $id)
            ->first();

        $attributes = DB::table('product_attributes')
            ->join('attributes', 'product_attributes.attribute_id', '=', 'attributes.id')
            ->select('attributes.attribute_name', 'product_attributes.option_name', 'product_attributes.price', 'product_attributes.discount_price','product_attributes.has_stock')
            ->where('product_attributes.product_id', $id)
            ->get();
            

        return view('products.details', compact('product', 'attributes'));
    }

 public function destroy($id)
{
    try {
        DB::table('products')->where('id', $id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete product.'
        ], 500);
    }
}

public function search(Request $request)
{
    $query = $request->query('query');
    if (!$query) return response()->json([]);

    $products = DB::table('products')
        ->select('id', 'product_name as name', 'price', 'img_url as img')
        ->where('product_name', 'like', "%{$query}%")
        ->limit(10)
        ->get();

    return response()->json($products);
}
public function searchProduct(Request $request)
{
    $query = $request->input('product_name');
    $category = $request->input('category');
    $subCategory = $request->input('sub_category');
    $brand = $request->input('brand');
    $priceRange = $request->input('price_range'); // format: min-max
    $time = $request->input('time'); // "old", "new", "high"

    // Products Query
    $productsQuery = DB::table('products')
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->leftJoin('sub_categories', 'sub_categories.id', '=', 'products.sub_category_id')
        ->select(
            'products.*',
            'categories.category_name as category_name',
            'brands.brand_name as brand_name',
            'sub_categories.sub_category_name as sub_category_name'
        );

    if ($query) {
        $productsQuery->where('products.product_name', 'like', "%$query%");
    }
    if ($category) {
        $productsQuery->where('products.category_id', $category);
    }
    if ($subCategory) {
        $productsQuery->where('products.sub_category_id', $subCategory);
    }
    if ($brand) {
        $productsQuery->where('products.brand_id', $brand);
    }
    if ($priceRange) {
        $parts = explode('-', $priceRange);
        if(count($parts) === 2){
            $min = floatval($parts[0]);
            $max = floatval($parts[1]);
            $productsQuery->whereBetween('products.price', [$min, $max]);
        }
    }

    // Sorting
    if ($time == 'old') {
        $productsQuery->orderBy('products.created_at', 'asc');
    } elseif ($time == 'high') {
        $productsQuery->orderBy('products.price', 'desc');
    } else {
        $productsQuery->orderBy('products.created_at', 'desc');
    }

    $products = $productsQuery->simplePaginate(12);

    // Save query if no products found
    if ($products->isEmpty() && $query) {
        DB::table('search_queries')->insert([
            'query' => $query,
            'is_read' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Fetch categories, brands, subcategories
    $categoriesList = DB::table('categories')->get();
    $brandsList = DB::table('brands')->get();
    $subcategoriesList = collect();
    if ($category) {
        $subcategoriesList = DB::table('sub_categories')
            ->where('category_id', $category)
            ->get();
    }
    
$products = $productsQuery->simplePaginate(12)
    ->appends([
        'product_name' => $query,
        'category' => $category,
        'sub_category' => $subCategory,
        'brand' => $brand,
        'price_range' => $priceRange,
        'time' => $time,
    ]);


    return view('pages.search', [
        'products' => $products,
        'categories' => $categoriesList,
        'brands' => $brandsList,
        'subcategories' => $subcategoriesList,
        'query' => $query,
        'selectedCategory' => $category,
        'selectedSubCategory' => $subCategory,
        'selectedBrand' => $brand,
        'priceRange' => $priceRange,
        'time' => $time,
    ]);
}

public function requestStock(Request $request)
{
    
    $request->validate([
        'product_id' => 'required|integer',
        'product_name' => 'required|string|max:255',
        'phone' => 'required|string|max:50',
        'name' => 'required|string|max:50',
        'attributes' => 'required|array',
    ]);
  
  $attributes = $request->input('attributes');

if (is_string($attributes)) {
    $attributes = json_decode($attributes, true);
}

$attributesJson = json_encode($attributes);

    // Insert into table
    $id = DB::table('stock_requests')->insertGetId([
        'product_id' => $request->product_id,
        'product_name' => $request->product_name,
        'phone' => $request->phone,
        'name' => $request->name,
         'attributes' => $attributesJson,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Stock request submitted successfully!',
        'request_id' => $id
    ]);
}

public function stockRequestGet(Request $request)
{
    $query = DB::table('stock_requests')->orderBy('created_at', 'desc');

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('product_name', 'like', "%{$search}%");
        });
    }

    $stockRequests = $query->paginate(10)->withQueryString();

    return view('stock_requests.index', compact('stockRequests'));
}

// Delete stock request
public function stockRequestDestroy($id)
{
    $deleted = DB::table('stock_requests')->where('id', $id)->delete();

    if ($deleted) {
        return response()->json(['success' => true, 'message' => 'Stock request deleted successfully']);
    }

    return response()->json(['success' => false, 'message' => 'Failed to delete stock request']);
}

public function updateStock(Request $request)
{
    $request->validate([
        'attribute_id' => 'required|exists:product_attributes,id',
        'has_stock' => 'required|boolean',
    ]);

    // Try to update the attribute row directly using query builder
    $updated = DB::table('product_attributes')
        ->where('id', $request->attribute_id)
        ->update(['has_stock' => $request->has_stock]);

    if ($updated) {
        return response()->json(['success' => true, 'message' => 'Stock status updated successfully.']);
    }

    return response()->json(['success' => false, 'message' => 'Attribute not found or not updated.']);
}

 public function storeRequest(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'phone' => 'required|string|max:50',
            'product_name' => 'required|string|max:255',
            'attributes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Insert using Query Builder
        $inserted = DB::table('stock_requests')->insert([
            'product_id' => $request->product_id ?? null,
            'product_name' => $request->product_name,
            'name' => $request->name,
            'phone' => $request->phone,
            'attributes' => $request->description ?? $request->attributes ?? null,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted) {
            return response()->json(['success' => 'Product request submitted successfully.']);
        }

        return response()->json(['error' => 'Failed to submit product request.'], 500);
    }

}
