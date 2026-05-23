<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;

class LogViewerController extends Controller
{
    public function index(): View
    {
        $logPath = storage_path('logs/laravel.log');
        $logContent = 'Log file not found or is empty.';

        if (File::exists($logPath)) {
            $contents = File::get($logPath);
            if (! empty($contents)) {
                $logContent = $contents;
            }
        }

        return view('dev.logs', ['logContent' => $logContent]);
    }
}
