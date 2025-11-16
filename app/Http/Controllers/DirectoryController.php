<?php

namespace App\Http\Controllers;

use App\Helpers\TwigHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File as FileFacade;

class DirectoryController extends Controller
{
    /**
     * Widok zawartości katalogu
     */
    public function index(Request $request)
    {
        $path = $request->get('path', 'public');
        $fullPath = base_path($path);
        
        // Sprawdź czy ścieżka istnieje
        if (!FileFacade::exists($fullPath) || !FileFacade::isDirectory($fullPath)) {
            $fullPath = storage_path('app/public');
            $path = 'storage/app/public';
        }

        $items = [];
        $directoriesCount = 0;
        $filesCount = 0;
        $totalSize = 0;

        if (FileFacade::exists($fullPath)) {
            $files = FileFacade::files($fullPath);
            $directories = FileFacade::directories($fullPath);

            foreach ($directories as $dir) {
                $dirName = basename($dir);
                $items[] = [
                    'name' => $dirName,
                    'type' => 'directory',
                    'is_file' => false,
                    'is_directory' => true,
                    'size' => 0,
                    'permissions' => $this->getPermissions($dir),
                    'mime_type' => 'directory'
                ];
                $directoriesCount++;
            }

            foreach ($files as $file) {
                $fileName = $file->getFilename();
                $fileSize = $file->getSize();
                $items[] = [
                    'name' => $fileName,
                    'type' => 'file',
                    'is_file' => true,
                    'is_directory' => false,
                    'size' => $fileSize,
                    'permissions' => $this->getPermissions($file->getPathname()),
                    'mime_type' => $file->getMimeType() ?? 'unknown'
                ];
                $filesCount++;
                $totalSize += $fileSize;
            }
        }

        $data = [
            'path' => $path,
            'directories_count' => $directoriesCount,
            'files_count' => $filesCount,
            'total_size' => $totalSize,
            'total_size_formatted' => $this->formatBytes($totalSize),
            'items' => $items
        ];

        return response(TwigHelper::render('directory/index', $data));
    }

    private function getPermissions($path)
    {
        if (!FileFacade::exists($path)) {
            return ['read' => false, 'write' => false, 'execute' => false];
        }

        return [
            'read' => is_readable($path),
            'write' => is_writable($path),
            'execute' => is_executable($path)
        ];
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

