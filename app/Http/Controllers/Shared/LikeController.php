<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'likeable_id' => 'required|integer',
            'likeable_type' => 'required|string|in:App\Models\Video,App\Models\Photo',
        ]);

        $userId = Auth::id();

        $like = Like::where('user_id', $userId)
            ->where('likeable_id', $request->likeable_id)
            ->where('likeable_type', $request->likeable_type)
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => $userId,
                'likeable_id' => $request->likeable_id,
                'likeable_type' => $request->likeable_type,
            ]);
            $liked = true;

            // Send notification to the media owner
            $modelClass = $request->likeable_type;
            $media = $modelClass::find($request->likeable_id);
            if ($media && $media->playerProfile && $media->playerProfile->user) {
                $mediaType = $request->likeable_type === 'App\Models\Video' ? 'vidéo' : 'photo';
                // Avoid notifying if user likes their own media
                if ($media->playerProfile->user->id !== $userId) {
                    $media->playerProfile->user->notify(new \App\Notifications\MediaLiked(Auth::user(), $mediaType));
                }
            }
        }

        $likesCount = Like::where('likeable_id', $request->likeable_id)
            ->where('likeable_type', $request->likeable_type)
            ->count();

        return response()->json([
            'liked' => $liked,
            'likes_count' => $likesCount
        ]);
    }
}
