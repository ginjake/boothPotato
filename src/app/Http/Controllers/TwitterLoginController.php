<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TwitterLoginController extends Controller
{
    public function redirectToProvider()
    {
        return Socialite::driver('twitter')->redirect();
    }

    public function handleProviderCallback(Request $request)
    {
        try {
            $twitterUser = Socialite::driver('twitter')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['twitter' => 'ログインに失敗しました。再度お試しください。']);
        } finally {
            $request->session()->forget('oauth.temp');
        }

        if (!preg_match('/^[0-9]{1,20}$/D', (string) $twitterUser->getId())) {
            return redirect()->route('login')->withErrors(['twitter' => 'ユーザー情報を取得できませんでした。']);
        }

        $user = User::updateOrCreate(
            ['twitterId' => $twitterUser->getId()],
            [
                'nickName' => $twitterUser->getNickname(),
                'name' => $twitterUser->getName(),
                'avatar' => $twitterUser->getAvatar(),
            ]
        );

        Auth::login($user);
        $request->session()->regenerateToken();
        return redirect()->to('/home');
    }
}
