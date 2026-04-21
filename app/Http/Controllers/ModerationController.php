<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ModerationLog;
use App\Models\Report;
use Illuminate\Http\Request;
use App\Notifications\Auth\ListingRejectedNotification;
use Inertia\Inertia;
use Inertia\Response;

class ModerationController extends Controller
{
    // Dashboard avec statistiques
    public function dashboard(): Response
    {
        $school = auth()->user()->school;

        $stats = [
            'total_users' => \App\Models\User::where('school', $school)->count(),
            'active_users' => \App\Models\User::where('school', $school)->where('is_active', true)->count(),
            'published_listings' => Listing::whereHas('user', function($q) use ($school) {
                $q->where('school', $school);
            })->where('status', \App\Enums\ListingStatus::PUBLIE)->count(),
            'pending_listings' => Listing::whereHas('user', function($q) use ($school) {
                $q->where('school', $school);
            })->where('status', \App\Enums\ListingStatus::EN_ATTENTE)->count(),
            'pending_reports' => Report::whereHas('listing.user', function($q) use ($school) {
                $q->where('school', $school);
            })->where('status', \App\Enums\ReportStatus::OUVERT)->count(),
            'suspended_users' => \App\Models\User::where('school', $school)
                ->whereNotNull('banned_until')
                ->where('banned_until', '>', now())
                ->count(),
        ];

        $pending_listings = Listing::with(['user', 'photos'])
            ->whereHas('user', function($q) use ($school) {
                $q->where('school', $school);
            })
            ->where('status', \App\Enums\ListingStatus::EN_ATTENTE)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recent_activities = ModerationLog::with(['moderator', 'listing', 'targetUser'])
            ->whereHas('moderator', function($q) use ($school) {
                $q->where('school', $school);
            })
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return Inertia::render('Moderation/Dashboard', [
            'stats' => $stats,
            'pending_listings' => $pending_listings,
            'recent_activities' => $recent_activities,
        ]);
    }

    // Page listings
    public function listingsPage(): Response
    {
        $school = auth()->user()->school;

        $listings = Listing::with(['user', 'photos'])
            ->whereHas('user', function($q) use ($school) {
                $q->where('school', $school);
            })
            ->orderByDesc('created_at')
            ->paginate(50);

        return Inertia::render('Moderation/Listings', [
            'listings' => $listings->items(),
        ]);
    }

    // Page users
    public function usersPage(): Response
    {
        $school = auth()->user()->school;

        $users = \App\Models\User::where('role', 'membre')
            ->where('school', $school)
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('Moderation/Users', [
            'users' => $users,
        ]);
    }

    // Page students
    public function studentsPage(): Response
    {
        $school = auth()->user()->school;

        $students = \App\Models\Student::where('school', $school)
            ->orderBy('last_name')
            ->paginate(50);

        return Inertia::render('Moderation/Students', [
            'students' => $students->items(),
        ]);
    }

    // Ajouter un étudiant
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:150|unique:students,email',
            'matricule' => 'required|string|max:30|unique:students,matricule',
            'filiere' => 'required|string|max:50',
            'lpi' => 'nullable|string|max:50',
        ]);

        $validated['school'] = auth()->user()->school;

        \App\Models\Student::create($validated);

        return back()->with('success', 'Étudiant ajouté avec succès.');
    }

    // Page reports
    public function reportsPage(): Response
    {
        $school = auth()->user()->school;

        $reports = Report::with(['listing', 'reporter'])
            ->whereHas('listing.user', function($q) use ($school) {
                $q->where('school', $school);
            })
            ->where('status', \App\Enums\ReportStatus::OUVERT)
            ->orderByDesc('created_at')
            ->paginate(50);

        return Inertia::render('Moderation/Reports', [
            'reports' => $reports->items(),
        ]);
    }

    // Page settings
    public function settingsPage(): Response
    {
        return Inertia::render('Moderation/Settings', [
            'settings' => [],
        ]);
    }

    // Ancien index (backward compatibility)
    public function index(): Response
    {
        return $this->dashboard();
    }

    public function approveListing(Listing $listing)
    {
        $listing->update(['status' => \App\Enums\ListingStatus::PUBLIE]);

        ModerationLog::create([
            'moderator_id' => auth()->id(),
            'target_type' => 'listing',
            'target_id' => $listing->id,
            'action' => 'Approbation',
        ]);

        return back()->with('success', 'L\'annonce a été publiée.');
    }

    public function rejectListing(Request $request, Listing $listing)
    {
        $request->validate(['reason' => 'required|string']);

        $listing->update(['status' => \App\Enums\ListingStatus::REJETE]);

        ModerationLog::create([
            'moderator_id' => auth()->id(),
            'target_type' => 'listing',
            'target_id' => $listing->id,
            'action' => 'Rejet',
            'note' => $request->reason,
        ]);

        $listing->user->notify(new ListingRejectedNotification($listing, $request->reason));

        return back()->with('success', 'L\'annonce a été rejetée et l\'utilisateur a été notifié.');
    }

    public function suspendListing(Listing $listing)
    {
        $listing->update(['status' => \App\Enums\ListingStatus::ARCHIVE]);

        ModerationLog::create([
            'moderator_id' => auth()->id(),
            'target_type' => 'listing',
            'target_id' => $listing->id,
            'action' => 'Suspension',
        ]);

        return back()->with('success', 'L\'annonce a été suspendue.');
    }

    public function deleteListing(Listing $listing)
    {
        $listing->forceDelete();

        ModerationLog::create([
            'moderator_id' => auth()->id(),
            'target_type' => 'listing',
            'target_id' => $listing->id,
            'action' => 'Suppression',
        ]);

        return back()->with('success', 'L\'annonce a été supprimée définitivement.');
    }

    public function resolveReport(Request $request, Report $report)
    {
        $request->validate([
            'notes' => 'nullable|string',
        ]);

        $report->update([
            'status' => \App\Enums\ReportStatus::TRAITE,
            'moderator_id' => auth()->id(),
            'moderator_notes' => $request->notes,
        ]);

        return back()->with('success', 'Signalement traité.');
    }

    public function deleteReport(Report $report)
    {
        $report->delete();

        return back()->with('success', 'Signalement supprimé.');
    }

    public function suspendUser(Request $request, \App\Models\User $user)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365',
        ]);

        $until = now()->addDays((int)$request->days);

        $user->update([
            'banned_until' => $until,
            'is_active' => false,
        ]);

        ModerationLog::create([
            'moderator_id' => auth()->id(),
            'target_type' => 'user',
            'target_id' => $user->id,
            'action' => 'Suspension',
            'note' => $request->days . ' jours',
        ]);

        return back()->with('success', 'Utilisateur suspendu jusqu\'au ' . $until->format('d/m/Y H:i'));
    }

    public function activateUser(\App\Models\User $user)
    {
        $user->update([
            'banned_until' => null,
            'is_active' => true,
        ]);

        ModerationLog::create([
            'moderator_id' => auth()->id(),
            'target_type' => 'user',
            'target_id' => $user->id,
            'action' => 'Activation',
        ]);

        return back()->with('success', 'Utilisateur réactivé.');
    }
}
