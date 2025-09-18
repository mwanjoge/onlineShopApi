<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller {
    public function store(Request $req, Order $order) {
        $req->validate([
            'amount'=>'required|numeric|min:0.01',
            'method'=>'required|string',
            'note'=>'nullable|string',
        ]);

        if ($order->status !== 'pending') {
            return response()->json(['error'=>'Only pending orders can be paid'], 422);
        }

        DB::beginTransaction();
        try {
            $order->payments()->create([
                'provider'=>'manual',
                'status'=>'success',
                'amount'=>$req->amount,
                'payload'=>['method'=>$req->method,'note'=>$req->note,'user'=>auth()->id()],
            ]);

            $order->status = 'paid';
            $order->save();

            foreach ($order->items as $item) {
                $product = $item->product_id ? \App\Models\Product::find($item->product_id) : null;
                if ($product) {
                    $product->decrement('quantity', $item->quantity);
                }
            }

            DB::commit();

            return response()->json(['message'=>'Payment recorded','order_id'=>$order->id,'status'=>$order->status]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error'=>$e->getMessage()], 500);
        }
    }
}
