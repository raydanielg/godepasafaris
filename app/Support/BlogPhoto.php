<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class BlogPhoto
{
    public const RULE = 'image|mimes:jpeg,jpg,png,gif,webp|max:4096|dimensions:max_width=6000,max_height=6000';

    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    public static function store(UploadedFile $file): string
    {
        $extension = self::MIME_EXTENSIONS[$file->getMimeType()] ?? null;
        if (!$extension) {
            throw ValidationException::withMessages(['image' => 'Upload a JPEG, PNG, GIF or WebP photograph.']);
        }

        $filename = Str::uuid().'.'.$extension;
        $stored = Storage::disk('public')->putFileAs('blog-photos', $file, $filename);
        if (!$stored) {
            throw ValidationException::withMessages(['image' => 'The image could not be saved. Please try again.']);
        }

        return 'blog/media/'.$filename;
    }

    public static function response(string $filename)
    {
        abort_unless(preg_match('~^[0-9a-f-]{36}\.(jpg|png|gif|webp)$~D', $filename), 404);
        $path = 'blog-photos/'.$filename;
        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);
        $mime = array_search(pathinfo($filename, PATHINFO_EXTENSION), self::MIME_EXTENSIONS, true);

        return $disk->response($path, $filename, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ], 'inline');
    }
}
