<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ContentController extends Controller
{
    // ================= About =================
    public function about()
    {
        $about = DB::table('about')->first();
        return view('admin.about', compact('about'));
    }

    public function updateAbout(Request $request)
    {
        $data = $request->only(['short_about', 'long_about','headline']);
        if(DB::table('about')->exists()) {
            DB::table('about')->update($data);
        } else {
            DB::table('about')->insert($data);
        }
       return redirect()->back()->with('success', 'About updated successfully.');
    }

    // ================= Website =================
    public function website()
    {
        $website = DB::table('website')->first();
        return view('admin.website', compact('website'));
    }

public function updateWebsite(Request $request)
{
    $data = $request->only(['name','phone','whatsapp','address','email','facebook','facebook_url']);

    if($request->hasFile('logo')){
        $file = $request->file('logo');
        $logoName = time().'_'.$file->getClientOriginalName();
        $file->move('/home/user_name/public_html/uploads/logo', $logoName);
        $data['logo'] = 'uploads/logo/' . $logoName; // store relative path in DB
    }

    if(DB::table('website')->exists()) {
        DB::table('website')->update($data);
    } else {
        DB::table('website')->insert($data);
    }

   return redirect()->back()->with('success', 'Website updated successfully.');
}


    // ================= Banner =================
    public function banner()
    {
        $banner = DB::table('banners')->first();
        return view('admin.banner', compact('banner'));
    }

public function updateBanner(Request $request)
{
    $data = $request->only([
        'slider_text1_h4','slider_text1_h3','slider_text2_h4','slider_text2_h3',
        'short_banner1_h5','short_banner1_h1','short_banner2_h5','short_banner2_h1',
        'ad1_url','ad2_url','ad3_url'
    ]);

    $banner = DB::table('banners')->first();

    // ================= Slider Images =================
    for ($i = 1; $i <= 2; $i++) {
        $inputName = "slider_image{$i}";
        if ($request->hasFile($inputName)) {
            // Delete old file if exists
            if (isset($banner->{$inputName}) && file_exists('/home/user_name/public_html/' . $banner->{$inputName})) {
                unlink('/home/user_name/public_html/' . $banner->{$inputName});
            }

            // Save new file
            $file = $request->file($inputName);
            $fileName = time() . "_slider{$i}_" . $file->getClientOriginalName();
            $file->move('/home/user_name/public_html/uploads/banner', $fileName);
            $data[$inputName] = 'uploads/banner/' . $fileName;
        }
    }

    // ================= Short Banner Images =================
    for ($i = 1; $i <= 2; $i++) {
        $inputName = "short_banner{$i}_image";
        if ($request->hasFile($inputName)) {
            if (isset($banner->{$inputName}) && file_exists('/home/user_name/public_html/' . $banner->{$inputName})) {
                unlink('/home/user_name/public_html/' . $banner->{$inputName});
            }

            $file = $request->file($inputName);
            $fileName = time() . "_short{$i}_" . $file->getClientOriginalName();
            $file->move('/home/user_name/public_html/uploads/banner', $fileName);
            $data[$inputName] = 'uploads/banner/' . $fileName;
        }
    }
    // ================= Ad Banner Images =================
    for ($i = 1; $i <= 3; $i++) {
        $inputName = "ad_banner{$i}";
        if ($request->hasFile($inputName)) {
            if (isset($banner->{$inputName}) && file_exists('/home/user_name/public_html/' . $banner->{$inputName})) {
                unlink('/home/user_name/public_html/' . $banner->{$inputName});
            }

            $file = $request->file($inputName);
            $fileName = time() . "_ad{$i}_" . $file->getClientOriginalName();
            $file->move('/home/user_name/public_html/uploads/banner', $fileName);
            $data[$inputName] = 'uploads/banner/' . $fileName;
        }
    }

    // Update or insert banner record
    if (DB::table('banners')->exists()) {
        DB::table('banners')->update($data);
    } else {
        DB::table('banners')->insert($data);
    }

    return redirect()->back()->with('success', 'Banners updated successfully.');
}



    // ================= Static Pages =================
    private $staticPages = ['terms','privacy'];

    public function terms()
    {
        $page = DB::table('pages')->where('slug','terms')->first();
        return view('admin.terms', compact('page'));
    }

    public function updateTerms(Request $request)
    {
        $this->updateStaticPage('terms', $request->content);
       return redirect()->back()->with('success', 'About updated successfully.');
    }

    public function privacy()
    {
        $page = DB::table('pages')->where('slug','privacy')->first();
        return view('admin.privacy', compact('page'));
    }

    public function updatePrivacy(Request $request)
    {
        $this->updateStaticPage('privacy', $request->content);
        return redirect()->back()->with('success', 'About updated successfully.');
    }

    private function updateStaticPage($slug, $content)
    {
        if(DB::table('pages')->where('slug',$slug)->exists()){
            DB::table('pages')->where('slug',$slug)->update(['content'=>$content]);
        } else {
            DB::table('pages')->insert(['slug'=>$slug,'content'=>$content]);
        }
    }

    // ================= Image Processor =================
    private function processAndSaveImage($image, $name, $folder = 'uploads')
    {
        $destinationPath = public_path($folder);
        if (!file_exists($destinationPath)) mkdir($destinationPath, 0777, true);

        $extension = strtolower($image->getClientOriginalExtension());
        $imageName = preg_replace('/\s+/', '_', strtolower($name)) . '.webp';

        list($width, $height) = getimagesize($image->getPathname());

        switch($extension){
            case 'jpeg': case 'jpg': $source = imagecreatefromjpeg($image->getPathname()); break;
            case 'png': $source = imagecreatefrompng($image->getPathname()); break;
            case 'gif': $source = imagecreatefromgif($image->getPathname()); break;
            case 'webp': $source = imagecreatefromwebp($image->getPathname()); break;
            default: return null;
        }

        $maxWidth = 800;
        if($width > $maxWidth){
            $ratio = $height / $width;
            $newWidth = $maxWidth;
            $newHeight = round($maxWidth * $ratio);
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }

        $destination = imagecreatetruecolor($newWidth, $newHeight);

        if(in_array($extension,['png','gif'])){
            imagealphablending($destination,false);
            imagesavealpha($destination,true);
            $transparent = imagecolorallocatealpha($destination,0,0,0,127);
            imagefilledrectangle($destination,0,0,$newWidth,$newHeight,$transparent);
        }

        imagecopyresampled($destination,$source,0,0,0,0,$newWidth,$newHeight,$width,$height);
        imagewebp($destination, "$destinationPath/$imageName", 80);
        imagedestroy($source);
        imagedestroy($destination);

        return "/$folder/$imageName";
    }
}
