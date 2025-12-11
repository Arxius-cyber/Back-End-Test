<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queue;

class AdminController extends Controller
{
    public function login() {
    return view('admin.login');
}

public function doLogin(Request $request)
{
    if ($request->username == 'admin' && $request->password == 'admin') {
        session(['admin' => true]);
        return redirect('/admin');
    }

    return back()->with('error', 'Login gagal');
}


    public function dashboard()
    {
        $current = Queue::where('status', 'calling')->first();
        $list = Queue::orderBy('number')->get();

        return view('admin.dashboard', compact('current', 'list'));
    }
}
