<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{

    public function index(){
return view('login');

    }
    public function authenticate(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if ($validator->fails()) {
        return redirect()->route('account.login')
            ->withInput()
            ->withErrors($validator);
    }

    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        $user = Auth::user();

        // Check if the user is approved
        if ($user->status !== 'approved') {
            Auth::logout(); // Logout the user immediately
            return redirect()->route('account.login')->with('error', 'Your account is pending approval by the admin.');
        }

        // Check the role and redirect accordingly
        if ($user->role === 'trainer') {
            return redirect()->route('trainer.dashboard');
        } elseif ($user->role === 'customer') {
            return redirect()->route('account.dashboard'); // Customer's dashboard
        } else {
            Auth::logout();
            return redirect()->route('account.login')->with('error', 'Unauthorized access.');
        }
    } else {
        return redirect()->route('account.login')->with('error', 'Either email or password is incorrect.');
    }
}

public function register(   ){



return view('register');


}
 public function processregister(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed',
        'name' => 'required',
        'password_confirmation' => 'required',
    ]);

    if ($validator->passes()) {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'customer';
        $user->status = 'pending'; // Add this line to set user as pending
        $user->save();

        return redirect()->route('account.login')->with('success', 'Registration successful! Please wait for admin approval.');
    } else {
        return redirect()->route('account.register')
            ->withInput()
            ->withErrors($validator);
    }
}


 public function logout() {

    Auth::logout();
    return redirect()->route('account.login');
 }

}
