<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Halaman Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Halaman Services
Route::get('/service', function () {
    return view('service');
})->name('service');

// Halaman Portfolio
Route::get('/porto', function () {
    return view('porto');
})->name('porto');

// Halaman Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Contact Form Submit
Route::post('/contact', function (Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string',
    ]);

    Mail::to(env('MAIL_TO_ADDRESS', 'info@decodein.com'))->send(new App\Mail\ContactMessage($validated));

    return redirect()->route('contact')->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
})->name('contact.send');