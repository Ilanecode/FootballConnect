<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    private const MAX_PHOTOS = 30;

    public function index()
    {
        $profile = Auth::user()->playerProfile;
        $photos  = Photo::where('player_profile_id', $profile->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('player.photos.index', compact('photos'));
    }

    public function store(Request $request)
    {
        $profile     = Auth::user()->playerProfile;
        $photosCount = Photo::where('player_profile_id', $profile->id)->count();

        $request->validate([
            'photos'   => 'required|array|min:1|max:10',
            'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'caption'  => 'nullable|string|max:200',
        ]);

        if ($photosCount >= self::MAX_PHOTOS) {
            return redirect()->back()
                ->with('error', 'Vous avez atteint la limite de ' . self::MAX_PHOTOS . ' photos.');
        }

        $uploadedCount = 0;

        foreach ($request->file('photos') as $photo) {
            if ($photosCount + $uploadedCount >= self::MAX_PHOTOS) {
                break;
            }

            // 'local' (pas 'public') : le fichier n'est PAS accessible par une URL directe.
            // Laravel 11+ range storage/app/private par défaut sur ce disque.
            $path = $photo->store('photos/players/' . $profile->id, 'local');

            Photo::create([
                'player_profile_id' => $profile->id,
                'path'              => $path,
                'caption'           => $request->caption,
            ]);

            $uploadedCount++;
        }

        return redirect()->back()
            ->with('success', "{$uploadedCount} photo(s) ajoutée(s) avec succès.");
    }

    /**
     * Sert le fichier photo après vérification d'autorisation.
     * Remplace toute utilisation de Storage::url() / asset('storage/...') dans les vues.
     */
    public function serve(int $id)
    {
        $photo   = Photo::findOrFail($id);
        $profile = $photo->playerProfile;

        $isOwner = Auth::check() && Auth::id() === $profile->user_id;

        // Même règle de visibilité que PlayerProfileController@show :
        // propriétaire OU profil actuellement Premium.
        if (! $isOwner && ! $profile->isCurrentlyPremium()) {
            abort(403);
        }

        if (! Storage::disk('local')->exists($photo->path)) {
            abort(404);
        }

        return Storage::disk('local')->response($photo->path);
    }

    public function destroy(int $id)
    {
        $profile = Auth::user()->playerProfile;
        $photo   = Photo::where('id', $id)
            ->where('player_profile_id', $profile->id)
            ->firstOrFail();

        if (Storage::disk('local')->exists($photo->path)) {
            Storage::disk('local')->delete($photo->path);
        }

        $photo->delete();

        return redirect()->back()->with('success', 'Photo supprimée.');
    }
}