<?php
namespace App\Http\Controllers;
use App\Models\{Transaction,Budget,SavingGoal};
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function index(Request $request){$user=$request->user(); $from=$request->date('from') ?: now()->startOfMonth(); $to=$request->date('to') ?: now()->endOfMonth(); $query=$user->transactions()->whereBetween('transaction_date',[$from,$to]); $income=(clone $query)->where('type','income')->sum('amount'); $expense=(clone $query)->where('type','expense')->sum('amount'); return view('dashboard.index',['balance'=>$user->account->initial_balance+$user->transactions()->where('type','income')->sum('amount')-$user->transactions()->where('type','expense')->sum('amount'),'income'=>$income,'expense'=>$expense,'net'=>$income-$expense,'messages'=>$user->chatMessages()->latest()->take(12)->get(),'transactions'=>$query->with('category')->latest('transaction_date')->take(8)->get(),'budgets'=>$user->budgets()->with('category')->whereDate('start_date','<=',$to)->where(function($q)use($from){$q->whereNull('end_date')->orWhereDate('end_date','>=',$from);})->get(),'goals'=>$user->savingGoals()->where('status','active')->get(),'from'=>$from->format('Y-m-d'),'to'=>$to->format('Y-m-d')]);}
}
