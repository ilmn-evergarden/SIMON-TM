<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with overview statistics.
     */
    public function admin(): View
    {
        $totalQueue = Queue::count();
        $waiting    = Queue::where('status', 'menunggu')->count();
        $processing = Queue::where('status', 'diproses')->count();
        $completed  = Queue::where('status', 'selesai')->count();

        $activeQueues = Queue::with(['user', 'service'])
            ->whereIn('status', ['menunggu', 'diproses'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalQueue',
            'waiting',
            'processing',
            'completed',
            'activeQueues'
        ));
    }

    /**
     * Display the customer dashboard with their personal stats and queue list.
     */
    public function customer()
    {
        $myQueues = Queue::where('user_id', Auth::id())->count();

        $activeQueue = Queue::where('user_id', Auth::id())
            ->whereIn('status', ['menunggu', 'diproses'])
            ->count();

        $recentQueues = Queue::with('service')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'myQueues' => $myQueues,
                'activeQueue' => $activeQueue,
                'queues' => $recentQueues->map(function ($queue) {
                    return [
                        'id' => $queue->id,
                        'queue_number' => $queue->queue_number,
                        'status' => $queue->status,
                    ];
                })
            ]);
        }

        return view('customer.dashboard', compact(
            'myQueues',
            'activeQueue',
            'recentQueues'
        ));
    }
}
