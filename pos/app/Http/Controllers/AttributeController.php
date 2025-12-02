<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class AttributeController extends Controller
{
    private function processAndSaveImage($image, $attributeName)
    {
        $destinationPath = public_path('uploads/attributes'); 
        $serverPath = '/home/user_name/public_html/uploads/attributes'; 

        if (!file_exists($destinationPath)) mkdir($destinationPath, 0777, true);
        if (!file_exists($serverPath)) mkdir($serverPath, 0777, true);

        $extension = strtolower($image->getClientOriginalExtension());
        $imageName = preg_replace('/\s+/', '_', strtolower($attributeName)) . '.webp';

        list($width, $height) = getimagesize($image->getPathname());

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

        if (in_array($extension, ['png', 'gif'])) {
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

        return "/uploads/attributes/$imageName"; 
    }

    public function add(Request $request)
    {
        $request->validate([
            'attribute_name' => 'required|string|max:255',
        ]);

        $name = trim($request->input('attribute_name'));

        if (DB::table('attributes')->where('attribute_name', $name)->exists()) {
            return response()->json(['message' => 'Attribute already exists.', 'success' => false], 409);
        }

        $data = ['attribute_name' => $name, 'created_at' => now(), 'updated_at' => now()];

        if ($request->hasFile('attribute_image')) {
            $image = $request->file('attribute_image');
            $safeName = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($name));
            $imagePath = $this->processAndSaveImage($image, $safeName);
            $data['img_url'] = $imagePath;
        }

        $id = DB::table('attributes')->insertGetId($data);

        return response()->json(['message' => 'Attribute added successfully', 'attribute_id' => $id, 'success' => true]);
    }

    public function edit($id, Request $request)
    {
        $data = $request->only(['attribute_name']);
        $data['updated_at'] = now();

        $existingImage = DB::table('attributes')->where('id', $id)->value('img_url');

        if ($request->hasFile('attribute_image')) {
            if ($existingImage) {
                $publicPath = public_path($existingImage);
                $serverPath = '/home/user_name/public_html' . $existingImage;
                if (file_exists($publicPath)) unlink($publicPath);
                if (file_exists($serverPath)) unlink($serverPath);
            }

            $image = $request->file('attribute_image');
            $safeName = preg_replace('/[^A-Za-z0-9]/', '_', strtolower($data['attribute_name']));
            $imagePath = $this->processAndSaveImage($image, $safeName);
            $data['img_url'] = $imagePath;
        } else {
            $data['img_url'] = $existingImage;
        }

        DB::table('attributes')->where('id', $id)->update($data);

        return response()->json(['message' => 'Attribute updated successfully', 'success'=>true]);
    }

    public function getSingle($id)
    {
        $attribute = DB::table('attributes')->where('id', $id)->first();
        return response()->json(['data'=>$attribute, 'success'=>true]);
    }

    public function getAll(Request $request)
    {
        $query = DB::table('attributes');

    // Search by category name
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where('attribute_name', 'like', "%{$search}%");
    }

    // Paginate results
    $attributes = $query->simplePaginate(10)->withQueryString();

    // Preserve search query in pagination links
    $attributes->appends($request->all());
    
    $title="attribute";
    
        return view('attributes.list', compact('attributes', 'title'));
    }

    public function delete($id)
    {
        DB::table('attributes')->where('id', $id)->delete();
        return response()->json(['message' => 'Attribute deleted successfully', 'success'=>true]);
    }

    public function deleteImage($id)
    {
        $attribute = DB::table('attributes')->where('id', $id)->first();
        if (!$attribute || !$attribute->img_url) {
            return response()->json(['success' => false, 'message' => 'No image found.']);
        }

        $publicPath = public_path($attribute->img_url);
        $serverPath = '/home/user_name/public_html' . $attribute->img_url;

        if (file_exists($publicPath)) unlink($publicPath);
        if (file_exists($serverPath)) unlink($serverPath);

        DB::table('attributes')->where('id', $id)->update(['img_url' => null]);
        return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attributes_template.csv"',
        ];
        $content = "attribute_name\n";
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
            $attributes = [];
            $header = fgetcsv($handle);

            if (strtolower($header[0]) !== 'attribute_name') {
                return back()->with('error', 'Invalid CSV format.');
            }

            while (($row = fgetcsv($handle)) !== false) {
                $name = trim($row[0]);
                if (!DB::table('attributes')->where('attribute_name', $name)->exists()) {
                    $attributes[] = [
                        'attribute_name' => $name,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            fclose($handle);

            if (count($attributes) > 0) {
                DB::table('attributes')->insert($attributes);
                return back()->with('success', 'Attributes uploaded successfully!');
            }

            return back()->with('error', 'No new attributes were added.');
        }

        return back()->with('error', 'Please upload a valid CSV file.');
    }
}
