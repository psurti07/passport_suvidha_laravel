<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class PricingController extends Controller
{
    public function index()
    {
        return view('admin.pricing.index');
    }

    // Fetch Services Using DataTables
    public function data(Request $request)
    {
        $query = Service::select([
            'id',
            'service_name',
            'service_code',
            'service_gov_amount',
            'service_charges',
            'service_gst',
            'service_total_amount',
            'created_at',
            'updated_at'
        ]);

        return DataTables::of($query)

            ->addIndexColumn()

            // Service Name
            ->addColumn('service_name', function ($row) {
                return $row->service_name ?? 'N/A';
            })

            // Service Code
            ->addColumn('service_code', function ($row) {
                return $row->service_code ?? 'N/A';
            })

            // Government Amount
            ->editColumn('service_gov_amount', function ($row) {
                return '₹' . number_format($row->service_gov_amount, 2);
            })

            // Service Charges
            ->editColumn('service_charges', function ($row) {
                return '₹' . number_format($row->service_charges, 2);
            })

            // GST
            ->editColumn('service_gst', function ($row) {
                return '₹' . number_format($row->service_gst, 2);
            })

            // Total Amount
            ->editColumn('service_total_amount', function ($row) {
                return '₹' . number_format($row->service_total_amount, 2);
            })

            // Updated Date
            ->editColumn('updated_at', function ($row) {
                return $row->updated_at
                    ? $row->updated_at->format('d M Y, h:i A')
                    : 'N/A';
            })

            // Search Service Name
            ->filterColumn('service_name', function ($query, $keyword) {
                $query->where('service_name', 'like', "%{$keyword}%");
            })

            // Search Service Code
            ->filterColumn('service_code', function ($query, $keyword) {
                $query->where('service_code', 'like', "%{$keyword}%");
            })

            // Action Buttons
            ->addColumn('actions', function ($row) {
                return '
        <button type="button"
            onclick="editPricing(' . $row->id . ')"
            class="group inline-flex items-center justify-center h-9 w-9 rounded-lg border border-yellow-200 bg-yellow-50 text-yellow-600 hover:bg-yellow-100 hover:border-yellow-600 transition-all duration-200 shadow-sm"
            title="Edit Pricing">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
        </button>
    ';
            })

            ->rawColumns([
                'service_total_amount',
                'actions'
            ])

            ->make(true);
    }

    // Edit Pricing Page
    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return response()->json([
            'service' => $service
        ]);
    }

    // Update Service Pricing
    public function update(Request $request, $id)
    {
        $request->validate([
            'service_gov_amount' => 'required|numeric|min:0',
            'service_charges' => 'required|numeric|min:0',
            'service_gst' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {

            $service = Service::findOrFail($id);

            $govAmount = $request->service_gov_amount;
            $charges = $request->service_charges;
            $gst = $request->service_gst;

            // Calculate Total Amount
            $totalAmount = $charges + $gst;

            // Update Service
            $service->update([
                'service_gov_amount' => $govAmount,
                'service_charges' => $charges,
                'service_gst' => $gst,
                'service_total_amount' => $totalAmount,
            ]);
        });

        return redirect()
            ->route('admin.pricing.index')
            ->with('success', 'Service pricing updated successfully!');
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'service_charges' => 'required|numeric|min:0',
            'service_gst' => 'required|numeric|min:0',
        ]);

        $charges = $validated['service_charges'];
        $gst = $validated['service_gst'];

        $total = $charges + $gst;

        DB::transaction(function () use ($charges, $gst, $total) {

            Service::query()->update([
                'service_charges' => $charges,
                'service_gst' => $gst,
                'service_total_amount' => $total,
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.pricing.index')
            ->with('success', 'Pricing updated successfully for all services.');
    }
}
