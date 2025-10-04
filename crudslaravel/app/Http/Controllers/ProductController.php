<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;
use App\Http\Requests\productCreate;
use Illuminate\Support\Facades\DB;



class ProductController extends Controller
{
    /**
     * Display a listing from database.
     */

     public function index()
    {
        // $product = Product::findOrFail($id); // or Product::where('id', $id)->first(); if i want one specific product
        $products=product::all();// or ->paginate(), ->orderBy(), etc.

        return view('products.product',compact('products'));

    }

    /**
     * Display a listing using database query.
     */
    public function indexdb()
    {
        $products = DB::table('products')->get(); // returns a collection

        // $singleProduct = DB::table('products')->where('id', 1)->first();
        return view('products.product',compact('products'));
    }

    /**
     * store data without request file
     */
    public function storedefault(Request $request)
    {
        $request->validate([
         'name'=>'required|string|max:255',
         'price'=>'required|numeric',
         'description'=>'nullable|string'
        ]);

        $product=product::create([
            'name'=> $request->name,
            'price'=> $request->price,
            'description'=> $request->description,
        ]);
        return back()->with('success','product added successefuly');
    }

    /**
     * Store data in database with requestfile
     */
    public function store(productCreate $request)
    {

        $product=product::create([
            'name'=> $request->name,
            'price'=> $request->price,
            'description'=> $request->description,
        ]);
        return back()->with('success','product added successefuly');
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        //
        $product=product::where(price<50);

        return view('products.product')->with('product');
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(ProductCreate $request, product $product)
    {
        //
         $product->update([
            'name'=> $request->name,
            'price'=> $request->price,
            'description'=> $request->description,
        ]);
        return back()->with('success','product updated successefuly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        //
        $product->delete();
        return back()->with('success','product deleted successefuly');

    }
}
