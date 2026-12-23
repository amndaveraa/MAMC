<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = auth()->id();
        $applications = Application::query()
            ->where('user_id', $userId);

        $statistics = [
            'total' => (clone $applications)->count(),
            'pending' => (clone $applications)->whereIn('status', [
                'pending_review', 'under_review', 'pending_approval',
            ])->count(),
            'approved' => (clone $applications)->where('status', 'approved')->count(),
            'rejected' => (clone $applications)->where('status', 'rejected')->count(),
        ];

        $recentApplications = (clone $applications)
            ->with(['microCredentialType', 'versions' => function ($query) {
                $query->orderByDesc('id');
            }])
            ->latest('updated_at')
            ->limit(8)
            ->get();

        return view('developer.dashboard', compact('statistics', 'recentApplications'));
    }
}
