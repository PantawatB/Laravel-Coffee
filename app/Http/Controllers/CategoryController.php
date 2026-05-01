<?php
// app/Http/Controllers/CategoryController.php
// app/Http/Controllers/CategoryController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function dashboard()
    {
        return view('dashboard'); // เปลี่ยนไปยัง view สำหรับ Coffee
    }

    public function payment()
    {
        return view('payment'); // เปลี่ยนไปยัง view สำหรับ Tea
    }


}
