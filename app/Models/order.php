<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class order extends Model
{
    use HasFactory;
    //   protected $fillable = [
    //     'receipt',
    //     'amount',
    //     'currency',
    //     'status',
    //     'user_id',
    // ];

    public function orderItem():HasMany{
        return $this->hasMany(OrderItem::class,"order_id","id");

    } 
    
    public function users():HasOne{
        return $this->hasOne(User::class,"id","user_id");
    }

    
    
}
