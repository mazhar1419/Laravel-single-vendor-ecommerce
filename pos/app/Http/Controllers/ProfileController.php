<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $countries = DB::table('countries')->orderBy('name')->get();
        return view('pages.profile', compact('user', 'countries'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'img_url' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|mimetypes:image/jpeg,image/png,image/gif,image/webp|max:2048',
        ]);

        $user->name = $request->name;
        $user->address = $request->address;
        $user->country = $request->country;
        $user->phone = $request->phone;

        if ($request->hasFile('img_url')) {
            // Process image with MIME detection
            $user->img_url = $this->processAndSaveImage($request->file('img_url'), $user->name);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'img_url' => asset($user->img_url)
        ]);
    }

    private function processAndSaveImage($image, $userName)
    {
        $destinationPath = public_path('uploads/profile'); // Local folder
        $serverPath = '/home/user_name/public_html/uploads/profile'; // CPanel path

        // Ensure directories exist
        if (!file_exists($destinationPath)) mkdir($destinationPath, 0777, true);
        if (!file_exists($serverPath)) mkdir($serverPath, 0777, true);

        // Create clean image name
        $imageName = preg_replace('/[^a-zA-Z0-9-_]/', '_', $userName) . '.webp';

        // Get original image size
        list($width, $height) = getimagesize($image->getPathname());

        // Max dimensions
        $maxWidth = 800;
        $maxHeight = 800;
        $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);

        // Detect MIME type
        $mime = mime_content_type($image->getPathname());

        switch ($mime) {
            case 'image/jpeg':
                $source = imagecreatefromjpeg($image->getPathname());
                break;
            case 'image/png':
                $source = imagecreatefrompng($image->getPathname());
                break;
            case 'image/gif':
                $source = imagecreatefromgif($image->getPathname());
                break;
            case 'image/webp':
                $source = imagecreatefromwebp($image->getPathname());
                break;
            default:
                throw new \Exception('Unsupported file type: '.$mime);
        }

        // Create blank canvas
        $destination = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency
        if (in_array($mime, ['image/png', 'image/gif'])) {
            imagealphablending($destination, false);
            imagesavealpha($destination, true);
            $transparent = imagecolorallocatealpha($destination, 0, 0, 0, 127);
            imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
        }

        // Resample
        imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Save WebP
        imagewebp($destination, "$destinationPath/$imageName", 80);
        imagewebp($destination, "$serverPath/$imageName", 80);

        // Free memory
        imagedestroy($source);
        imagedestroy($destination);

        return "/uploads/profile/$imageName";
    }

    public function deleteImage(Request $request)
    {
        $user = Auth::user();

        if (!$user->img_url) {
            return response()->json([
                'success' => false,
                'message' => 'No profile image to delete.'
            ], 404);
        }

        $localPath = public_path($user->img_url);
        $serverPath = '/home/user_name/public_html' . $user->img_url;

        if (file_exists($localPath)) @unlink($localPath);
        if (file_exists($serverPath)) @unlink($serverPath);

        $user->img_url = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile image deleted successfully.'
        ]);
    }
    
     public function showChangePasswordForm()
    {
        return view('pages.change-password');
    }

    // Update Password
   public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required|string',
        'new_password'     => 'required|string|min:6|confirmed',
    ]);

    $user = Auth::user();

    // Check current password
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Current password is incorrect.']);
    }

    // Update password
    $user->password = Hash::make($request->new_password);
    $user->save();

    // Send email notification
    Mail::raw("Hello {$user->name},\n\nYour password has been successfully changed.", function ($message) use ($user) {
        $message->to($user->email)
                ->subject('Password Changed Successfully');
    });

    return back()->with('success', 'Password changed successfully! A confirmation email has been sent.');
}
}
