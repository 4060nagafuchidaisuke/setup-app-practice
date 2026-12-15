<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // indexメソッドを定義
    public function index()
    {
        $name = '山田太郎';
        $age = 25;
        $hobbies = ['プログラミング', '読書', '旅行'];

        return view('profile', compact('name', 'age', 'hobbies'));
    }
}
