<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait UploadTrait
{
    public function verifyAndStoreImage(Request $request, $inputName, $folderName, $disk, $imageable_id, $imageable_type)
    {
        // لو مفيش صورة، مفيش حاجة نعملها
        if (! $request->hasFile($inputName)) {
            return null;
        }

        $photo = $request->file($inputName);

        // لو الصورة بايظة، نوقف كل حاجة
        if (! $photo->isValid()) {
            throw new \Exception('الصورة غير صالحة');
        }

        // اسم الصورة زي ما هو على الكمبيوتر
        $fileName = $photo->getClientOriginalName();

        // لو فيه صورة بنفس الاسم، نزود رقم زي ويندوز
        $name = pathinfo($fileName, PATHINFO_FILENAME);
        $ext  = $photo->getClientOriginalExtension();
        $counter = 1;

        while (Storage::disk($disk)->exists($folderName . '/' . $fileName)) {
            $fileName = $name . ' (' . $counter . ').' . $ext;
            $counter++;
        }

        // نحفظ الملف
        $photo->storeAs($folderName, $fileName, $disk);

        // ونسجله في دفتر الصور
        Image::create([
            'file_name'      => $fileName,
            'imageable_id'   => $imageable_id,
            'imageable_type' => $imageable_type,
        ]);

        return $fileName;
    }

        // This function to delete image
        public function deleteAttachment($disk, $path, $id, $filename, $type) {
            if ($filename !== 'doctor_default.png') {
                Storage::disk($disk)->delete($path);
            }

            Image::where('imageable_id', $id)
            ->where('imageable_type', $type)
            ->where('file_name', $filename)
            ->delete();
        }
}
