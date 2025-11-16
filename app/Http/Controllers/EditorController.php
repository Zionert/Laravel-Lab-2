<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\TwigHelper;

class EditorController extends Controller
{
    public function showEditorPage()
    {
        $data = [];
        
        if (session('success')) {
            $data['success'] = session('success');
        }
        
        if (session('error')) {
            $data['error'] = session('error');
        }
        
        return response(TwigHelper::render('editor/index', $data));
    }

    public function saveDocument(Request $request)
    {
        $content = $request->input('content');
        
        $request->validate([
            'content' => 'required|string'
        ]);

        $uploadPath = storage_path('app/public/uploads/docs');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $filename = 'document_' . date('Y-m-d_His') . '.html';
        $filePath = $uploadPath . '/' . $filename;

        file_put_contents($filePath, $content);

        \Log::info('Document saved', [
            'filename' => $filename,
            'content_length' => strlen($content),
            'file_path' => $filePath
        ]);

        return response()->download($filePath, $filename, [
            'Content-Type' => 'text/html; charset=utf-8',
        ])->deleteFileAfterSend(false);
    }
    public function index()
    {
        $documents = [];
        $docPath = storage_path('app/public/uploads/docs');
        
        if (file_exists($docPath)) {
            $files = glob($docPath . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    $documents[] = [
                        'name' => basename($file),
                        'size' => filesize($file),
                        'modified' => date('Y-m-d H:i:s', filemtime($file)),
                        'extension' => pathinfo($file, PATHINFO_EXTENSION)
                    ];
                }
            }
        }

        return view('editor', compact('documents'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:html,htm,txt,md|max:5120'
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        
        $path = $file->storeAs('uploads/docs', $fileName, 'public');
        
        $content = file_get_contents($file->getRealPath());
        
        return redirect()->route('editor')->with([
            'success' => 'Plik został przesłany. Możesz teraz go edytować.',
            'uploaded_file' => $fileName
        ]);
    }

    public function load(Request $request)
    {
        $fileName = $request->get('file');
        $filePath = storage_path('app/public/uploads/docs/' . $fileName);
        
        if (file_exists($filePath) && is_file($filePath)) {
            return response(file_get_contents($filePath));
        }
        
        return response('File not found', 404);
    }

    public function save(Request $request)
    {
        $request->validate([
            'content' => 'required',
            'existing_file' => 'required|string'
        ]);

        $fileName = $request->input('existing_file');
        $filePath = storage_path('app/public/uploads/docs/' . $fileName);
        
        if (!file_exists($filePath)) {
            return back()->with('error', 'Plik nie istnieje.');
        }
        
        Storage::disk('public')->put('uploads/docs/'.$fileName, $request->input('content'));

        return back()->with('success','Plik zapisany.');
    }

    public function delete(Request $request)
    {
        $fileName = $request->input('file');
        
        if (!$fileName) {
            return response()->json([
                'success' => false,
                'message' => 'Nazwa pliku jest wymagana.'
            ], 400);
        }

        $fileName = basename($fileName);
        $filePath = storage_path('app/public/uploads/docs/' . $fileName);
        
        if (file_exists($filePath) && is_file($filePath)) {
            unlink($filePath);
            return response()->json([
                'success' => true,
                'message' => 'Plik został usunięty pomyślnie.'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Plik nie istnieje.'
        ], 404);
    }
}