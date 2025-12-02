<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class BrandsController extends Controller
{
private function processAndSaveImage($image, $brandName)
{
    $destinationPath = public_path('uploads/brands'); // Local path
    $serverPath = '/home/user_name/public_html/uploads/brands'; // Server path

    if (!file_exists($destinationPath)) mkdir($destinationPath, 0777, true);
    if (!file_exists($serverPath)) mkdir($serverPath, 0777, true);

    $extension = strtolower($image->getClientOriginalExtension());
    $imageName = preg_replace('/\s+/', '_', strtolower($brandName)) . '.webp'; // Always webp

    list($width, $height) = getimagesize($image->getPathname());

    // Create image resource based on original format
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
            return response()->json(['success'=>false, 'error' => 'Unsupported file type'], 400);
    }

    // Resize to max 800px width
    $maxWidth = 800;
    if ($width > $maxWidth) {
        $ratio = $height / $width;
        $newWidth = $maxWidth;
        $newHeight = round($maxWidth * $ratio);
    } else {
        $newWidth = $width;
        $newHeight = $height;
    }

    $destination = imagecreatetruecolor($newWidth, $newHeight);

    // Preserve transparency
    if (in_array($extension, ['png', 'gif'])) {
        imagealphablending($destination, false);
        imagesavealpha($destination, true);
        $transparent = imagecolorallocatealpha($destination, 0, 0, 0, 127);
        imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
    }

    imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Save as WebP (quality 80)
    imagewebp($destination, "$destinationPath/$imageName", 80);
    imagewebp($destination, "$serverPath/$imageName", 80);

    imagedestroy($source);
    imagedestroy($destination);

    return "/uploads/brands/$imageName"; // Return public path for storage
}


   public function add(Request $request)
{
    $request->validate([
        'brand_name' => 'required|string|max:255',
    ]);

    $brandName = trim($request->input('brand_name'));

    // Check for duplicate brand name
    $exists = DB::table('brands')->where('brand_name', $brandName)->exists();
    if ($exists) {
        return response()->json([
            'message' => 'Brand name already exists.',
            'success' => false
        ], 409); // 409 Conflict
    }

    $data = ['brand_name' => $brandName, 'created_at' => now(), 'updated_at' => now()];

    if ($request->hasFile('brand_image')) {
        $image = $request->file('brand_image');
        $safeName = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($brandName));
        $imagePath = $this->processAndSaveImage($image, $safeName);
        $data['img_url'] = $imagePath;
    }

    $id = DB::table('brands')->insertGetId($data);

    return response()->json([
        'message' => 'Brand added successfully',
        'brand_id' => $id,
        'success' => true
    ]);
}

    public function edit($id, Request $request)
    {
        $data = $request->only(['brand_name']);
        $data['updated_at'] = now();

        $existingImage = DB::table('brands')->where('id', $id)->value('img_url');

        if ($request->hasFile('brand_image')) {
            if ($existingImage) {
                $publicPath = public_path($existingImage);
                $serverPath = '/home/user_name/public_html' . $existingImage;
                if (file_exists($publicPath)) unlink($publicPath);
                if (file_exists($serverPath)) unlink($serverPath);
            }

            $image = $request->file('brand_image');
            $brandName = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($data['brand_name']));
            $imagePath = $this->processAndSaveImage($image, $brandName);
            $data['img_url'] = $imagePath;
        } else {
            $data['img_url'] = $existingImage;
        }

        DB::table('brands')->where('id', $id)->update($data);

        return response()->json(['message' => 'Brand updated successfully', 'success'=>true]);
    }

    public function getSingle($id)
    {
        $brand = DB::table('brands')->where('id', $id)->first();
        return response()->json(['data'=>$brand, 'success'=>true]);
    }

    public function getAll(Request $request)
    {
         $query = DB::table('brands');

    // Search by category name
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where('brand_name', 'like', "%{$search}%");
    }

    // Paginate results
    $brands = $query->simplePaginate(10)->withQueryString();

    // Preserve search query in pagination links
    $brands->appends($request->all());
    
        $title = 'brands';
        return view('brands.list', compact('brands', 'title'));
    }

    public function delete($id)
    {
        DB::table('brands')->where('id', $id)->delete();
        return response()->json(['message' => 'Brand deleted successfully', 'success'=>true]);
    }

    public function deleteImage($id)
    {
        $brand = DB::table('brands')->where('id', $id)->first();
        if (!$brand || !$brand->img_url) {
            return response()->json(['success' => false, 'message' => 'No image found.']);
        }

        $publicPath = public_path($brand->img_url);
        $serverPath = '/home/user_name/public_html' . $brand->img_url;

        if (file_exists($publicPath)) unlink($publicPath);
        if (file_exists($serverPath)) unlink($serverPath);

        DB::table('brands')->where('id', $id)->update(['img_url' => null]);
        return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="brands_template.csv"',
        ];
        $content = "brand_name\n";
        return Response::make($content, 200, $headers);
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $handle = fopen($file, 'r');
            $brands = [];
            $header = fgetcsv($handle);

            if (strtolower($header[0]) !== 'brand_name') {
                return back()->with('error', 'Invalid CSV format.');
            }

            while (($row = fgetcsv($handle)) !== false) {
                $brandName = trim($row[0]);
                $exists = DB::table('brands')->where('brand_name', $brandName)->exists();
                if (!$exists) {
                    $brands[] = [
                        'brand_name' => $brandName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            fclose($handle);

            if (count($brands) > 0) {
                DB::table('brands')->insert($brands);
                return back()->with('success', 'Brands uploaded successfully!');
            }

            return back()->with('error', 'No new brands were added.');
        }

        return back()->with('error', 'Please upload a valid CSV file.');
    }
}
