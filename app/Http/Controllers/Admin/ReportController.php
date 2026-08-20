<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Soumettre un signalement (accessible à tous les users connectés)
     */
    public function store(Request $request)
    {
        $request->validate([
            'reported_user_id' => 'required|exists:users,id',
            'reason'           => 'required|in:Faux profil,Contenu inapproprié,Harcèlement,Spam,Autre',
            'details'          => 'nullable|string|max:1000',
        ]);

        if ($request->reported_user_id == Auth::id()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas vous signaler vous-même.');
        }

        $alreadyReported = Report::where('reporter_id', Auth::id())
            ->where('reported_user_id', $request->reported_user_id)
            ->where('status', 'open')
            ->exists();

        if ($alreadyReported) {
            return redirect()->back()->with('info', 'Vous avez déjà signalé ce profil.');
        }

        Report::create([
            'reporter_id'      => Auth::id(),
            'reported_user_id' => $request->reported_user_id,
            'reason'           => $request->reason,
            'details'          => $request->details,
            'status'           => 'open',
        ]);

        return redirect()->back()->with('success', 'Votre signalement a été transmis à notre équipe. Merci.');
    }

    /**
     * Liste des signalements (Admin uniquement)
     */
    public function index(Request $request)
    {
        $query = Report::with('reporter', 'reportedUser');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('reason')) {
            $query->where('reason', $request->reason);
        }

        $reports = $query->latest()->paginate(20);

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Résoudre un signalement (Admin)
     */
    public function resolve(Request $request, int $reportId)
    {
        $request->validate([
            'resolution_note' => 'nullable|string|max:500',
            'action'          => 'required|in:dismissed,warned,suspended,banned',
        ]);

        $report = Report::findOrFail($reportId);

        $report->update([
            'status'          => 'resolved',
            'resolution_note' => $request->resolution_note,
            'resolved_by'     => Auth::id(),
            'resolved_at'     => now(),
        ]);

        // Appliquer l'action sur l'utilisateur signalé
        $reportedUser = User::findOrFail($report->reported_user_id);

        match ($request->action) {
            'suspended' => $reportedUser->update(['is_suspended' => true]),
            'banned'    => $reportedUser->update(['is_suspended' => true, 'is_banned' => true]),
            default     => null,
        };

        return redirect()->route('admin.reports.index')
            ->with('success', 'Signalement résolu.');
    }
}
