<?php

namespace App\Http\Middleware;

use App\Models\AktivitasPengguna;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CatatAktivitasPengguna
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = $request->user();

        // Hanya catat aktivitas pengguna yang sudah login.
        if (!$user) {
            return $response;
        }

        // Catat hanya tindakan yang mengubah data.
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Jangan catat tindakan yang gagal.
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        $method = $request->method();

        $jenisAktivitas = [
            'POST'   => 'Menambahkan data',
            'PUT'    => 'Memperbarui data',
            'PATCH'  => 'Memperbarui data',
            'DELETE' => 'Menghapus data',
        ];

        $routeName = $request->route()?->getName();

        $modul = $routeName
            ? explode('.', $routeName)[1] ?? 'Lainnya'
            : 'Lainnya';

        AktivitasPengguna::create([
            'user_id'       => $user->id,
            'nama_pengguna' => $user->name,
            'role'          => $user->role,
            'aktivitas'     => $jenisAktivitas[$method],
            'modul'         => $modul,
            'deskripsi'     => 'Pengguna melakukan tindakan pada modul ' . $modul,
            'method'        => $method,
            'url'           => $request->fullUrl(),
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        return $response;
    }
}
