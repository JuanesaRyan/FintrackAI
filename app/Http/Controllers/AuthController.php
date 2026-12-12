<?php
namespace App\Http\Controllers;
use App\Models\{User,Account,Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Hash,RateLimiter};
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(){return view('auth.login');}
    public function login(Request $request){$data=$request->validate(['email'=>'required|email','password'=>'required']);
        // Brute-force guard: 5 failed attempts per email + IP per minute.
        $key='login:'.Str::lower($data['email']).'|'.$request->ip();
        if(RateLimiter::tooManyAttempts($key,5)){return back()->withErrors(['email'=>'Terlalu banyak percobaan masuk. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.'])->onlyInput('email');}
        if(Auth::attempt($data,$request->boolean('remember'))){RateLimiter::clear($key); $request->session()->regenerate(); return redirect()->intended('dashboard');}
        RateLimiter::hit($key,60); return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');}
    public function showRegister(){return view('auth.register');}
    public function register(Request $request){$data=$request->validate(['name'=>'required|string|max:100','email'=>'required|email|max:100|unique:users','password'=>['required','confirmed',Password::min(8)->mixedCase()->numbers()->symbols()]]); $user=DB::transaction(function()use($data){$user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]); $user->account()->create(); Category::ensureDefaults(); return $user;}); Auth::login($user); $request->session()->regenerate(); return redirect()->route('dashboard')->with('success','Selamat datang di FinTrack AI.');}
    public function logout(Request $request){Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/');}
}
