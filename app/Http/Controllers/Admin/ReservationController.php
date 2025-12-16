<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Reservation;
use App\Models\Barber;
use App\Models\Service;

class ReservationController extends Controller
{
    // =========================
    // INDEX (daily schedule)
    // =========================
    public function index(Request $request)
    {
        // 1) Date from query (?date=YYYY-MM-DD) or today
        $date    = $request->query('date', now()->toDateString());
        $dateObj = Carbon::parse($date)->startOfDay();

        // 2) Build 30-minute time slots from 08:00 to 20:00 (shop 8am–8pm)
        $timeSlots = [];
        $start = Carbon::createFromTime(8, 0, 0);   // 08:00
        $end   = Carbon::createFromTime(20, 0, 0);  // 20:00 (last slot is 19:30)

        while ($start < $end) {
            $timeSlots[] = $start->format('H:i');   // "HH:MM" for view & JS
            $start->addMinutes(30);
        }

        // 3) Barbers – show ALL, UI will dim inactive ones
        $barbers = Barber::orderBy('name')->get();

        // 4) Reservations for that day, with normalized_time = "HH:MM"
        //    🔹 exclude 'cancelled' and 'completed' so finished ones disappear
        $dayReservations = Reservation::with('services')   // services relation
            ->whereDate('date', $dateObj)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->orderBy('time')
            ->get()
            ->map(function ($r) {
                $r->normalized_time = substr($r->time, 0, 5);
                return $r;
            });

        // Group by barber_id for the calendar grid
        $reservations = $dayReservations->groupBy('barber_id');

        // 5) Active services for the reservation modal
        $services = Service::where('is_active', true)
            ->orderBy('service_category_id')
            ->orderBy('name')
            ->get();

        return view('admin.reservations.index', [
            'date'         => $date,
            'timeSlots'    => $timeSlots,
            'barbers'      => $barbers,
            'reservations' => $reservations,
            'services'     => $services,
        ]);
    }

    // =========================
    // STORE (create booking)
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'contact_number' => 'required|string|max:50',
            'address'        => 'nullable|string|max:255',
            'barber_id'      => 'required|exists:barbers,id',
            'date'           => 'required|date',
            'time'           => 'required|date_format:H:i', // from select "HH:MM"
            // services for this reservation
            'service_ids'    => 'required|array',
            'service_ids.*'  => 'exists:services,id',
        ]);

        // Normalize date & time
        $date = Carbon::parse($validated['date'])->toDateString(); // YYYY-MM-DD
        $time = $validated['time'] . ':00';                        // HH:MM:SS

        // Prevent double booking same barber + date + time
        $exists = Reservation::where('barber_id', $validated['barber_id'])
            ->whereDate('date', $date)
            ->whereTime('time', $time)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['time' => 'This barber is already booked at that time.'])
                ->withInput();
        }

        // Build the data for Reservation::create (exclude service_ids)
        $reservationData = [
            'first_name'     => $validated['first_name'],
            'last_name'      => $validated['last_name'],
            'contact_number' => $validated['contact_number'],
            'address'        => $validated['address'] ?? null,
            'barber_id'      => $validated['barber_id'],
            'date'           => $date,
            'time'           => $time,
            // default status so POS + filters work
            'status'         => 'scheduled',
        ];

        // Create the reservation
        $reservation = Reservation::create($reservationData);

        // Attach services with price snapshot at time of booking
        $services = Service::whereIn('id', $validated['service_ids'])->get();
        $syncData = [];
        foreach ($services as $service) {
            $syncData[$service->id] = [
                'price_at_booking' => $service->price,
            ];
        }
        $reservation->services()->sync($syncData);

        return redirect()
            ->route('admin.reservations.index', ['date' => $date])
            ->with('success', 'Reservation created successfully.');
    }
}
