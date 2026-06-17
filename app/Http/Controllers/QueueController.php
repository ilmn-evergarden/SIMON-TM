<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class QueueController extends Controller
{
    /**
     * Display a listing of all queues with search and filters (Admin only).
     */
    public function index(Request $request): View
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $query = Queue::with(['user', 'service']);

        // Search engine (Queue Number, Customer Name/Email, Vehicle, Plate, Complaint)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('queue_number', 'like', "%{$search}%")
                  ->orWhere('vehicle_name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('complaint', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by Service
        if ($request->filled('service_id')) {
            $query->where('service_id', $request->input('service_id'));
        }

        $queues = $query->latest()->get();
        $services = Service::all();

        return view('admin.queues.index', compact('queues', 'services'));
    }

    /**
     * Show the form for creating a new queue (Customer only).
     */
    public function create(): View
    {
        $services = Service::all();

        return view('queues.create', compact('services'));
    }

    /**
     * Store a newly created queue in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'service_id'    => 'required|exists:services,id',
            'vehicle_name'  => 'required|string|max:255',
            'vehicle_color' => 'required|string|max:255',
            'plate_number'  => 'required|string|max:50',
            'complaint'     => 'required|string',
        ]);

        $lastQueue = Queue::latest()->first();

        $queueNumber = $lastQueue
            ? 'A' . str_pad($lastQueue->id + 1, 3, '0', STR_PAD_LEFT)
            : 'A001';

        Queue::create([
            'user_id'       => Auth::id(),
            'service_id'    => $request->service_id,
            'queue_number'  => $queueNumber,
            'vehicle_name'  => $request->vehicle_name,
            'vehicle_color' => $request->vehicle_color,
            'plate_number'  => $request->plate_number,
            'complaint'     => $request->complaint,
            'status'        => 'menunggu',
        ]);

        return redirect()
            ->route('queues.create')
            ->with('success', 'Antrean berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Queue $queue)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Queue $queue)
    {
        abort(404);
    }

    /**
     * Update the queue status in storage (Admin only).
     */
    public function update(Request $request, Queue $queue)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $queue->update([
            'status' => $request->status,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status antrean ' . $queue->queue_number . ' berhasil diperbarui.',
                'queue_number' => $queue->queue_number,
                'status' => $queue->status,
                'stats' => [
                    'total' => Queue::count(),
                    'waiting' => Queue::where('status', 'menunggu')->count(),
                    'processing' => Queue::where('status', 'diproses')->count(),
                    'completed' => Queue::where('status', 'selesai')->count(),
                ]
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Status antrean ' . $queue->queue_number . ' berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Queue $queue)
    {
        abort(404);
    }
}
