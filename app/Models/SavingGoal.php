<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SavingGoal extends Model { protected $fillable=['user_id','name','target_amount','current_amount','target_date','status']; protected $casts=['target_amount'=>'decimal:2','current_amount'=>'decimal:2','target_date'=>'date']; public function getProgressAttribute(){return min(100, $this->target_amount ? ($this->current_amount/$this->target_amount)*100 : 0);} }
