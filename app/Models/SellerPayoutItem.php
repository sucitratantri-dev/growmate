<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SellerPayoutItem extends Model {
 protected $guarded=['id'];
 public function sellerOrder(){return $this->belongsTo(SellerOrder::class);}
 public function sellerPayout(){return $this->belongsTo(SellerPayout::class);}
}
