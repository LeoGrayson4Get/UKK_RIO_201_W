<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'product_name',
        'product_image',
        'product_price',
        'product_description',
        'product_stock',
        'product_expire',
        'availability_status'
    ];

    protected $primaryKey = 'product_code';
    public $incrementing = true;
    protected $keyType = 'int';

    public function transaction_detail()
    {
        return $this->hasMany(TransactionDetail::class, 'product_code');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
