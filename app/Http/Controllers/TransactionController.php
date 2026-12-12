<?php
namespace App\Http\Controllers;
use App\Models\{Transaction,Category};
use Illuminate\Http\Request;
class TransactionController extends Controller
{
    public function index(Request $r){$q=$r->user()->transactions()->with('category')->latest('transaction_date'); if($r->filled('search'))$q->whereRaw('LOWER(description) LIKE ?',['%'.mb_strtolower($r->search).'%']); if($r->filled('type'))$q->where('type',$r->type); if($r->filled('from'))$q->whereDate('transaction_date','>=',$r->from); if($r->filled('to'))$q->whereDate('transaction_date','<=',$r->to); return view('transactions.index',['transactions'=>$q->paginate(15)->withQueryString(),'filters'=>$r->only(['search','type','from','to'])]);}
    public function show(Request $r, Transaction $transaction){abort_unless($transaction->user_id === $r->user()->id, 403); return view('transactions.show', compact('transaction'));}
    public function create(Request $r){return view('transactions.form',['transaction'=>new Transaction,'categories'=>$this->categories($r)]);}
    public function store(Request $r){$data=$this->validateData($r); $this->validateCategory($r,$data); $data['user_id']=$r->user()->id; $data['account_id']=$r->user()->account->id; $r->user()->transactions()->create($data); return redirect()->route('transactions.index')->with('success','Transaksi berhasil disimpan.');}
    public function edit(Request $r,Transaction $transaction){abort_unless($transaction->user_id===$r->user()->id,403); return view('transactions.form',compact('transaction')+['categories'=>$this->categories($r)]);}
    public function update(Request $r,Transaction $transaction){abort_unless($transaction->user_id===$r->user()->id,403); $data=$this->validateData($r); $this->validateCategory($r,$data); $transaction->update($data); return redirect()->route('transactions.index')->with('success','Transaksi diperbarui.');}
    public function destroy(Request $r,Transaction $transaction){abort_unless($transaction->user_id===$r->user()->id,403); $transaction->delete(); return back()->with('success','Transaksi dihapus.');}
    private function categories(Request $r){return Category::whereNull('user_id')->orWhere('user_id',$r->user()->id)->orderBy('type')->orderBy('name')->get();}
    private function validateData(Request $r){return $r->validate(['description'=>'required|string|max:255','amount'=>'required|numeric|min:0.01|max:'.Transaction::MAX_AMOUNT,'type'=>'required|in:income,expense','category_id'=>'nullable|exists:categories,id','transaction_date'=>'required|date','notes'=>'nullable|string|max:2000']);}
    private function validateCategory(Request $r,array $data): void { if (empty($data['category_id'])) return; $category=Category::find($data['category_id']); if (!$category || ($category->user_id && $category->user_id !== $r->user()->id) || $category->type !== $data['type']) abort(422,'Kategori tidak sesuai dengan tipe transaksi.'); }
}
