<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;

class InitController extends Controller
{
    public function init()
    {
        $auth = auth()->guard('api');

        return [
            'authenticated' => $auth->check(),
            'user' => $auth->check() ? $auth->user()->parse() : null
        ];
    }
}
