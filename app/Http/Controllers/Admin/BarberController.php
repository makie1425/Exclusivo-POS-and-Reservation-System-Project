<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Reservation;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    // BARBERS LIST (cards + “Add Barber” modal)
    public function index(Request $request)
    {
        // Get the search query, status filter, and rating sort filter
        $search     = $request->input('q', '');         // Default to an empty string if no search is provided
        $status     = $request->input('status', 'all'); // Default to 'all' status if no status filter is applied
        $ratingSort = $request->input('rating', 'all'); // Default to 'all' rating filter if not provided

        // Get all barbers with the number of reservations they have
        $barbers = Barber::withCount('reservations')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");  // Filter by name if search term is provided
            })
            ->when($status !== 'all', function ($query) use ($status) {
                return $query->where('status', $status);  // Filter by status if it's not 'all'
            })
            ->when($ratingSort !== 'all', function ($query) use ($ratingSort) {
                // highest first = desc, lowest first = asc
                $dir = $ratingSort === 'high' ? 'desc' : 'asc';
                return $query->orderBy('rating', $dir);
            })
            ->orderBy('name')  // Always order by name
            ->get();

        // Get the max and min ratings
        $maxRating = Barber::max('rating');
        $minRating = Barber::min('rating');

        // Pass the data to the view
        return view('admin.barbers.index', [
            'barbers'    => $barbers,
            'maxRating'  => $maxRating,
            'minRating'  => $minRating,
            'search'     => $search,     // Pass the search query to the view
            'status'     => $status,     // Pass the status filter to the view
            'ratingSort' => $ratingSort, // Pass the rating sort filter to the view
        ]);
    }

    // CREATE – called by your “Add Barber” form (modal on index)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            // ✅ only allow values coming from the select: available / inactive
            'status' => 'required|in:available,inactive',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        Barber::create($validated);

        return redirect()
            ->route('admin.barbers.index')
            ->with('success', 'Barber added successfully.');
    }

    // SHOW – when you click a specific barber card (reviews + info)
    public function show(Barber $barber)
    {
        // Load reservations & reviews if you have that relation
        $barber->load([
            'reservations' => function ($q) {
                $q->orderBy('date', 'desc')->orderBy('time', 'desc');
            },
            'reviews' => function ($q) {
                $q->latest();
            },
        ]);

        return view('admin.barbers.show', compact('barber'));
    }

    // UPDATE – Edit barber info (name / status / rating, etc.)
    public function update(Request $request, Barber $barber)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            // ✅ same rule as store()
            'status' => 'required|in:available,inactive',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        $barber->update($validated);

        return redirect()
            ->route('admin.barbers.index')
            ->with('success', 'Barber updated successfully.');
    }

    // ✅ UPDATE STATUS via Attendance tab (AJAX)
    // Attendance sends: present | absent | half_shift | leave
    // We convert that into: available / inactive
    public function updateStatus(Request $request, Barber $barber)
    {
        $data = $request->validate([
            // ⚠️ match exactly what you use in data-status in Blade:
            // data-status="present" | "absent" | "half_shift" | "leave"
            'status' => 'required|in:present,absent,half_shift,leave',
        ]);

        $rawStatus   = $data['status'];             // the attendance state
        $isAvailable = $rawStatus === 'present';    // only Present = available

        // ✅ this is what Reservations + POS + cards will read
        $barber->status = $isAvailable ? 'available' : 'inactive';
        $barber->save();

        // For AJAX calls (used by your JS fetch)
        if ($request->wantsJson()) {
            return response()->json([
                'success'      => true,
                'id'           => $barber->id,
                'status'       => $barber->status,   // available / inactive
                'is_available' => $isAvailable,
                'raw_status'   => $rawStatus,        // present / absent / half_shift / leave
            ]);
        }

        // Fallback for normal form POST
        return back()->with('success', 'Barber status updated.');
    }

    // DELETE – removes barber + their reservations (and reviews)
    public function destroy(Barber $barber)
    {
        // If you don't have ON DELETE CASCADE, clean manually:
        Reservation::where('barber_id', $barber->id)->delete();

        if (method_exists($barber, 'reviews')) {
            $barber->reviews()->delete();
        }

        $barber->delete();

        return redirect()
            ->route('admin.barbers.index')
            ->with('success', 'Barber and related reservations deleted.');
    }
}
