<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminActivityLog extends Model {
 protected $fillable=['user_id','store_id','action','reason','metadata'];
 protected $casts=['metadata'=>'array'];
 public function actor(){return $this->belongsTo(User::class,'user_id');}
 public function store(){return $this->belongsTo(Store::class);}
 public static function record(string $action, ?int $actor=null, ?int $store=null, ?string $reason=null, array $metadata=[]): self {return static::create(['action'=>$action,'user_id'=>$actor,'store_id'=>$store,'reason'=>$reason,'metadata'=>$metadata]);}
}
