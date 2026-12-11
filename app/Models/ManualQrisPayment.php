<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ManualQrisPayment extends Model {
 protected $guarded=['id']; protected $casts=['deadline'=>'datetime','paid_at'=>'datetime'];
 public function order(){return $this->belongsTo(Order::class);}
}
