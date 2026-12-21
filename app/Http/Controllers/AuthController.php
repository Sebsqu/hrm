<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgetPassword;
class AuthController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Auth/Auth', [
            'resetErrorToken' => $request->session()->get('resetErrorToken') ?? null,
            'resetSuccess' => $request->session()->get('resetSuccess') ?? null
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:10', 'max:25', 'regex:/^(?=.*\p{Ll})(?=.*\p{Lu})(?=.*\d)(?=.*[\p{P}\p{S}]).{10,25}$/u'],
        ]);

        if(!Auth::attempt($credentials, $request->boolean('remember')))
        {
            throw ValidationException::withMessages([
                'error' => 'Nieprawidłowy e-mail lub hasło.'
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function forgetPassword(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if(!$user){
            throw ValidationException::withMessages([
                'resetError' => 'Użytkownik o podanym adresie e-mail nie istnieje.'
            ]);
        }

        $user->forget_password_token = Str::random(60);
        $user->forget_password_token_expires_at = now()->addHours(2);
        $user->save();

        Mail::to($user->email)->send(new ForgetPassword($user->forget_password_token));

        return redirect()->back();
    }   

    public function showForgetPasswordForm($token){
        $user = User::where('forget_password_token', $token)->first();
        
        if(!$user || $user->forget_password_token_expires_at < now()){
            return redirect('/')->with('resetErrorToken', 'Nieprawidłowy lub wygasły token.');
        } 

        return Inertia::render('Auth/ForgetPassword', [
            'email' => $user->email,
            'token' => $user->forget_password_token,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'token' => ['required'],
            'password' => ['required', 'string', 'confirmed', 'min:10', 'max:25', 'regex:/^(?=.*\p{Ll})(?=.*\p{Lu})(?=.*\d)(?=.*[\p{P}\p{S}]).{10,25}$/u'],
        ]);

        $user = User::where('email', $request->email)->where('forget_password_token', $request->token)->first();
        
        if(!$user || $user->forget_password_token_expires_at < now()){
            return redirect('/')->with('resetErrorToken', 'Nieprawidłowy lub wygasły token.');
        } 

        $user->password = bcrypt($request->password);
        $user->forget_password_token = null;
        $user->forget_password_token_expires_at = null;
        $user->save();

        return redirect('/')->with('resetSuccess', 'Hasło zostało zresetowane pomyślnie.');    
    }   
}
