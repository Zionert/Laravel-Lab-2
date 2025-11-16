<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $banners = [];
        $imagesPath = public_path('images');
        
        if (file_exists($imagesPath) && is_dir($imagesPath)) {
            $files = glob($imagesPath . '/banner*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF}', GLOB_BRACE);
            
            sort($files);
            
            foreach ($files as $file) {
                $filename = basename($file);
                $banners[] = asset('images/' . $filename);
            }
        }
        
        if (empty($banners)) {
            $manualBanners = [
                asset('images/banner1.jpg'),
                asset('images/banner2.jpg'),
                asset('images/banner3.jpg')
            ];
            
            $banners = array_filter($manualBanners, function($banner) {
                $path = public_path(str_replace(asset(''), '', $banner));
                return file_exists($path);
            });
        }

        return view('home', compact('banners'));
    }
}
