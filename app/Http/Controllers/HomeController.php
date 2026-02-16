<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(Auth::check()){
            $user = Auth::user();
            if($user->hasRole('admin')){
                return redirect()->route('admin.dashboard');
            }elseif($user->hasRole('editor')){
                return redirect()->route('editor.dashboard');
            }else{
                return view('home');
            }
        }

        return redirect('/login');
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    public function editoDashboard()
    {
        return view('editor.dashboard');
    }
}
