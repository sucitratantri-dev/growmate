<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SellerPayout extends Model {
 protected $guarded=['id']; protected $casts=['destination'=>'encrypted:array','paid_at'=>'datetime'];
 public function store(){return $this->belongsTo(Store::class);}
 public function items(){return $this->hasMany(SellerPayoutItem::class);}
}
