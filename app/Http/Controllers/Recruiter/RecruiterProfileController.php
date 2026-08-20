<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Shortlist;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecruiterProfileController extends Controller
{

    /**
     * Tableau de bord recruteur
     */
    public function dashboard()
    {
        $user    = Auth::user();
        $profile = $user->recruiterProfile;

        $shortlistCount    = Shortlist::where('recruiter_id', $user->id)->count();
        $messagesCount     = Message::where('sender_id', $user->id)->count();
        
        $recentShortlisted = Shortlist::where('recruiter_id', $user->id)
            ->with('playerProfile.user')
            ->latest()
            ->take(5)
            ->get();
            
        $viewedProfilesCount = \App\Models\ProfileView::where('recruiter_id', $user->id)
            ->where('viewed_at', '>=', now()->subDays(30))
            ->count();
            
        $recentPremiumPlayers = \App\Models\PlayerProfile::where('is_premium', true)
            ->where('premium_expires_at', '>=', now())
            ->with('user')
            ->latest('updated_at')
            ->take(4)
            ->get();

        return view('recruiter.dashboard', compact(
            'user',
            'profile',
            'shortlistCount',
            'messagesCount',
            'recentShortlisted',
            'viewedProfilesCount',
            'recentPremiumPlayers'
        ));
    }

    /**
     * Édition du profil recruteur
     */
    public function edit()
    {
        $user    = Auth::user();
        $profile = $user->recruiterProfile;

        return view('recruiter.profile.edit', compact('user', 'profile'));
    }

    /**
     * Mise à jour du profil recruteur
     */
    public function update(Request $request)
    {
        $user    = Auth::user();
        $profile = $user->recruiterProfile;

        $request->validate([
            'name'               => 'required|string|max:100',
            'club_or_federation' => 'required|string|max:200',
            'role_in_club'       => 'required|string|max:100',
            'country'            => 'required|string|max:100',
            'bio'                => 'nullable|string|max:800',
            'avatar'             => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $user->update(['name' => $request->name]);

        $avatarPath = $profile->avatar;
        if ($request->hasFile('avatar')) {
            if ($avatarPath && Storage::disk('public')->exists($avatarPath)) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = $request->file('avatar')->store('avatars/recruiters', 'public');
        }

        $profile->update([
            'club_or_federation' => $request->club_or_federation,
            'role_in_club'       => $request->role_in_club,
            'country'            => $request->country,
            'bio'                => $request->bio,
            'avatar'             => $avatarPath,
        ]);

        return redirect()->route('recruiter.dashboard')
            ->with('success', 'Profil mis à jour.');
    }
}
