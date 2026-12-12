<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Budget extends Model
{
    protected $fillable=['user_id','category_id','name','amount','period','start_date','end_date'];
    protected $casts=['amount'=>'decimal:2','start_date'=>'date','end_date'=>'date'];
    public function category(){return $this->belongsTo(Category::class);}

    /** Current period window (this week / month / year), clipped to the budget's start and end dates. */
    public function currentPeriod(): array
    {
        $unit = ['weekly' => 'week', 'yearly' => 'year'][$this->period] ?? 'month';
        $from = now()->startOf($unit); $to = now()->endOf($unit);
        if ($this->start_date && $this->start_date->gt($from)) $from = $this->start_date->copy()->startOfDay();
        if ($this->end_date && $this->end_date->lt($to)) $to = $this->end_date->copy()->endOfDay();
        return [$from, $to];
    }

    /** Sets $spent (expense in the current period) and $usage (percent of the limit). */
    public function withSpent(): static
    {
        [$from, $to] = $this->currentPeriod();
        $this->spent = $from->gt($to) ? 0 : (float) Transaction::where('user_id', $this->user_id)->where('type', 'expense')
            ->when($this->category_id, fn ($q) => $q->where('category_id', $this->category_id))
            ->whereBetween('transaction_date', [$from->toDateString(), $to->toDateString()])->sum('amount');
        $this->usage = $this->amount > 0 ? round($this->spent / $this->amount * 100) : 0;
        return $this;
    }
}
