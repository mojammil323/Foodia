<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
use Route;
use Auth;
use function Pest\Laravel\post;

class HomeController extends Controller
{
    public function index()
    {
        $data['categories'] = Category::all();
        return view('home.home', $data);
    }

    public function login(Request $req)
    {
        if ($req->isMethod("post")) {
            $data = $req->validate([
                "email" => "required",
                "password" => "required",
            ]);
            if (Auth::attempt($data)) {
               return redirect()->route('home.index')->with('success', 'Login successful!');
            } else {
                return redirect()->back()->with('error', 'Invalid credentials');
            }

        }
        return view("home.login");
    }
    public function signup(request $request)
    {
        if ($request->isMethod("post")) {
            $data = $request->validate([
                "name" => "required",
                "email" => "required",
                "password" => "required",
            ]);

            $data['password'] = bcrypt($data['password']);

            User::create($data);
            return redirect()->route('login');

        }
        return view("home/signup");
    }


    //logout
    public function logout(Request $req)
    {
        Auth::logout();
        return redirect()->route("login");
    }



}
