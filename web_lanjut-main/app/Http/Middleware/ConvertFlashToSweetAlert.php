<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConvertFlashToSweetAlert
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->session()->has('success')) {
            $request->session()->flash('sweet_alert', [
                'type' => 'success',
                'title' => 'Berhasil!',
                'message' => session('success')
            ]);
        }

        if ($request->session()->has('error')) {
            $request->session()->flash('sweet_alert', [
                'type' => 'error',
                'title' => 'Gagal!',
                'message' => session('error')
            ]);
        }

        if ($request->session()->has('warning')) {
            $request->session()->flash('sweet_alert', [
                'type' => 'warning',
                'title' => 'Perhatian!',
                'message' => session('warning')
            ]);
        }

        if ($request->session()->has('info')) {
            $request->session()->flash('sweet_alert', [
                'type' => 'info',
                'title' => 'Informasi',
                'message' => session('info')
            ]);
        }

        return $response;
    }
}