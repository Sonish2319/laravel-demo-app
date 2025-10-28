<?php

namespace App\Http\Controllers\System\Auth;

use App\Events\ResetPasswordEvent;
use App\Http\Controllers\Controller;
use App\Models\System\UserPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    protected $user, $userPassword;

    public function __construct(User $user, UserPassword $userPassword)
    {
        $this->user = $user;
        $this->userPassword = $userPassword;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // dd($request->all());
        $this->validator($request);
        $user = User::where('username', $request->username)->first();
        if (!$user) {
            return back()->withErrors(['username' => 'The provided username does not exist.']);
        }
        if (Auth::guard('web')->attempt($request->only('username', 'password'), $request->remember)) {
            $user->update(['failed_attempts' => 0, 'last_failed_attempt' => null]);

            if (!$user->is_password_set) {
                Auth::logout();
                return redirect()->route('login.setPasswordForm', ['userId' => $user->id]);
            }
            if (!$user->status) {
                Auth::logout();
                flash()->addError('Your account has been deactivated. Please contact Admin.');
                return back();
            }
            return redirect()->route('home.index');
        } else {
            // if ($request->id != 1) {
            // if ($request->username != 'admin') {
            $userWithId1 = User::find(1); // Fetch the user with ID 1
            if ($userWithId1 && $request->username != $userWithId1->username) {
                $lastAttemptTime = $user->last_failed_attempt;
                if ($user->failed_attempts >= 3) {
                    $user->update(['status' => false]);
                    flash()->addError('Your account has been blocked due to too many failed login attempts.');
                    return back();
                } elseif ($user->failed_attempts < 3 && $lastAttemptTime && now()->diffInHours($lastAttemptTime) >= 1) {
                    $user->update(['failed_attempts' => 0]);
                }
                $user->increment('failed_attempts');
                $user->update(['last_failed_attempt' => now()]);
                $remainingAttempts = 3 - $user->failed_attempts;

                if ($remainingAttempts > 0) {
                    flash()->addError("You have {$remainingAttempts} login attempt(s) left.");
                    return back();
                }
            }
            return $this->loginFailed();
        }
    }

    // We reach here when we press Forgot Password.
    public function resetPasswordForm()
    {
        return view('auth.resetPassword');
    }

    // We reach here when we put the mail address and press the reset button.
    public function resetPassword(Request $request)
    {
        if ($request->email) {
            $user = User::where('email', $request->input('email'))->first();
            $token = generateToken(10);

            if (isset($user)) {
                if ($user->updated_at && $user->updated_at->diffInMinutes(now()) < 2) {
                    return back()->with('error-login', 'You must wait at least 2 minutes before requesting another password reset.');
                }

                if ($user->updated_at) {
                    $remainingTime = 120 - $user->updated_at->diffInSeconds(now());

                    if ($remainingTime > 0) {
                        return back()->with([
                            'remainingTime' => $remainingTime,
                        ]);
                    }
                }

                if (isset($user)) {

                    $user->update([
                        'token' => $token,
                        'is_token_expired' => false,
                    ]);
                    event(new ResetPasswordEvent($user, $token));

                    return redirect()->route('login.form')->with('success', 'Password reset successfully. A confirmation email has been sent.');
                } else {
                    return back()->withErrors(['username_or_contact' => 'No user found with the given credentials.']);
                }
            } else {
                flash()->addError('User not found.');
                return redirect()->back();
            }
        }
    }

    //we reach here when link is pressed
    public function setNewPasswordForm(Request $request, $token)
    {
        $user = User::where('token', $token)->first();
        if ($user && $user->is_token_expired) {
            return view('error.404');
        }
        return view('auth.setupNewPassword', ['userId' => $user->id, 'token' => $token]);
    }

    //set new password
    public function setNewPassword(Request $request)
    {
        $user = User::where('token', $request->token)->first();
        if (!isset($user)) {
            flash()->addError('User not found.');
            return redirect()->back();
        }
        if ($this->isPasswordInHistory($user, $request->password)) {
            flash()->addError('New password cannot match any of the last 3 passwords.');
            return redirect()->back();
        }
        $newPassword = Hash::make($request->password);
        UserPassword::create([
            'user_id' => $user->id,
            'password' => $newPassword
        ]);
        $user->update([
            'password' => $newPassword,
            'is_password_set' => true,
            'is_token_expired' => true
        ]);
        return redirect()->route('login')->with('success', 'Password has been changed.');
    }

    //we reach here after the mail is sent for the new user for first time login password.
    public function setPasswordForm(Request $request)
    {
        $userId = $request->userId;
        return view('auth.setupPassword', compact('userId'));
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'userId' => 'required|exists:users,id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::find($request->userId);
        if (!$user) {
            return redirect()->back()->withErrors(['userId' => 'User not found.']);
        }

        $user->password = Hash::make($request->password);
        $user->is_password_set = true;
        $user->status = true;
        $user->save();

        return redirect()->route('login.form')->with('success', 'Password reset successfully. Please log in with your new password.');
    }

    protected function isPasswordInHistory(User $user, $newPassword)
    {
        $passwordHistory = UserPassword::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->pluck('password');
        foreach ($passwordHistory as $oldPassword) {
            if (Hash::check($newPassword, $oldPassword)) {
                return true;
            }
        }
        return false;
    }

    function validator(Request $request)
    {
        $rules = [
            'username' => 'required|max:191',
            'password' => 'required',
            'g-recaptcha-response' => 'required', // Add reCAPTCHA validation
        ];
        $messages = [
            'g-recaptcha-response.required' => 'Please complete the reCAPTCHA.'
        ];
        $request->validate($rules, $messages);
    }

    private function loginFailed()
    {
        return redirect()
            ->back()
            ->withInput()
            ->withErrors(['username' => 'These credentials do not match our records.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        return redirect()
            ->route('login.form')
            ->with('status', 'Admin has been logged out!');
    }
}
