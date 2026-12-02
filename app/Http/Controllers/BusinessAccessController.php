<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;

/** URL corta, QR local y aviso de membresía vencida. */
class BusinessAccessController extends Controller
{
    public function short(Request $request, Business $business)
    {
        $request->session()->put('business_id', $business->id);

        return redirect()->route('public.booking');
    }

    /** Los enlaces /n/ anteriores siguen funcionando, pero apuntan al sub-enlace canónico. */
    public function legacyShort(Business $business)
    {
        return redirect()->to($business->publicUrl(), 301);
    }

    public function legacyQr(Business $business)
    {
        return redirect()->route('business.qr', $business, 301);
    }

    public function qr(Business $business)
    {
        $svg = (new Builder(
            writer: new SvgWriter(),
            data: $business->publicUrl(),
            size: 240,
            margin: 8,
        ))->build()->getString();

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function blocked(Business $business)
    {
        return response()->view('business.blocked', [
            'business' => $business,
            'support' => config('business.support'),
        ])->header('Cache-Control', 'no-store')->header('X-Robots-Tag', 'noindex');
    }
}
