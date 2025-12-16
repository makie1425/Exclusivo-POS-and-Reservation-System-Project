<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Calendar view (daily).
     */
    public function index(Request $request)
    {
        // default: today; but you can pass ?date=YYYY-MM-DD
        $date = $request->query('date', now()->toDateString());

        $barbers = Barber::orderBy('id')->get();

        // Reservations for that day, grouped by barber
        $reservations = Reservation::whereDate('date', $date)
            ->with('barber')
            ->get()
            ->groupBy('barber_id');

        // build 30-min time slots from 9:00 to 17:00
        $timeSlots = [];
        $start = Carbon::createFromTime(9, 0);
        $end   = Carbon::createFromTime(17, 0);

        while ($start < $end) {
            $timeSlots[] = $start->format('H:i');
            $start->addMinutes(30);
        }

        $admin = Auth::guard('admin')->user();

        return view('admin.reservations.index', compact(
            'admin',
            'date',
            'barbers',
            'reservations',
            'timeSlots'
        ));
    }

    /**
     * Create a new reservation (from modal).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'contact_number'  => 'required|string|max:20',
            'address'         => 'nullable|string|max:255',
            'barber_id'       => 'required|exists:barbers,id',
            'date'            => 'required|date',
            'time'            => 'required|date_format:H:i',
        ]);

        // 1) block double booking on same barber/date/time
        $exists = Reservation::where('barber_id', $data['barber_id'])
            ->whereDate('date', $data['date'])
            ->whereTime('time', $data['time'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['time' => 'This barber is already booked at that time.'])
                ->withInput();
        }

        // 2) Create
        Reservation::create($data);

        return redirect()
            ->route('admin.reservations.index', ['date' => $data['date']])
            ->with('success', 'Reservation added successfully.');
    }
}
