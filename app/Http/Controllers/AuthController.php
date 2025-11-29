<?php

namespace App\Http\Controllers;

use App\Enums\UserTypeEnum;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    // عرض صفحة التسجيل
    public function register(): View
    {
        return view('auth.register');
    }

    // معالجة إنشاء الحساب
    public function signup(RegisterRequest $request): RedirectResponse
            {
        $user = new User($request->validated());
        // النوع يأتي من الريكوست مباشرة
        // إذا أردت فرض نوع معين، أضف شرط هنا
        if($user->save()){
            if ($user->type == UserTypeEnum::MANAGER->value) {
                return redirect()->route('manager.dashboard')->with(['m-color' => 'success', 'message' => 'تم تسجيل المدير بنجاح', 'm-dir' => 'ltr']);
            } elseif ($user->type == UserTypeEnum::OWNER->value) {
                return redirect()->route('ownr.dashboard')->with(['m-color' => 'success', 'message' => 'تم تسجيل المالك بنجاح', 'm-dir' => 'ltr']);
            } else {
                return redirect('/login')->with(['m-color' => 'success', 'message' => 'Your registration was successful', 'm-dir' => 'ltr']);
            }
        } else {
            return redirect()->back()->with(['m-color' => 'danger', 'message' => 'failed to register', 'm-dir' => 'ltr']);
        }
            }

    // عرض صفحة تسجيل الدخول
    public function login(): View
    {
        return view('auth.login');
    }

    // معالجة تسجيل الدخول
    public function authenticate(LoginRequest $request): RedirectResponse
    {
        if (Auth::attempt($request->validated())) {
            $request->session()->regenerate();
            $userType = Auth::user()->type;
            if ($userType == UserTypeEnum::MANAGER->value) {
                return redirect()->route('manager.dashboard');
            } elseif ($userType == UserTypeEnum::OWNER->value) {
                return redirect()->route('ownr.dashboard');
            } else {
                return redirect('/');
            }
        }

        return back()->withErrors([
            'phone' => 'The provided credentials do not match our records.',
        ])->onlyInput('phone');
    }

    // تسجيل الخروج
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'تم تسجيل الخروج بنجاح.');
    }
}
