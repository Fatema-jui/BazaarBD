<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded=[];

    public function seller(){
        return $this->belongsTo(Seller::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function reviews(){
        return $this->hasMany(Review::class);
    }

    public function orderItem(){
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists(){
        return $this->hasMany(Wishlist::class);
    }
}
