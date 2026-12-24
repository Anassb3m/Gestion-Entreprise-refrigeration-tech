<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Throwable;

class ReadinessController extends Controller
{
    public function __invoke()
    {
        try {
            DB::table('job_parts')->limit(1)->value('id');
            DB::table('organizations')->limit(1)->value('billing_profile');
            $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true, 512, JSON_THROW_ON_ERROR);
            $ready = is_writable(storage_path('framework'));
            foreach (['resources/js/app.js', 'resources/sass/app.scss'] as $entry) {
                $file = $manifest[$entry]['file'] ?? '';
                $ready = $ready && $file !== '' && is_readable(public_path('build/'.$file));
            }
        } catch (Throwable $error) {
            report($error);
            $ready = false;
        }

        return response()->json(['ready' => $ready], $ready ? 200 : 503)->header('Cache-Control', 'no-store');
    }
}
