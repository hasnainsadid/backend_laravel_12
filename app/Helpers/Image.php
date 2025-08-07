<?php

use Intervention\Image\Facades\Image;

// function imageUploadManager($image, $slug, $path, $width, $height)
// {
//     $path = 'uploads/' . $path . '/';
//     $image_name = $path . $slug . time() . uniqid() . '.' . 'webp';
//     $path = public_path($path);
//     if (!file_exists($path)) {
//         mkdir($path, 0777, true);
//     }
//     $image = Image::make($image)
//         ->encode('webp', 90)
//         ->resize($width, $height, function ($constraint) {
//             $constraint->aspectRatio();
//         })
//         ->save($image_name);
//     return $image_name;
// }

function imageUploadManager($image, $slug, $path)
{
    $path = 'uploads/' . trim($path, '/') . '/';
    $extension = $image->getClientOriginalExtension();
    $image_name = $slug . '_' . time() . '_' . uniqid() . '.' . $extension;

    $fullPath = public_path($path);

    if (!file_exists($fullPath)) {
        mkdir($fullPath, 0777, true);
    }

    $image->move($fullPath, $image_name);

    return $image_name;
}

function imageUpdateManager($image, $slug, $path, $old_image)
{
    $path = 'uploads/' . trim($path, '/') . '/';
    $extension = $image->getClientOriginalExtension();
    $image_name = $slug . '_' . time() . '_' . uniqid() . '.' . $extension;

    $fullPath = public_path($path);

    if (!file_exists($fullPath)) {
        mkdir($fullPath, 0777, true);
    }

    $image->move($fullPath, $image_name);

    if (file_exists($old_image) && $old_image != 'default.png') {
        @unlink($old_image);
    }

    return $image_name;
}

function imageDeleteManager($old_image)
{
    if (file_exists($old_image) && $old_image != 'default.png') {
        @unlink($old_image);
    }
}

function imageShow($image)
{
    if ($image) {
        if (file_exists(public_path($image))) {
            return asset($image);
        } else {
            return asset('uploads/default.png');
        }
    } else {
        return asset('uploads/default.png');
    }
}

function thumbnail($product)
{
    $thumbnail = $product->images->where('is_thumbnail', 1)->first();
    if ($thumbnail) {
        return $thumbnail->image;
    } else {
        return 'uploads/default.png';
    }
}
