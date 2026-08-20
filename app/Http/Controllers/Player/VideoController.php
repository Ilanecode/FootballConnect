<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use getID3;

class VideoController extends Controller
{
    private const WEEKLY_VIDEO_LIMIT = 5;
    private const MAX_VIDEO_DURATION_SECONDS = 30;

    public function index()
    {
        $profile = Auth::user()->playerProfile;
        $videos  = Video::where('player_profile_id', $profile->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('player.videos.index', compact('videos'));
    }

    public function create()
    {
        $profile = Auth::user()->playerProfile;

        if ($this->weeklyVideoCount($profile->id) >= self::WEEKLY_VIDEO_LIMIT) {
            return redirect()->route('player.videos.index')
                ->with('error', 'Vous avez atteint la limite de ' . self::WEEKLY_VIDEO_LIMIT . ' vidéos cette semaine. Réessayez la semaine prochaine.');
        }

        return view('player.videos.create');
    }

    public function store(Request $request)
    {
        $profile = Auth::user()->playerProfile;

        if ($this->weeklyVideoCount($profile->id) >= self::WEEKLY_VIDEO_LIMIT) {
            return redirect()->route('player.videos.index')
                ->with('error', 'Limite de ' . self::WEEKLY_VIDEO_LIMIT . ' vidéos par semaine atteinte. Réessayez la semaine prochaine.');
        }

        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'video_type'  => 'required|in:upload,youtube',
            'video_file'  => 'required_if:video_type,upload|file|mimes:mp4,mov,avi,webm|max:204800',
            'youtube_url' => 'required_if:video_type,youtube|nullable|url|max:255',
            'category'    => 'required|in:Match,Entrainement,Compilation,But,Passe décisive,Défense,Autre',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $videoPath     = null;
        $youtubeUrl    = null;
        $thumbnailPath = null;

        if ($request->video_type === 'upload') {
            $file = $request->file('video_file');

            $duration = $this->getVideoDuration($file->getRealPath());

            if ($duration === null) {
                return back()->withErrors(['video_file' => "Impossible de lire la durée de la vidéo. Le fichier est peut-être corrompu."])->withInput();
            }

            if ($duration > self::MAX_VIDEO_DURATION_SECONDS) {
                return back()->withErrors(['video_file' => 'La vidéo dépasse la durée maximale autorisée de ' . self::MAX_VIDEO_DURATION_SECONDS . ' secondes (durée détectée : ' . round($duration) . 's).'])->withInput();
            }

            // 'local' : fichier privé, jamais accessible par URL directe (storage/app/private)
            $videoPath = $file->store('videos/players/' . $profile->id, 'local');
        } else {
            $youtubeUrl = $request->youtube_url;
        }

        if ($request->hasFile('thumbnail')) {
            // La miniature reste sur 'public' : c'est un teaser, pas le contenu payant lui-même.
            // Si vous préférez la masquer aussi tant que le profil n'est pas Premium, dites-le moi.
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails/videos', 'public');
        }

        Video::create([
            'player_profile_id' => $profile->id,
            'title'             => $request->title,
            'description'       => $request->description,
            'video_path'        => $videoPath,
            'youtube_url'       => $youtubeUrl,
            'video_type'        => $request->video_type,
            'category'          => $request->category,
            'thumbnail'         => $thumbnailPath,
            'is_approved'       => false,
            'views_count'       => 0,
        ]);

        return redirect()->route('player.videos.index')
            ->with('success', 'Vidéo soumise avec succès. Elle sera visible après validation par notre équipe.');
    }

    public function edit(int $id)
    {
        $profile = Auth::user()->playerProfile;
        $video   = Video::where('id', $id)
            ->where('player_profile_id', $profile->id)
            ->firstOrFail();

        return view('player.videos.edit', compact('video'));
    }

    public function update(Request $request, int $id)
    {
        $profile = Auth::user()->playerProfile;
        $video   = Video::where('id', $id)
            ->where('player_profile_id', $profile->id)
            ->firstOrFail();

        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'category'    => 'required|in:Match,Entrainement,Compilation,But,Passe décisive,Défense,Autre',
        ]);

        $video->update([
            'title'       => $request->title,
            'description' => $request->description,
            'category'    => $request->category,
        ]);

        return redirect()->route('player.videos.index')
            ->with('success', 'Vidéo mise à jour.');
    }

    public function destroy(int $id)
    {
        $profile = Auth::user()->playerProfile;
        $video   = Video::where('id', $id)
            ->where('player_profile_id', $profile->id)
            ->firstOrFail();

        if ($video->video_path && Storage::disk('local')->exists($video->video_path)) {
            Storage::disk('local')->delete($video->video_path);
        }

        if ($video->thumbnail && Storage::disk('public')->exists($video->thumbnail)) {
            Storage::disk('public')->delete($video->thumbnail);
        }

        $video->delete();

        return redirect()->route('player.videos.index')
            ->with('success', 'Vidéo supprimée.');
    }

    /**
     * Regarder la vidéo : page (titre, description, actions).
     * Le <video> src de cette vue doit pointer vers route('videos.stream', $video->id),
     * PAS vers Storage::url() / asset('storage/...').
     */
    public function watch(int $id)
    {
        $video = Video::with('actions')->findOrFail($id);

        $this->authorizeVideoAccess($video);

        $video->increment('views_count');

        return view('player.videos.watch', compact('video'));
    }

    /**
     * Sert le fichier vidéo lui-même, avec support des requêtes Range
     * (obligatoire pour l'avance rapide / le scrubbing du lecteur).
     */
    public function stream(int $id)
    {
        $video = Video::findOrFail($id);

        $this->authorizeVideoAccess($video);

        if ($video->video_type !== 'upload' || ! $video->video_path) {
            abort(404);
        }

        if (! Storage::disk('local')->exists($video->video_path)) {
            abort(404);
        }

        // response()->file() renvoie un BinaryFileResponse Symfony :
        // il gère nativement les en-têtes Range/Accept-Ranges pour le scrubbing.
        return response()->file(Storage::disk('local')->path($video->video_path));
    }

    /**
     * Autorisation commune à watch() et stream() :
     * - le propriétaire peut toujours voir/streamer sa propre vidéo (même non approuvée, pour prévisualiser)
     * - un tiers ne peut y accéder que si la vidéo est approuvée ET le profil actuellement Premium
     */
    private function authorizeVideoAccess(Video $video): void
    {
        $profile = $video->playerProfile;
        $isOwner = Auth::check() && Auth::id() === $profile->user_id;

        if ($isOwner) {
            return;
        }

        if (! $video->is_approved || ! $profile->isCurrentlyPremium()) {
            abort(403);
        }
    }

    private function weeklyVideoCount(int $playerProfileId): int
    {
        return Video::where('player_profile_id', $playerProfileId)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();
    }

    private function getVideoDuration(string $filePath): ?float
    {
        try {
            $getID3 = new getID3();
            $info   = $getID3->analyze($filePath);

            return $info['playtime_seconds'] ?? null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}