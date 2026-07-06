<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'payment_method',
        'amount',
    ];

    public function amount() {
        return "$" . (int)$this->amount;
    }

}
