<?php

use Illuminate\Support\Facades\Route;

Route::get('/api', function () {
    return redirect('/api/documentation');
});

Route::get('/{any}', function () {
    $path = public_path('index.html');
    if (file_exists($path)) {
        return file_get_contents($path);
    }
    return "Admin panel build qilinmagan. Iltimos, 'npm run build' buyrug'ini bering.";
})->where('any', '^(?!api).*$');
