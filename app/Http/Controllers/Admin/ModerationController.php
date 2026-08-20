<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecruiterProfile;
use App\Models\Video;
use App\Models\User;
use App\Notifications\RecruiterApproved;
use App\Notifications\RecruiterRejected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModerationController extends Controller
{

    // ==========================================
    //  MODÉRATION DES COMPTES RECRUTEURS
    // ==========================================

    /**
     * Liste des recruteurs en attente de validation
     */
    public function pendingRecruiters()
    {
        $recruiters = RecruiterProfile::where('status', 'pending')
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('admin.moderation.recruiters', compact('recruiters'));
    }

    /**
     * Voir le document de preuve d'un recruteur
     */
    public function viewProofDocument(int $profileId)
    {
        $profile = RecruiterProfile::findOrFail($profileId);

        if (!Storage::disk('private')->exists($profile->proof_document)) {
            abort(404, 'Document introuvable.');
        }

        return response()->file(
            Storage::disk('private')->path($profile->proof_document)
        );
    }

    /**
     * Approuver un compte recruteur
     */
    public function approveRecruiter(int $profileId)
    {
        $profile = RecruiterProfile::where('id', $profileId)
            ->where('status', 'pending')
            ->with('user')
            ->firstOrFail();

        $profile->update(['status' => 'approved']);
        $profile->user->update(['is_verified' => true]);

        // Notifier le recruteur que son compte est approuvé
        $profile->user->notify(new RecruiterApproved($profile->user));

        return redirect()->route('admin.moderation.recruiters')
            ->with('success', "Le compte de {$profile->user->name} a été approuvé. Il peut maintenant se connecter.");
    }

    /**
     * Rejeter un compte recruteur
     */
    public function rejectRecruiter(Request $request, int $profileId)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $profile = RecruiterProfile::where('id', $profileId)
            ->with('user')
            ->firstOrFail();

        $profile->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        $profile->user->update(['is_verified' => false]);

        // Notifier le recruteur du rejet avec le motif
        $profile->user->notify(new RecruiterRejected($profile->user, $request->rejection_reason));

        return redirect()->route('admin.moderation.recruiters')
            ->with('success', "Le compte de {$profile->user->name} a été rejeté.");
    }

    // ==========================================
    //  MODÉRATION DES VIDÉOS
    // ==========================================

    /**
     * Liste des vidéos en attente de modération
     */
    public function pendingVideos()
    {
        $videos = Video::where('is_approved', false)
            ->with('playerProfile.user')
            ->latest()
            ->paginate(20);

        return view('admin.moderation.videos', compact('videos'));
    }

    /**
     * Approuver une vidéo
     */
    public function approveVideo(int $videoId)
    {
        $video = Video::where('id', $videoId)
            ->where('is_approved', false)
            ->firstOrFail();

        $video->update(['is_approved' => true]);

        return redirect()->route('admin.moderation.videos')
            ->with('success', 'Vidéo approuvée et maintenant visible.');
    }

    /**
     * Refuser et supprimer une vidéo
     */
    public function rejectVideo(Request $request, int $videoId)
    {
        $request->validate([
            'reason' => 'required|string|max:300',
        ]);

        $video = Video::findOrFail($videoId);

        if ($video->video_path && Storage::disk('public')->exists($video->video_path)) {
            Storage::disk('public')->delete($video->video_path);
        }

        // Notifier le joueur
        // Mail::to($video->playerProfile->user->email)->send(new VideoRejected($video, $request->reason));

        $video->delete();

        return redirect()->route('admin.moderation.videos')
            ->with('success', 'Vidéo refusée et supprimée.');
    }
}
