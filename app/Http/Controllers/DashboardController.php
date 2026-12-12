<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
class DashboardController extends Controller
{
    public function index(Request $request){$user=$request->user();
        // Invalid ?from / ?to (e.g. ?from=abc) fall back to the current month instead of a 500.
        $dates=Validator::make($request->only('from','to'),['from'=>'date','to'=>'date'])->valid();
        $from=isset($dates['from'])?Carbon::parse($dates['from'])->startOfDay():now()->startOfMonth(); $to=isset($dates['to'])?Carbon::parse($dates['to'])->endOfDay():now()->endOfMonth(); if($to->lt($from)){[$from,$to]=[$to->copy()->startOfDay(),$from->copy()->endOfDay()];}
        $query=$user->transactions()->whereBetween('transaction_date',[$from,$to]); $income=(clone $query)->where('type','income')->sum('amount'); $expense=(clone $query)->where('type','expense')->sum('amount'); return view('dashboard.index',['balance'=>$user->account->initial_balance+$user->transactions()->where('type','income')->sum('amount')-$user->transactions()->where('type','expense')->sum('amount'),'income'=>$income,'expense'=>$expense,'net'=>$income-$expense,'messages'=>$user->chatMessages()->latest()->take(12)->get(),'transactions'=>$query->with('category')->latest('transaction_date')->take(8)->get(),'budgets'=>$user->budgets()->with('category')->whereDate('start_date','<=',$to)->where(function($q)use($from){$q->whereNull('end_date')->orWhereDate('end_date','>=',$from);})->get()->each->withSpent(),'goals'=>$user->savingGoals()->where('status','active')->get(),'from'=>$from->format('Y-m-d'),'to'=>$to->format('Y-m-d')]);}
}
