<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Auth;
use Illuminate\Http\Request;
use function Pest\Laravel\post;

class AdminController extends Controller
{
    public function dashboard()
    {
        $data['products'] = Product::count();
        $data['categories'] = Category::count();
        return view('admin.dashboard', $data);
    }

    public function login(Request $req)
    {
        if ($req->isMethod("post")) {

            $data = $req->validate([
                "email" => "required",
                "password" => "required",
            ]);
            if (Auth::guard('admin')->attempt($data)) {
                return redirect()->route('admin.dashboard')->with("success","Login successfully");

            }
            return back()->with("error", "username and password is incorrect");

        }
        return view('admin.adminLogin');

    }
    public function logout(Request $req)
    {
        Auth::guard("admin")->logout();
        return redirect()->route('adminlogin')->with("error","Admin Logout Successfully");
    }


}
