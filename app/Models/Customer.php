<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Customer extends Model {
    use HasUlids,HasFactory;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['name','email','phone','meta'];
    protected $casts = ['meta' => 'array'];

    public function orders() { return $this->hasMany(Order::class); }
}
