<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Product extends Model {
    use HasUlids, HasFactory;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['sku','name','description','price','quantity','metadata'];
    protected $casts = ['metadata' => 'array'];
}
