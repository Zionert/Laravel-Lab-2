<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use App\Helpers\TwigHelper;

class GalleryController extends Controller
{
    public function showGallery()
    {
        $imagesPath = storage_path('app/public/uploads/photos');
        $imageFiles = [];
        
        if (!file_exists($imagesPath)) {
            mkdir($imagesPath, 0755, true);
        }
        
        if (file_exists($imagesPath) && is_dir($imagesPath)) {
            $files = glob($imagesPath . '/*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP}', GLOB_BRACE);
            
            foreach ($files as $file) {
                if (is_file($file)) {
                    $filename = basename($file);
                    $imageFiles[] = route('gallery.image', ['filename' => $filename]);
                }
            }
        }
        
        sort($imageFiles);
        
        $data = [
            'images' => $imageFiles
        ];
        
        if (session('success')) {
            $data['success'] = session('success');
        }
        
        if (session('error')) {
            $data['error'] = session('error');
        }
        
        return response(TwigHelper::render('gallery/index', $data));
    }

    public function serveImage($filename)
    {
        $filePath = storage_path('app/public/uploads/photos/' . basename($filename));
        
        if (file_exists($filePath) && is_file($filePath)) {
            $mimeType = mime_content_type($filePath);
            return response()->file($filePath, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=3600'
            ]);
        }
        
        abort(404, 'Image not found');
    }

    public function handleUpload(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120'
        ]);

        $file = $request->file('photo');
        
        $allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $mimeType = $file->getMimeType();
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            return redirect()->route('gallery.twig')->with('error', 'Nieprawidłowy typ pliku. Dozwolone tylko obrazy.');
        }

        $uploadPath = storage_path('app/public/uploads/photos');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
        
        $file->move($uploadPath, $filename);

        return redirect()->route('gallery.twig')->with('success', 'Zdjęcie zostało przesłane pomyślnie.');
    }

    public function index()
    {
        $imagesPath = storage_path('app/public/uploads/photos');
        $imageFiles = [];
        
        if (!file_exists($imagesPath)) {
            mkdir($imagesPath, 0755, true);
        }
        
        if (file_exists($imagesPath) && is_dir($imagesPath)) {
            $files = glob($imagesPath . '/*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP}', GLOB_BRACE);
            
            foreach ($files as $file) {
                if (is_file($file)) {
                    $filename = basename($file);
                    $imageFiles[] = route('gallery.image', ['filename' => $filename]);
                }
            }
        }
        
        sort($imageFiles);
        
        return view('gallery', ['images' => $imageFiles]);
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('image')) {
            $request->files->set('photo', $request->file('image'));
        }
        
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120'
        ]);

        $file = $request->file('photo');
        
        $allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $mimeType = $file->getMimeType();
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            return redirect()->route('gallery')->with('error', 'Nieprawidłowy typ pliku. Dozwolone tylko obrazy.');
        }

        $uploadPath = storage_path('app/public/uploads/photos');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
        
        $file->move($uploadPath, $filename);

        return redirect()->route('gallery')->with('success', 'Zdjęcie zostało przesłane pomyślnie.');
    }
}
