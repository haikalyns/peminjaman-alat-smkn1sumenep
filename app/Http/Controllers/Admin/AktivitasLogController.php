<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;

class AktivitasLogController extends Controller
{
    public function index()
    {
        $logs = AktivitasLog::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.aktivitas.index', compact('logs'));
    }
}

