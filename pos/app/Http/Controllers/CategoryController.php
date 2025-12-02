<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class CategoryController extends Controller
{
private function processAndSaveImage($image, $categoryName)
{
    $destinationPath = public_path('uploads/categories'); // Local folder
    $serverPath = '/home/user_name/public_html/uploads/categories'; // CPanel path

    // Ensure the directories exist
    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }
    if (!file_exists($serverPath)) {
        mkdir($serverPath, 0777, true);
    }

    // Always save as webp
    $extension = strtolower($image->getClientOriginalExtension());
    $imageName = preg_replace('/[^a-zA-Z0-9-_]/', '_', $categoryName) . '.webp'; // Clean filename

    // Get original image dimensions
    list($width, $height) = getimagesize($image->getPathname());

    // Target reduced size (e.g., max width 800px)
    $maxWidth = 800;
    $maxHeight = 800;

    // Maintain aspect ratio
    $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
    $newWidth = (int)($width * $ratio);
    $newHeight = (int)($height * $ratio);

    // Load the original image
    switch ($extension) {
        case 'jpeg':
        case 'jpg':
            $source = imagecreatefromjpeg($image->getPathname());
            break;
        case 'png':
            $source = imagecreatefrompng($image->getPathname());
            break;
        case 'gif':
            $source = imagecreatefromgif($image->getPathname());
            break;
        case 'webp':
            $source = imagecreatefromwebp($image->getPathname());
            break;
        default:
            return response()->json(['error' => 'Unsupported file type'], 400);
    }

    // Create new blank image with new size
    $destination = imagecreatetruecolor($newWidth, $newHeight);

    // Preserve transparency for PNG/GIF
    if ($extension === 'png' || $extension === 'gif') {
        imagealphablending($destination, false);
        imagesavealpha($destination, true);
        $transparent = imagecolorallocatealpha($destination, 0, 0, 0, 127);
        imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
    }

    // Resample the image
    imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Save as WebP (quality 80)
    imagewebp($destination, "$destinationPath/$imageName", 80);
    imagewebp($destination, "$serverPath/$imageName", 80);

    // Free memory
    imagedestroy($source);
    imagedestroy($destination);

    // Return relative path for DB
    return "/uploads/categories/$imageName";
}


    public function add(Request $request)
    {
        $data = $request->only(['category_name','discount']);
        $data['created_at'] = now();
        $data['updated_at'] = now();
        
          // Handle image upload
    if ($request->hasFile('category_image')) {
        $image = $request->file('category_image');
        $categoryName = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($data['category_name'])); // Format name
        $imagePath = $this->processAndSaveImage($image, $categoryName); 
        $data['img_url'] = $imagePath; // Save path in database
    }

        $id = DB::table('categories')->insertGetId($data);
        return response()->json(['message' => 'Category added successfully', 'category_id' => $id,'success' => true,]);
    }

public function edit($id, Request $request)
{
    $data = $request->only(['category_name','discount']);
    $data['updated_at'] = now();

    // Fetch existing image URL before update
    $existingImage = DB::table('categories')->where('id', $id)->value('img_url');

    // Handle image upload
    if ($request->hasFile('category_image')) {
        // Delete old image files if exist
        if ($existingImage) {
            $publicPath = public_path($existingImage);
            $serverPath = '/home/user_name/public_html' . $existingImage;

            if (file_exists($publicPath)) {
                unlink($publicPath);
            }
            if (file_exists($serverPath)) {
                unlink($serverPath);
            }
        }

        $image = $request->file('category_image');
        $categoryName = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($data['category_name'])); // Format name
        $imagePath = $this->processAndSaveImage($image, $categoryName);
        $data['img_url'] = $imagePath; // Set new image path
    } else {
        // No new image uploaded, keep the existing path
        $data['img_url'] = $existingImage;
    }

    DB::table('categories')->where('id', $id)->update($data);

    return response()->json(['message' => 'Category updated successfully', 'success' => true]);
}


    public function getSingle($id)
    {
        $category = DB::table('categories')->where('id', $id)->first();
        return response()->json($category);
    }

 public function getAll(Request $request)
{
    $query = DB::table('categories');

    // Search by category name
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where('category_name', 'like', "%{$search}%");
    }

    // Paginate results
    $categoryAll = $query->simplePaginate(10)->withQueryString();

    // Preserve search query in pagination links
    $categoryAll->appends($request->all());

    $title = 'Categories';
    return view('categories.list', compact('categoryAll', 'title'));
}


    public function delete($id)
    {
        DB::table('categories')->where('id', $id)->delete();
        return response()->json(['message' => 'Category deleted successfully','success' => true]);
    }
    public function downloadTemplate()
{
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="categories_template.csv"',
    ];

    $content = "category_name\n"; // CSV header

    return Response::make($content, 200, $headers);
}
public function deleteImage($id)
{
    $category = DB::table('categories')->where('id', $id)->first();

    if (!$category || !$category->img_url) {
        return response()->json(['success' => false, 'message' => 'No image found.']);
    }

    $publicPath = public_path($category->img_url);
    $serverPath = '/home/user_name/public_html' . $category->img_url;

    if (file_exists($publicPath)) {
        unlink($publicPath);
    }

    if (file_exists($serverPath)) {
        unlink($serverPath);
    }

    DB::table('categories')->where('id', $id)->update(['img_url' => null]);

    return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
}

public function bulkStore(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt|max:2048',
    ]);

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $handle = fopen($file, 'r');
        $categories = [];
        $header = fgetcsv($handle); // Read the header row

        if (strtolower($header[0]) !== 'category_name') {
            return back()->with('error', 'Invalid CSV format.');
        }

        while (($row = fgetcsv($handle)) !== false) {
            $categoryName = trim($row[0]);

            // Avoid duplicate categories
            $exists = DB::table('categories')->where('category_name', $categoryName)->exists();

            if (!$exists) {
                $categories[] = [
                    'category_name' => $categoryName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        fclose($handle);

        if (count($categories) > 0) {
            DB::table('categories')->insert($categories);
            return back()->with('success', 'Categories uploaded successfully!');
        }

        return back()->with('error', 'No new categories were added.');
    }

    return back()->with('error', 'Please upload a valid CSV file.');
}

public function getSubcategories($id)
{
    $subcategories = DB::table('sub_categories')
                        ->where('category_id', $id)
                        ->select('id','sub_category_name')
                        ->get();
    return response()->json($subcategories);
}
 public function categoryPage()
    {
        // Using SQL Builder to fetch all categories
        $categoriesAll = DB::table('categories')->get();
        
        return view('pages.categories', compact('categoriesAll'));
    }
}
