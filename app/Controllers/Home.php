<?php

namespace App\Controllers;

// Konfigurasi dibawah adalah untuk menentukan class Home default sistem
class Home extends BaseController
{
    // Konfigurasi dibawah adalah untuk memuat tampilan bawaan framework
    public function index(): string
    {
        return view('welcome_message');
    }
}
