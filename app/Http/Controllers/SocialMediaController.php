<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class SocialMediaController extends Controller
{
    public function postContent(Request $request)
    {
        $user = Auth::user();

        if ($user->pages_id == null && $user->account_token_fb == null && $user->account_id == null && $user->access_token_ig == null) {
            return back()->with('error', 'Please connect your social media accounts first.');
        }

        $request->validate([
            'caption' => 'required|string',
            'media' => 'required|file|mimes:jpg,jpeg,png,gif|max:10240',
        ]);

        $media = $request->file('media');
        if (!$media->isValid()) {
            return back()->with('error', 'There was an issue with the file upload.');
        }

        $mediaPath = $media->store('uploads', 'public');

        $pageId = $user->pages_id;;
        $accessToken = $user->account_token_fb;;
        $accountId = $user->account_id;;
        $accessTokenInstagram = $user->access_token_ig;;

        try {
            $facebookPostId = $this->uploadImageToFacebook($pageId, $accessToken, $media, $request->input('caption'));

            $instagramCreationId = $this->uploadMediaToInstagram($accountId, $accessTokenInstagram, $mediaPath, $request->input('caption'));
            $instagramMediaId = $this->publishToInstagram($accountId, $accessTokenInstagram, $instagramCreationId);

            Post::create([
                'user_id' => auth()->id(),
                'caption' => $request->input('caption'),
                'media_path' => $mediaPath,
                'facebook_post_id' => $facebookPostId,
                'instagram_media_id' => $instagramMediaId,
            ]);

            return back()->with('success', 'Post successfully published to Facebook and Instagram!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function uploadImageToFacebook($pageId, $accessToken, $image, $caption)
    {
        $response = Http::attach('source', file_get_contents($image), 'image.jpg')->post("https://graph.facebook.com/v17.0/{$pageId}/photos", [
            'caption' => $caption,
            'access_token' => $accessToken,
        ]);

        $responseBody = $response->json();

        if ($response->failed()) {
            abort(500, 'Facebook upload failed: ' . $responseBody['error']['message']);
        }

        return $responseBody['id'];
    }

    private function uploadMediaToInstagram($accountId, $accessToken, $mediaPath, $caption)
    {
        $mediaUrl = secure_asset('storage/' . $mediaPath);

        $response = Http::post("https://graph.facebook.com/v17.0/{$accountId}/media", [
            'image_url' => $mediaUrl,
            'caption' => $caption,
            'access_token' => $accessToken,
        ]);

        $responseBody = $response->json();

        if ($response->failed()) {
            abort(500, 'Instagram upload failed: ' . $responseBody['error']['message']);
        }

        return $responseBody['id'];
    }

    private function publishToInstagram($accountId, $accessToken, $creationId)
    {
        $response = Http::post("https://graph.facebook.com/v21.0/{$accountId}/media_publish", [
            'creation_id' => $creationId,
            'access_token' => $accessToken,
        ]);

        $responseBody = $response->json();

        if ($response->failed()) {
            abort(500, 'Instagram publish failed: ' . $responseBody['error']['message']);
        }

        return $responseBody['id'];
    }

}

