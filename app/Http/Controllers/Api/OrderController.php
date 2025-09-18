<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller {
    public function checkout(Request $req) {
        $req->validate([
            'items'=>'required|array|min:1',
            'customer.name'=>'required|string',
            'customer.email'=>'nullable|email',
        ]);

        $itemsData = [];
        $subtotal = 0;

        foreach ($req->items as $i) {
            $product = Product::findOrFail($i['product_id']);
            $qty = max(1, (int)($i['quantity'] ?? 1));
            if ($product->quantity < $qty) {
                return response()->json(['error'=>'Insufficient stock for '.$product->name], 422);
            }
            $line = $product->price * $qty;
            $itemsData[] = [
                'product_id'=>$product->id,
                'product_name'=>$product->name,
                'unit_price'=>$product->price,
                'quantity'=>$qty,
                'line_total'=>$line,
            ];
            $subtotal += $line;
        }

        DB::beginTransaction();
        try {
            $customer = Customer::firstOrCreate(
                ['email'=>$req->input('customer.email')],
                ['name'=>$req->input('customer.name'), 'phone'=>$req->input('customer.phone','')]
            );

            $order = Order::create([
                'customer_id'=>$customer->id,
                'status'=>'pending',
                'subtotal'=>$subtotal,
                'shipping'=>0,
                'tax'=>0,
                'total'=>$subtotal,
            ]);

            foreach ($itemsData as $it) {
                $order->items()->create($it);
            }

            DB::commit();

            return response()->json([
                'message'=>'Order created',
                'order_id'=>$order->id,
                'status'=>$order->status,
                'total'=>$order->total,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error'=>$e->getMessage()], 500);
        }
    }

    public function index(Request $req) {
        return response()->json(Order::with('items','customer')->paginate(12));
    }

    public function show(Order $order) {
        return response()->json($order->load('items','customer','payments'));
    }
}
