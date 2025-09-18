<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Order extends Model {
    use HasUlids,HasFactory;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['customer_id','status','subtotal','shipping','tax','total','shipping_address','billing_address','meta'];
    protected $casts = [
        'shipping_address'=>'array',
        'billing_address'=>'array',
        'meta'=>'array'
    ];

    public function items() { return $this->hasMany(OrderItem::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
