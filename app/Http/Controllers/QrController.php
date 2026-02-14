<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class QrController extends Controller
{
    public function show($qr_key)
    {
        $filename = "qr/{$qr_key}.png";
        $path = storage_path("app/public/{$filename}");

        if (!Storage::disk('public')->exists($filename)) {
            if (!Storage::disk('public')->exists('qr')) {
                Storage::disk('public')->makeDirectory('qr');
            }

            $url = config('app.url') . "/customer/{$qr_key}";

            QrCode::format('png')
                ->size(300)
                ->margin(2)
                ->generate($url, $path);
        }

        return Response::file($path, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'max-age=604800, public',
        ]);
    }
}
