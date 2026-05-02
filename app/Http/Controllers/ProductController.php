<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function __construct()
{
    $this->middleware('auth');
}

   public function index(Request $request)
{
    $query = DB::table('products')
        ->join('companies', 'products.company_id', '=', 'companies.id')
        ->select('products.*', 'companies.company_name');

    if (!empty($request->keyword)) {
        $query->where('products.product_name', 'like', '%' . $request->keyword . '%');
    }

    if (!empty($request->company_id)) {
        $query->where('products.company_id', $request->company_id);
    }

    $products = $query->get();

    $companies = DB::table('companies')->get();

    return view('products.index', compact('products', 'companies'));
}

   public function destroy($id)
{
    DB::table('products')->where('id', $id)->delete();

    return redirect('/products');
}

public function create()
{
    $companies = DB::table('companies')->get();
    return view('products.create', compact('companies'));
}

public function store(Request $request)
{
    DB::table('products')->insert([
        'product_name' => $request->product_name,
        'price' => $request->price,
        'stock' => $request->stock,
        'company_id' => $request->company_id,
    ]);

    return redirect('/products');
}

public function edit($id)
{
    $product = DB::table('products')->where('id', $id)->first();
    $companies = DB::table('companies')->get();

    return view('products.edit', compact('product', 'companies'));
}

public function update(Request $request, $id)
{
    DB::table('products')
        ->where('id', $id)
        ->update([
            'product_name' => $request->product_name,
            'price' => $request->price,
            'stock' => $request->stock,
            'company_id' => $request->company_id,
        ]);

    return redirect('/products');
}

public function show($id)
{
    $product = DB::table('products')
        ->join('companies', 'products.company_id', '=', 'companies.id')
        ->select('products.*', 'companies.company_name')
        ->where('products.id', $id)
        ->first();

    return view('products.show', compact('product'));
}
}