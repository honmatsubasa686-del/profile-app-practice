<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
        return view('profile', [
            'name' => rand(1, 100),
            'age' => 20,
            'hobbies' => ['競馬', 'ラーメン', '甘いもの']
        ]);
    }
}
