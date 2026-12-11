<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class QrisReturn extends Model {
 protected $guarded=['id']; protected $casts=['refund_items'=>'array','refund_destination'=>'encrypted:array','resolved_at'=>'datetime','return_received_at'=>'datetime'];
 public function sellerOrder(){return $this->belongsTo(SellerOrder::class);}
}
