<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\PosOrder;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $upcomingReservations = $user->reservations()
            ->with(['barber', 'services'])
            ->whereDate('date', '>=', $today)
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $pastReservations = $user->reservations()
            ->with(['barber', 'services'])
            ->whereDate('date', '<', $today)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->get();

        $recentTransactions = PosOrder::with(['barber', 'reservation'])
            ->whereHas('reservation', fn ($query) => $query->where('user_id', $user->id))
            ->whereNotNull('paid_at')
            ->orderByDesc('paid_at')
            ->limit(4)
            ->get();

        $transactionHistory = PosOrder::with(['barber', 'reservation'])
            ->whereHas('reservation', fn ($query) => $query->where('user_id', $user->id))
            ->whereNotNull('paid_at')
            ->orderByDesc('paid_at')
            ->limit(12)
            ->get();

        $barbers = Barber::where('status', 'available')
            ->orderBy('name')
            ->get();

        $services = Service::where('is_active', true)
            ->orderBy('service_category_id')
            ->orderBy('name')
            ->get();

        return view('customer.dashboard', [
            'upcomingReservations' => $upcomingReservations,
            'pastReservations' => $pastReservations,
            'barbers' => $barbers,
            'services' => $services,
            'recentTransactions' => $recentTransactions,
            'transactionHistory' => $transactionHistory,
            'timeSlots' => $this->buildTimeSlots(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'contact_number' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'barber_id' => 'required|exists:barbers,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
        ]);

        $date = Carbon::parse($validated['date'])->toDateString();
        $time = $validated['time'] . ':00';

        $isTaken = Reservation::where('barber_id', $validated['barber_id'])
            ->whereDate('date', $date)
            ->whereTime('time', $time)
            ->exists();

        if ($isTaken) {
            return back()
                ->withInput()
                ->withErrors(['time' => 'This barber is already booked at the selected slot.']);
        }

        $nameParts = preg_split('/\s+/', trim($user->name ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        $firstName = $user->first_name ?: ($nameParts[0] ?? 'Customer');
        $lastName = $user->last_name ?: (count($nameParts) > 1 ? $nameParts[count($nameParts) - 1] : '');

        $reservation = Reservation::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'contact_number' => $validated['contact_number'],
            'address' => $validated['address'] ?? null,
            'barber_id' => $validated['barber_id'],
            'date' => $date,
            'time' => $time,
            'status' => 'scheduled',
            'user_id' => $user->id,
        ]);

        $services = Service::whereIn('id', $validated['service_ids'])->get();
        $syncData = [];
        foreach ($services as $service) {
            $syncData[$service->id] = ['price_at_booking' => $service->price];
        }
        $reservation->services()->sync($syncData);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Reservation saved! We will see you on ' . Carbon::parse($date)->format('F j, Y') . ' at ' . Carbon::parse($time)->format('g:i A') . '.');
    }

    public function updateSettings(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'username' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => 'nullable|email|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (array_key_exists('first_name', $validated)) {
            $user->first_name = $validated['first_name'];
        }
        if (array_key_exists('last_name', $validated)) {
            $user->last_name = $validated['last_name'];
        }
        if (array_key_exists('username', $validated)) {
            $user->username = $validated['username'];
        }
        if (array_key_exists('email', $validated)) {
            $user->email = $validated['email'];
        }
        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Profile updated successfully.');
    }

    private function buildTimeSlots(): array
    {
        $slots = [];
        $start = Carbon::createFromTime(8, 0, 0);
        $end = Carbon::createFromTime(20, 0, 0);

        while ($start < $end) {
            $slots[] = $start->format('H:i');
            $start = $start->addMinutes(30);
        }

        return $slots;
    }
}
