<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model
{
    /** Largest value a DECIMAL(15,2) money column holds. */
    public const MAX_AMOUNT = '9999999999999.99';

    protected $fillable = ['user_id', 'account_id', 'category_id', 'source_message_id', 'description', 'amount', 'type', 'transaction_date', 'notes', 'receipt_items'];
    protected $casts = ['amount' => 'decimal:2', 'transaction_date' => 'date', 'receipt_items' => 'array'];
    public function category(){return $this->belongsTo(Category::class);} public function account(){return $this->belongsTo(Account::class);} public function user(){return $this->belongsTo(User::class);}
}
