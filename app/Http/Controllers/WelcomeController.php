<?php

namespace App\Http\Controllers; // تأكد من هذا الخط

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function welcome()
    {
        return 'welcome to api';
    }
} 
