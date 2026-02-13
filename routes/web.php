<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifDaftarMail;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kirim-email', function () {
    Mail::to('madara@mailtrap.io')->send(
        new NotifDaftarMail("Rin", "MBR001")
    );

    return "Email Terkirim!";
});