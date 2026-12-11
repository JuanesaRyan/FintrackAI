<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Budget extends Model { protected $fillable=['user_id','category_id','name','amount','period','start_date','end_date']; protected $casts=['amount'=>'decimal:2','start_date'=>'date','end_date'=>'date']; public function category(){return $this->belongsTo(Category::class);} }
