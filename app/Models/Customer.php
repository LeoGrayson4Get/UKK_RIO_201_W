<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use HasFactory;

    protected $guard = 'customer';

    protected $fillable = [
        'customer_name',
        'username',
        'password',
        'address'
    ];

    protected $hidden = ['password'];

    protected $primaryKey = 'customer_id';

    public function transaction()
    {
        return $this->hasMany(Transaction::class, 'customer_id');
    }
}
