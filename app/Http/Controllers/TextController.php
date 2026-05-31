<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TextController extends Controller
{
    public function index()
    {
        return view('profile', [
            'name' => '太郎',
            'age' => 20,
            'hobbies' => ['サッカー', '映画', 'ゲーム']
        ]);
    }
}

