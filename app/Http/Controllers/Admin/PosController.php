<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\PosOrder; // Correct model
use App\Models\PosOrderItem;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PosController extends Controller
{
    // =========================
    // POS DASHBOARD
    // =========================
    public function index(Request $request)
{
    // Fetch completed orders correctly using PosOrder model
    $completedOrders = PosOrder::where('status', 'completed')->get();

    // Other data fetching...
    $walkinWaiting = PosOrder::where('status', 'waiting')->get();
    $walkinInProgress = PosOrder::where('status', 'in_progress')->get();

    // Fetch the date from the query string or default to today's date
    $date = $request->query('date', now()->toDateString());
    $dateObj = Carbon::parse($date)->toDateString();

    // ✅ Only barbers that are currently AVAILABLE can be chosen in POS
    $barbers = Barber::where('status', 'available')
        ->orderBy('name')
        ->get();

    // Services for dropdowns / modal
    $services = Service::where('is_active', true)
        ->orderBy('service_category_id')
        ->orderBy('name')
        ->get();

    // Fetch other necessary data (example, update with actual data you need)
    $scheduledReservations = Reservation::with(['barber', 'services'])
        ->whereDate('date', $dateObj)
        ->whereNotIn('status', ['cancelled', 'completed'])
        ->orderBy('time')
        ->get();

    // Walk-in specific logic (fetch only walk-in orders based on status)
    $walkinWaiting = PosOrder::with(['items', 'barber'])
        ->whereDate('created_at', $dateObj)
        ->where('source_type', 'walkin')
        ->where('status', 'waiting')
        ->get();

    $walkinInProgress = PosOrder::with(['items', 'barber'])
        ->whereDate('created_at', $dateObj)
        ->where('source_type', 'walkin')
        ->where('status', 'in_progress')
        ->get();

    $reservationInProgress = PosOrder::with(['items', 'barber', 'reservation'])
        ->whereDate('created_at', $dateObj)
        ->where('source_type', 'reservation')
        ->where('status', 'in_progress')
        ->get();

    $completedForPayment = PosOrder::with(['items', 'barber'])
        ->whereDate('created_at', $dateObj)
        ->whereIn('status', ['completed'])
        ->get();

    // Ensure you're passing $inProgressReservations correctly
    $inProgressReservations = $reservationInProgress; // Same variable name for clarity

    // Return the view with all necessary data
    return view('admin.pos.index', [
        'completedOrders' => $completedOrders,
        'date' => $date,
        'barbers' => $barbers,
        'services' => $services, // Pass services to the view
        'scheduledReservations' => $scheduledReservations,
        'walkinWaiting' => $walkinWaiting,
        'walkinInProgress' => $walkinInProgress,
        'reservationInProgress' => $reservationInProgress,
        'completedForPayment' => $completedForPayment,
        'inProgressReservations' => $inProgressReservations, // Add the in-progress reservations here
    ]);
}


    // =========================
    // WALK-IN: CREATE ORDER
    // =========================
    public function storeWalkIn(Request $request)
    {
        // Validate the input
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:50',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'barber_id' => 'nullable|exists:barbers,id',
        ]);

        $barberId = $validated['barber_id'] ?? null; // Barber is optional, so if not provided, null
        $serviceIds = array_values($validated['service_ids']);
        $services = Service::whereIn('id', $serviceIds)->get();

        if ($services->isEmpty()) {
            return redirect()->back()->withErrors(['service_ids' => 'Please select at least one service.']);
        }

        // Create the POS order for walk-in
        $order = PosOrder::create([
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'source_type' => 'walkin',  // This differentiates from reservation
            'status' => 'waiting',  // Initially set to 'waiting'
            'barber_id' => $barberId, // Assign barber if provided
        ]);

        // Create the POS Order Item (link service to the order)
        foreach ($services as $service) {
            PosOrderItem::create([
                'pos_order_id' => $order->id,
                'service_id' => $service->id,
                'service_name' => $service->name,
                'price' => $service->price,
                'duration_minutes' => null, // If you want to store duration, set it accordingly
            ]);
        }

        // Recalculate totals for the order after adding the service
        $order->recalcTotals();

        return redirect()->route('admin.pos.index')
                         ->with('success', 'Walk-in added to queue.');
    }

    // =========================
    // START SERVICE (for walk-in or reservation)
    // =========================
    public function startService(PosOrder $order)
    {
        // Check if it's a walk-in or reservation and handle accordingly
        if ($order->source_type == 'walkin') {
            $order->status = 'in_progress';  // For walk-in, set status to in-progress
        } else {
            $order->status = 'in_progress';  // For reservation, also set to in-progress
        }
        
        $order->save();

        return redirect()->route('admin.pos.index')
                         ->with('success', 'Service started for ' . $order->customer_name);
    }

    // =========================
    // COMPLETE SERVICE (for walk-in or reservation)
    // =========================
    public function completeService(Request $request, PosOrder $order)
    {
        $order->status = 'completed';  // Set status to completed after finishing service
        $order->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'order_id' => $order->id,
            ]);
        }

        return redirect()->route('admin.pos.index')
                         ->with('success', 'Service marked as completed.');
    }

    // =========================
    // CREATE POS ORDER FROM RESERVATION
    // =========================
    public function createFromReservation(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'barber_id' => 'nullable|exists:barbers,id',
        ]);

        // Check if the reservation already exists in the POS for today
        $existing = PosOrder::where('reservation_id', $reservation->id)
            ->whereDate('created_at', now()->toDateString())
            ->first();

        if ($existing) {
            // Update the existing POS order if necessary
            $existing->barber_id = $data['barber_id'] ?? $reservation->barber_id;
            $existing->status = 'in_progress';
            $existing->save();
            $existing->recalcTotals();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'order_id' => $existing->id,
                    'total' => $existing->total ?? $existing->subtotal,
                ]);
            }

            return redirect()->route('admin.pos.index')->with('success', 'Reservation checked in to POS.');
        }

        // Create a new POS order linked to the reservation
        $order = PosOrder::create([
            'customer_name' => $reservation->first_name . ' ' . $reservation->last_name,
            'customer_phone' => $reservation->contact_number,
            'barber_id' => $data['barber_id'] ?? $reservation->barber_id,
            'reservation_id' => $reservation->id,
            'source_type' => 'reservation',
            'status' => 'in_progress',
        ]);

        // Add services to the order
        foreach ($reservation->services as $service) {
            PosOrderItem::create([
                'pos_order_id' => $order->id,
                'service_id' => $service->id,
                'service_name' => $service->name,
                'price' => $service->pivot->price_at_booking ?? $service->price,
            ]);
        }

        $order->recalcTotals();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'total' => $order->total ?? $order->subtotal,
            ]);
        }

        return redirect()->route('admin.pos.index')
                         ->with('success', 'Reservation checked in to POS.');
    }

    // =========================
    // PAY ORDER (Updated)
    // =========================
    public function pay(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:pos_orders,id',
            'tip' => 'nullable|numeric|min:0',
            'payment_method' => 'required|string|max:50',
            'amount_received' => 'nullable|numeric|min:0',
        ]);

        $order = PosOrder::findOrFail($validated['order_id']);
        $tip = $validated['tip'] ?? 0;
        $paymentMethod = $validated['payment_method'];
        $amountReceived = $validated['amount_received'] ?? 0;
        $totalAmount = $order->subtotal + $tip;
        $change = $amountReceived - $totalAmount;
        if ($change < 0) {
            $change = 0;
        }

        $order->payment_method = $paymentMethod;
        $order->tip = $tip;
        $order->total = $totalAmount;
        $order->status = 'paid';
        $order->paid_at = Carbon::now();
        $order->save();

        if ($order->reservation_id) {
            $order->loadMissing('reservation');
            if ($order->reservation) {
                $order->reservation->status = 'completed';
                $order->reservation->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment processed successfully.',
            'data' => [
                'order_id' => $order->id,
                'change' => $change,
            ],
        ]);
    }

    // =========================
    // OPTIONAL: CANCEL ORDER
    // =========================
    public function cancel(PosOrder $order)
    {
        $order->status = 'cancelled';
        $order->save();

        // Optional: if you also want to cancel the reservation when cancelling the POS order
        if ($order->reservation_id) {
            $order->loadMissing('reservation');
            if ($order->reservation) {
                $order->reservation->status = 'cancelled';
                $order->reservation->save();
            }
        }

        return redirect()->route('admin.pos.index')
                         ->with('success', 'Order cancelled.');
    }
}
