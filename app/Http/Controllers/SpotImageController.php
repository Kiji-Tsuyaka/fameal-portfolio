<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpotImage;
use Illuminate\Support\Facades\Storage;

class SpotImageController extends Controller
{
    public function destroy($id)
    {
        $image = SpotImage::findOrFail($id);

        $filePath = str_replace('/storage/', '', $image->image_path);
        Storage::disk('public')->delete($filePath);

        $image->delete();

        return back()->with('success', '画像を削除しました！');
    }
}