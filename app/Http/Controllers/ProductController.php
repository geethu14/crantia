<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productlist=Product::all();
        return view('products.list',compact('productlist'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'name' => 'required',
        'description' => 'required',
        'image' => 'image|mimes:jpg,png,jpeg'
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
                                 ->store('products', 'public');
    }

    Product::create($data);
    return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $data = Product::findOrFail($id);
          return view('products.edit',compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $data = $request->validate([
        'name' => 'required',
        'description' => 'required',
        'image' => 'image|mimes:jpg,png,jpeg'
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
                                 ->store('products', 'public');
    }



      // Find student
    $product = Product::findOrFail($id);

   

    // Update data
    $product->update($data);
    return redirect()->route('products.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $data =Product::find($id);

         // Delete profile photo from storage
    if ($data->image && Storage::disk('public')->exists($data->image)) {
        Storage::disk('public')->delete($data->image);
    }


        $data->delete();
    return redirect()->route('products.index');
    }
}
