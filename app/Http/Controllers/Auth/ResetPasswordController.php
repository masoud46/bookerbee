<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;


	/**
	 * Display the password reset view for the given token.
	 *
	 * If no token is present, display the link request form.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
	 */
	public function showResetForm(Request $request) {
		$token = $request->route()->parameter('token');

		// Validate the token
		$tokenData = DB::table('password_resets')
			->where('email', $request->email)
			->where('token', $token)
			->first();
		// Redirect the user back to the password reset request form if the token is invalid
		if (!$tokenData) return view('auth.passwords.email');

		$now = Carbon::now();
		$time = Carbon::parse($tokenData->created_at)
			->addMinutes(config('project.token_expiration_time'));

		$expired = $time->lessThan($now);

		if ($expired) {
			$timezone = Auth::check() ? Auth::user()->timezone : config('project.default_timezone');
			$time = $time->setTimezone($timezone);

			$responseCode = 410;
			$title = __('Expired link');
			$icon = 'fas fa-hourglass';
			$message = __('The provided link is expired on :date at :time.', [
				'date' => $time->translatedFormat('l j F Y'),
				'time' => $time->translatedFormat('H:i:s'),
			]);

			return response()->view('information', [
				'title' => $title,
				'icon' => $icon,
				'message' => $message,
			], $responseCode);
		}

		return view('auth.passwords.reset')->with(
			['token' => $token, 'email' => $request->email]
		);
	}


}
