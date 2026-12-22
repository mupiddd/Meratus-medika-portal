<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function usesSupabase(): bool
    {
        return filled(config('services.supabase.url'))
            && filled(config('services.supabase.api_key'))
            && filled(config('services.supabase.storage_bucket'));
    }

    public static function store(UploadedFile $file, string $folder): string
    {
        $cleanFolder = trim($folder, '/');
        $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg';
        $filename = Str::uuid()->toString() . '.' . strtolower($extension);
        $objectPath = $cleanFolder . '/' . $filename;

        if (self::usesSupabase()) {
            $baseUrl = rtrim((string) config('services.supabase.url'), '/');
            $bucket = (string) config('services.supabase.storage_bucket');
            $apiKey = (string) config('services.supabase.api_key');

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'apikey' => $apiKey,
                'x-upsert' => 'true',
            ])
                ->withOptions(['force_ip_resolve' => 'v4'])
                ->timeout(20)
                ->withBody($file->get(), $file->getMimeType() ?: 'application/octet-stream')
                ->post("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

            if ($response->successful()) {
                return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
            }
        }

        return $file->storeAs($cleanFolder, $filename, 'public');
    }

    public static function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        if (Str::startsWith($path, ['/images/', 'images/'])) {
            return;
        }

        if (self::usesSupabase() && Str::startsWith($path, ['http://', 'https://'])) {
            $baseUrl = rtrim((string) config('services.supabase.url'), '/');
            $bucket = (string) config('services.supabase.storage_bucket');
            $prefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";

            if (Str::startsWith($path, $prefix)) {
                $objectPath = Str::after($path, $prefix);
                $apiKey = (string) config('services.supabase.api_key');

                Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'apikey' => $apiKey,
                ])->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
            }

            return;
        }

        if (! Str::startsWith($path, ['http://', 'https://'])) {
            $relative = Str::after($path, 'storage/');
            Storage::disk('public')->delete($relative);
        }
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['/images/', 'images/'])) {
            return asset(ltrim($path, '/'));
        }

        if (Str::startsWith($path, ['storage/', '/storage/'])) {
            return asset(ltrim($path, '/'));
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
