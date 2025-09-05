<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class BrandingController extends Controller
{
    public function logo(Request $request)
    {
        $disk = Storage::disk('public');
        $candidates = [
            'branding/logo.svg',
            'branding/logo.png',
            'branding/logo.jpg',
            'branding/logo.jpeg',
        ];

        foreach ($candidates as $path) {
            if ($disk->exists($path)) {
                $full = $disk->path($path);
                $mime = match (true) {
                    str_ends_with($path, '.svg') => 'image/svg+xml',
                    str_ends_with($path, '.png') => 'image/png',
                    default => 'image/jpeg',
                };
                return response()->file($full, [
                    'Content-Type' => $mime,
                    // Shorter cache to reflect recent logo updates quicker
                    'Cache-Control' => 'public, max-age=60',
                ]);
            }
        }

        // Fallback to public default logo asset
        $fallback = public_path('branding-default.svg');
        return response()->file($fallback, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=60',
        ]);
    }

    public function updateLogo(Request $request)
    {
        $validated = $request->validate([
            'logo' => ['required', 'file', 'mimetypes:image/svg+xml,image/png,image/jpeg', 'max:4096'],
        ]);

        $file = $validated['logo'];
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, ['svg', 'png', 'jpg', 'jpeg'])) {
            return back()->withErrors(['logo' => 'Unsupported file type. Use SVG, PNG, or JPG.']);
        }

        $disk = Storage::disk('public');
        // Ensure directory exists
        $disk->makeDirectory('branding');
        // Clean previous logos
        foreach (['branding/logo.svg','branding/logo.png','branding/logo.jpg','branding/logo.jpeg'] as $old) {
            if ($disk->exists($old)) {
                $disk->delete($old);
            }
        }

        // Process and store as branding/logo.{ext}
        $target = 'branding/logo.'.($ext === 'jpeg' ? 'jpg' : $ext);

        if (in_array($ext, ['png', 'jpg', 'jpeg'])) {
            // Resize & compress raster images with graceful fallback when GD is missing
            try {
                $manager = new ImageManager(new GdDriver());
                $image = $manager->read($file->getRealPath());
                // scale down to max 512x512, keep aspect
                $w = (int) $image->width();
                $h = (int) $image->height();
                if ($w > 512 || $h > 512) {
                    if ($w >= $h) {
                        $newW = 512;
                        $newH = max(1, (int) round(512 * ($h / $w)));
                    } else {
                        $newH = 512;
                        $newW = max(1, (int) round(512 * ($w / $h)));
                    }
                    $image = $image->resize($newW, $newH);
                }

                if ($ext === 'png') {
                    $binary = $image->toPng(80); // 0-100 scale (Intervention v3)
                } else {
                    $binary = $image->toJpeg(80);
                    $target = 'branding/logo.jpg';
                }
                $disk->put($target, $binary);
            } catch (\Throwable $e) {
                // Fallback: store original file without processing
                $disk->putFileAs('branding', $file, basename($target));
            }
        } else {
            // SVG: store as-is
            $disk->putFileAs('branding', $file, basename($target));
        }

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['ok' => true]);
        }
        return redirect()->route('branding.settings')->with('success', 'Logo updated successfully.');
    }

    public function removeLogo(Request $request)
    {
        $disk = Storage::disk('public');
        $deleted = false;
        foreach (['branding/logo.svg','branding/logo.png','branding/logo.jpg','branding/logo.jpeg'] as $old) {
            if ($disk->exists($old)) {
                $disk->delete($old);
                $deleted = true;
            }
        }
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json(['ok' => true, 'removed' => $deleted]);
        }
        return redirect()->route('branding.settings')->with('success', $deleted ? 'Logo removed. Using default.' : 'No custom logo to remove.');
    }

    public function settings()
    {
        return inertia('Settings/Branding');
    }
}
