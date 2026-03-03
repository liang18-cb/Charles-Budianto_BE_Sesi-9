<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Fungsi Helper: Menangani upload gambar secara global
     * Bisa digunakan di semua Controller anak (Patient, Doctor, dll)
     */
    public function uploadImage($file, $folder)
    {
        if ($file) {
            $path = $file->store($folder, 'public');
            return 'storage/' . $path;
        }
        return null;
    }

    /**
     * Fungsi Helper: Menghapus gambar dari storage secara global
     */
    public function deleteImage($path)
    {
        if ($path) {
            $cleanPath = str_replace('storage/', '', $path);
            if (Storage::disk('public')->exists($cleanPath)) {
                Storage::disk('public')->delete($cleanPath);
            }
        }
    }

    /**
     * Fungsi Helper: Response JSON Standar (Jika Anda membuat API)
     */
    public function sendResponse($result, $message)
    {
        return response()->json([
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ], 200);
    }
}