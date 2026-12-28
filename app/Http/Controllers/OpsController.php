<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Small jobs for hosts with no terminal (Vercel):
 * set up / reset the demo data, and serve uploads kept in the database.
 */
class OpsController extends Controller
{
    // GET /ops/reset — Vercel's nightly cron, or opened once by hand with ?key=
    public function reset(Request $request): Response
    {
        $secret = (string) config('demo.ops_secret');
        $given = (string) ($request->bearerToken() ?? $request->query('key', ''));

        abort_if($secret === '' || ! hash_equals($secret, $given), 404);

        set_time_limit(120);
        Artisan::call('demo:reset', ['--force' => true]);

        return response('Demo data is ready.', 200, ['Content-Type' => 'text/plain']);
    }

    // GET /storage/{path} — only when uploads are in the database
    public function file(string $path): Response
    {
        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
