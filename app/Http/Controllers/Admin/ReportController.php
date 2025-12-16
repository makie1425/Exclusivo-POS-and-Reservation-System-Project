<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\PosOrder;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Show the transaction history report with filters.
     */
    public function transactionHistory(Request $request)
    {
        $dateFrom = $request->query('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->query('date_to', now()->toDateString());
        $serviceId = $request->query('service_id');
        $barberId = $request->query('barber_id');

        $start = Carbon::parse($dateFrom)->startOfDay();
        $end = Carbon::parse($dateTo)->endOfDay();

        $baseQuery = PosOrder::with(['barber', 'items'])
            ->whereIn('status', ['completed', 'paid'])
            ->whereBetween('created_at', [$start, $end])
            ->when($barberId, fn ($query) => $query->where('barber_id', $barberId))
            ->when($serviceId, fn ($query) => $query->whereHas('items', fn ($itemQuery) => $itemQuery->where('service_id', $serviceId)))
            ->orderBy('created_at', 'desc');

        $walkins = (clone $baseQuery)->where('source_type', 'walkin')->get();
        $reservations = (clone $baseQuery)->where('source_type', 'reservation')->get();
        $totalSales = (clone $baseQuery)->sum('total');

        return view('admin.reports.transactions', [
            'walkins' => $walkins,
            'reservations' => $reservations,
            'totalSales' => $totalSales,
            'services' => Service::orderBy('name')->get(),
            'barbers' => Barber::orderBy('name')->get(),
            'filters' => [
                'date_from' => $start->toDateString(),
                'date_to' => $end->toDateString(),
                'service_id' => $serviceId,
                'barber_id' => $barberId,
            ],
        ]);
    }
}
