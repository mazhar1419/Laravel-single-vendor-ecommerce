<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class SubCategoryController extends Controller
{
    private function processAndSaveImage($image, $subCategoryName)
    {
        $destinationPath = public_path('uploads/subcategories');
        $serverPath = '/home/user_name/public_html/uploads/subcategories';

        if (!file_exists($destinationPath)) mkdir($destinationPath, 0777, true);
        if (!file_exists($serverPath)) mkdir($serverPath, 0777, true);

        $extension = strtolower($image->getClientOriginalExtension());
        $imageName = preg_replace('/[^a-zA-Z0-9-_]/', '_', $subCategoryName) . '.webp';

        list($width, $height) = getimagesize($image->getPathname());
        $maxWidth = 800; $maxHeight = 800;
        $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);

        switch ($extension) {
            case 'jpeg':
            case 'jpg': $source = imagecreatefromjpeg($image->getPathname()); break;
            case 'png': $source = imagecreatefrompng($image->getPathname()); break;
            case 'gif': $source = imagecreatefromgif($image->getPathname()); break;
            case 'webp': $source = imagecreatefromwebp($image->getPathname()); break;
            default: return response()->json(['error' => 'Unsupported file type'], 400);
        }

        $destination = imagecreatetruecolor($newWidth, $newHeight);
        if ($extension === 'png' || $extension === 'gif') {
            imagealphablending($destination, false);
            imagesavealpha($destination, true);
            $transparent = imagecolorallocatealpha($destination, 0, 0, 0, 127);
            imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagewebp($destination, "$destinationPath/$imageName", 80);
        imagewebp($destination, "$serverPath/$imageName", 80);

        imagedestroy($source);
        imagedestroy($destination);

        return "/uploads/subcategories/$imageName";
    }

    public function add(Request $request)
    {
        $data = $request->only(['category_id', 'sub_category_name', 'discount']);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        if ($request->hasFile('sub_category_image')) {
            $image = $request->file('sub_category_image');
            $name = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($data['sub_category_name']));
            $data['img_url'] = $this->processAndSaveImage($image, $name);
        }

        $id = DB::table('sub_categories')->insertGetId($data);

        return response()->json(['message' => 'SubCategory added successfully', 'id' => $id, 'success' => true]);
    }

    public function edit($id, Request $request)
    {
        $data = $request->only(['category_id', 'sub_category_name', 'discount']);
        $data['updated_at'] = now();

        $existingImage = DB::table('sub_categories')->where('id', $id)->value('img_url');

        if ($request->hasFile('sub_category_image')) {
            if ($existingImage) {
                $publicPath = public_path($existingImage);
                $serverPath = '/home/user_name/public_html' . $existingImage;
                if (file_exists($publicPath)) unlink($publicPath);
                if (file_exists($serverPath)) unlink($serverPath);
            }
            $image = $request->file('sub_category_image');
            $name = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($data['sub_category_name']));
            $data['img_url'] = $this->processAndSaveImage($image, $name);
        } else {
            $data['img_url'] = $existingImage;
        }

        DB::table('sub_categories')->where('id', $id)->update($data);

        return response()->json(['message' => 'SubCategory updated successfully', 'success' => true]);
    }

    public function getSingle($id)
    {
        return response()->json(DB::table('sub_categories')->where('id', $id)->first());
    }

    public function getAll(Request $request)
    {
        $query = DB::table('sub_categories')->join('categories', 'sub_categories.category_id', '=', 'categories.id')
            ->select('sub_categories.*', 'categories.category_name');

        if ($request->has('search') && !empty($request->search)) {
            $query->where('sub_category_name', 'like', "%{$request->search}%");
        }

        $subCategories = $query->simplePaginate(10)->withQueryString();
        $subCategories->appends($request->all());

        $title = 'Sub Categories';
        return view('subcategories.list', compact('subCategories', 'title'));
    }

    public function delete($id)
    {
        DB::table('sub_categories')->where('id', $id)->delete();
        return response()->json(['message' => 'SubCategory deleted successfully', 'success' => true]);
    }

    public function deleteImage($id)
    {
        $subCategory = DB::table('sub_categories')->where('id', $id)->first();
        if (!$subCategory || !$subCategory->img_url) {
            return response()->json(['success' => false, 'message' => 'No image found.']);
        }

        $publicPath = public_path($subCategory->img_url);
        $serverPath = '/home/user_name/public_html' . $subCategory->img_url;
        if (file_exists($publicPath)) unlink($publicPath);
        if (file_exists($serverPath)) unlink($serverPath);

        DB::table('sub_categories')->where('id', $id)->update(['img_url' => null]);

        return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
    }
    
    public function getSubCategories($category_id)
{
    $subcategories = DB::table('sub_categories')
        ->select('id', 'category_id', 'sub_category_name', 'img_url', 'discount', 'created_at', 'updated_at')
        ->where('category_id', $category_id)
        ->get();

    return response()->json($subcategories);
}


}
