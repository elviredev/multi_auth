<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FrontController extends Controller
{
  public function home(): View
  {
    return view('front.home');
  }

  public function about(): View
  {
    return view('front.about');
  }

  public function login(): View
  {
    return view('front.login');
  }

  public function register(): View
  {
    return view('front.register');
  }

  public function forget_password(): View
  {
    return view('front.forget-password');
  }

  public function reset_password(): View
  {
    return view('front.reset-password');
  }
}
