<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OAuthController extends Controller
{
    public function redirectToInstagram()
    {
        $clientId = config('services.facebook.client_id'); // Use Facebook App ID
        $redirectUri = config('services.instagram.redirect'); // Instagram redirect URI
        $scopes = 'instagram_basic,instagram_manage_insights,instagram_content_publish'; // Update to include Instagram related permissions

        $authUrl = "https://www.facebook.com/v17.0/dialog/oauth?client_id={$clientId}&redirect_uri={$redirectUri}&scope={$scopes}&response_type=code";

        return redirect($authUrl);
    }

    public function redirectToFacebook()
    {
        $clientId = config('services.facebook.client_id');
        $redirectUri = config('services.facebook.redirect');
        // Updated permissions to include pages_manage_posts and pages_show_list
        $scopes = 'pages_show_list, pages_manage_posts, pages_read_engagement';

        $authUrl = "https://www.facebook.com/v21.0/dialog/oauth?client_id={$clientId}&redirect_uri={$redirectUri}&scope={$scopes}&response_type=code";

        return redirect($authUrl);
    }

    public function handleInstagramCallback(Request $request)
    {
        $code = $request->input('code');
        if (!$code) {
            return redirect()->route('create')->with('error', 'Authorization failed.');
        }

        // Use Facebook's App credentials for Instagram access
        $clientId = config('services.facebook.client_id');
        $clientSecret = config('services.facebook.client_secret');
        $redirectUri = config('services.instagram.redirect');

        // Step 1: Exchange Facebook code for Facebook User Access Token
        $response = Http::get('https://graph.facebook.com/v17.0/oauth/access_token', [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'code' => $code,
        ]);

        $data = $response->json();
        $user = User::find(Auth::id());

        if (isset($data['access_token'])) {
            $userAccessToken = $data['access_token'];

            // Step 2: Use Facebook User Access Token to get Instagram Access Token
            $instagramResponse = Http::get('https://graph.facebook.com/v17.0/me/accounts', [
                'access_token' => $userAccessToken,
            ]);

            $instagramData = $instagramResponse->json();

            if (isset($instagramData['data']) && count($instagramData['data']) > 0) {
                $pageId = $user->pages_id;

                $instagramDataJSON = $instagramData['data'][0];
                $pageId = $instagramDataJSON['id'];

                // Step 2: Use Facebook User Access Token to get Instagram Access Token
                $instagramAccount = Http::get('https://graph.facebook.com/v17.0/' . $pageId, [
                    'fields' => 'instagram_business_account',
                    'access_token' => $userAccessToken,
                ]);

                $accountIdData = $instagramAccount->json();

                $accountId = $accountIdData['instagram_business_account']['id'];
                // // Assuming the first Instagram account is the one you want (adjust as needed)
                // $instagramAccount = $instagramData['data'][0];

                // // Use the Instagram Account's access token (use its access token for Instagram actions)
                // $instagramAccessToken = $instagramAccount['access_token'];

                // Store the Instagram access token for the user
                $user->update(['access_token_ig' => $userAccessToken, 'account_id' => $accountId]);

                return redirect()->route('create')->with('success', 'Instagram account connected.');
            } else {
                return redirect()->route('create')->with('error', 'No Instagram accounts found for this user.');
            }
        }

        return redirect()->route('create')->with('error', 'Failed to get User Access Token.');
    }

    public function handleFacebookCallback(Request $request)
    {
        $code = $request->input('code');
        if (!$code) {
            return redirect()->route('create')->with('error', 'Authorization failed.');
        }

        $clientId = config('services.facebook.client_id');
        $clientSecret = config('services.facebook.client_secret');
        $redirectUri = config('services.facebook.redirect');

        // Exchange code for User access token
        $response = Http::get('https://graph.facebook.com/v17.0/oauth/access_token', [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'code' => $code,
        ]);

        $data = $response->json();
        if (isset($data['access_token'])) {
            $userAccessToken = $data['access_token'];

            // Step 2: Fetch the pages the user manages using the User Access Token
            $pagesResponse = Http::get('https://graph.facebook.com/v17.0/me/accounts', [
                'access_token' => $userAccessToken,
            ]);

            $pagesData = $pagesResponse->json();
            if (isset($pagesData['data']) && count($pagesData['data']) > 0) {
                // Assuming the first page is the one we want (adjust logic as needed)
                $page = $pagesData['data'][0];

                // Now we have the Page Access Token for the selected page
                $pageAccessToken = $page['access_token'];
                $pageId = $page['id'];

                // Store the Page Access Token for the user or perform other actions
                $user = User::find(Auth::id());
                $user->update(['account_token_fb' => $pageAccessToken, 'pages_id' => $pageId]);

                return redirect()->route('create')->with('success', 'Facebook Page connected.');
            } else {
                return redirect()->route('create')->with('error', 'No pages found for this user.');
            }
        }

        return redirect()->route('create')->with('error', 'Failed to get User Access Token.');
    }
}
