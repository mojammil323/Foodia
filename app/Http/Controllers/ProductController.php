<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;


class ProductController extends Controller
{
    public function index()
    {
        $data['products'] = Product::with('category')->get();
        return view("admin.manageProduct", $data);
    }


    public function insert()
    {
        $data['categories'] = Category::all();
        return view("admin.insertProduct", $data);
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'title' => 'required',
            'isVeg' => 'required',
            'price' => 'required',
            'discount_price' => 'required',
            'description' => 'required',
            'image' => 'required',
            'category_id' => 'required',
        ]);

        //image work here
        $filename = $req->file('image')->getClientOriginalName();
        $req->file('image')->move(public_path('uploads/products'), $filename);

        $data['image'] = $filename;
        Product::create($data);
        $products = Product::with('category')->get();


        return redirect()->route("admin.product.index")->with("msg", "Product Insert successfully");

    }

    public function edit()
    {
        return view("admin.editProduct");
    }

    public function update(Request $req, $id)
    {

    }

    public function removeProduct(Request $req)
    {

    }
}
