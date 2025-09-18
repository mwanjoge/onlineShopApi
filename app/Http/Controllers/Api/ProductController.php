<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $req) {
        $q = Product::query();
        if ($req->q) {
            $q->where('name','like','%'.$req->q.'%');
        }
        return response()->json($q->paginate(12));
    }

    public function show(Product $product) {
        return response()->json($product);
    }
}
