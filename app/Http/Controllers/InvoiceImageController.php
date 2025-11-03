<?php

namespace App\Http\Controllers;

use App\Models\InvoiceImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoiceImageController extends Controller
{
     public function destroy(InvoiceImage $image)
    {
        // حذف الملف من التخزين
        Storage::disk('public')->delete($image->image_path);

        // حذف السجل من قاعدة البيانات
        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الصورة بنجاح.'
        ]);
    }
}
