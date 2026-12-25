<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

trait SavesCoverImage
{
    /**
     * Stores the picture in public/uploads and writes its path into the row, which is saved by the caller.
     * The name is random, so the name that the visitor gave the file is never used. Without a picture the old one stays.
     * اسم الملف عشوائي، فلا يُستعمل الاسم الذي اختاره الزائر. وإذا لم تُرسل صورة تبقى القديمة
     */
    protected function saveCoverImage(Model $item, ?UploadedFile $picture)
    {
        if (! $picture) {
            return;
        }

        $old = $item->cover_image;
        $name = $picture->hashName();

        $picture->move(public_path('uploads'), $name);
        $item->cover_image = "uploads/$name";

        if ($old) {
            File::delete(public_path($old));
        }
    }
}
