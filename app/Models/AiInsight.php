<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AiInsight extends Model { protected $fillable=['user_id','title','content','insight_type','period_start','period_end']; }
