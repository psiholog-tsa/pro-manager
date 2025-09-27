<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Cabinets\Models\Cabinet;
use Modules\Clients\Models\Client;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->hasRole('SuperAdmin')) {
            return $this->superAdminDashboard();
        } elseif ($user->hasRole('Owner')) {
            return $this->ownerDashboard($user);
        } elseif ($user->hasRole('Psiholog')) {
            return $this->psihologDashboard($user);
        }
        
        // Fallback pentru utilizatori fără rol
        return $this->defaultDashboard();
    }

    private function superAdminDashboard()
    {
        // Statistici pentru SuperAdmin - toate cabinetele
        $stats = [
            'total_cabinets' => Cabinet::count(),
            'total_users' => User::count(),
            'total_clients' => Client::count(),
            'total_owners' => User::role('Owner')->count(),
            'total_psihologi' => User::role('Psiholog')->count(),
            'active_cabinets' => Cabinet::where('status', 'active')->count(),
            'recent_clients' => Client::whereDate('created_at', '>=', now()->subDays(7))->count(),
            'total_revenue' => $this->calculateTotalRevenue(), // Placeholder pentru viitor
        ];

        return view('dashboard', compact('stats'));
    }

    private function ownerDashboard($user)
    {
        $cabinet = $user->cabinet;
        
        if (!$cabinet) {
            return $this->defaultDashboard();
        }

        // Statistici pentru Owner - doar cabinetul său
        $stats = [
            'cabinet_name' => $cabinet->name,
            'total_clients' => Client::where('cabinet_id', $cabinet->id)->count(),
            'total_psihologi' => User::where('cabinet_id', $cabinet->id)->role('Psiholog')->count(),
            'clients_this_month' => Client::where('cabinet_id', $cabinet->id)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'recent_clients' => Client::where('cabinet_id', $cabinet->id)
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->count(),
            'cabinet_revenue' => $this->calculateCabinetRevenue($cabinet->id), // Placeholder
            'pending_payments' => $this->calculatePendingPayments($cabinet->id), // Placeholder
            'active_psihologi' => User::where('cabinet_id', $cabinet->id)
                ->role('Psiholog')
                ->where('created_at', '>=', now()->subDays(30))
                ->count(),
        ];

        return view('dashboard', compact('stats', 'cabinet'));
    }

    private function psihologDashboard($user)
    {
        $cabinet = $user->cabinet;
        
        if (!$cabinet) {
            return $this->defaultDashboard();
        }

        // Statistici pentru Psiholog - doar clienții săi
        $stats = [
            'cabinet_name' => $cabinet->name,
            'my_clients' => Client::where('cabinet_id', $cabinet->id)
                ->where('created_by', $user->id)
                ->count(),
            'clients_this_month' => Client::where('cabinet_id', $cabinet->id)
                ->where('created_by', $user->id)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'recent_clients' => Client::where('cabinet_id', $cabinet->id)
                ->where('created_by', $user->id)
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->count(),
            'my_revenue' => $this->calculatePsihologRevenue($user->id), // Placeholder
            'pending_sessions' => $this->calculatePendingSessions($user->id), // Placeholder
            'total_sessions' => $this->calculateTotalSessions($user->id), // Placeholder
            'average_rating' => $this->calculateAverageRating($user->id), // Placeholder
        ];

        return view('dashboard', compact('stats', 'cabinet', 'user'));
    }

    private function defaultDashboard()
    {
        $stats = [
            'message' => 'Bun venit în platforma Pro-Manager!',
            'total_items' => 0,
        ];

        return view('dashboard', compact('stats'));
    }

    // Funcții placeholder pentru calcularea veniturilor
    private function calculateTotalRevenue()
    {
        // Placeholder - în viitor se va calcula din facturi
        return 0;
    }

    private function calculateCabinetRevenue($cabinetId)
    {
        // Placeholder - în viitor se va calcula din facturi pentru cabinet
        return 0;
    }

    private function calculatePsihologRevenue($userId)
    {
        // Placeholder - în viitor se va calcula din sesiuni pentru psiholog
        return 0;
    }

    private function calculatePendingPayments($cabinetId)
    {
        // Placeholder - în viitor se va calcula din facturi neplătite
        return 0;
    }

    private function calculatePendingSessions($userId)
    {
        // Placeholder - în viitor se va calcula din programări
        return 0;
    }

    private function calculateTotalSessions($userId)
    {
        // Placeholder - în viitor se va calcula din sesiuni
        return 0;
    }

    private function calculateAverageRating($userId)
    {
        // Placeholder - în viitor se va calcula din evaluări
        return 0;
    }
}
