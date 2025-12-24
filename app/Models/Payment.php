<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['payment_name'];

    protected $primaryKey = 'payment_id';

    public function transaction()
    {
        return $this->hasMany(Transaction::class, 'payment_id');
    }
}
