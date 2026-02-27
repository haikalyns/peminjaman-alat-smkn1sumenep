<?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Symfony\Component\HttpFoundation\Response;

// class RoleMiddleware
// {
//     public function handle(Request $request, Closure $next, ...$roles): Response
//     {
//         // Jika tidak login, redirect ke login
//         if (!auth()->check()) {
//             return redirect()->route('login');
//         }

//         $user = auth()->user();
        
//         // Debug: Log informasi user dan role
//         \Log::info('RoleMiddleware Check', [
//             'user_id' => $user->id,
//             'user_email' => $user->email,
//             'user_role' => $user->role,
//             'required_roles' => $roles,
//             'path' => $request->path(),
//             'is_admin' => $user->role === 'admin'
//         ]);

//         // Pastikan user memiliki role
//         if (empty($user->role)) {
//             abort(403, 'User tidak memiliki role.');
//         }

//         // Cek apakah role user ada dalam roles yang diizinkan
//         if (!in_array($user->role, $roles)) {
//             \Log::warning('Access Denied', [
//                 'user_role' => $user->role,
//                 'allowed_roles' => $roles
//             ]);
//             abort(403, 'Akses ditolak. Role Anda: ' . $user->role . '. Role yang dibutuhkan: ' . implode(', ', $roles));
//         }

//         return $next($request);
//     }
// }