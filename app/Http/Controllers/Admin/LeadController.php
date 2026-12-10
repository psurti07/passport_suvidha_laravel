<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Customer;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class LeadController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.leads.index', compact('services'));
    }

    public function data(Request $request)
    {
        $from = $request->from_date ?? now()->subDays(1)->format('Y-m-d');
        $to   = $request->to_date ?? now()->format('Y-m-d');

        $query = Customer::with('service')->select([
            'id',
            'service_id',
            'full_name',
            'email',
            'mobile_number',
            'is_paid',
            'created_at'
        ])->where('is_paid', 0);

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('created_at', [
                $from . ' 00:00:00',
                $to . ' 23:59:59'
            ]);
        }

        if ($request->service) {
            $query->where('service_id', $request->service);
        }

        return DataTables::of($query)

            ->addIndexColumn()

            ->addColumn('service_name', function ($row) {
                if (!$row->service) {
                    return '-';
                }
                $isTatkal = str_starts_with($row->service->service_code, 'TP');
                $isReissue = str_starts_with($row->service->service_code, 'RP');
                return '<span>'
                    . (
                        $isTatkal
                        ? '🔴'
                        : ($isReissue ? '🔵' : '🟢')
                    ) . $row->service->service_name . '
                        </span>';
            })

            ->addColumn('customer_name', function ($row) {
                return Str::title(strtolower($row->full_name));
            })

            ->editColumn('is_paid', function ($row) {
                if ($row->is_paid == '0') {
                    return '<span class="inline-flex px-3 py-1 font-bold rounded text-xs bg-yellow-100 text-yellow-800">Lead</span>';
                }
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y, h:i A');
            })

            ->addColumn('actions', function ($row) {
                return '
                    <form action="' . route('admin.customer.search') . '" method="POST" style="display:inline;">
                        ' . csrf_field() . '
                        <input type="hidden" name="search" value="' . $row->mobile_number . '">
                        <button type="submit" class="group inline-flex items-center justify-center h-8 w-8 rounded-lg border border-blue-200 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:border-blue-600 transition-all duration-200 shadow-sm" title="View">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </form>
                ';
            })

            ->rawColumns(['service_name', 'is_paid', 'actions'])

            ->make(true);
    }

    public function today()
    {
        $services = Service::all();
        return view('admin.leads.today', compact('services'));
    }

    public function todayData(Request $request)
    {
        $query = Customer::select([
            'id',
            'service_id',
            'full_name',
            'email',
            'mobile_number',
            'is_paid',
            'created_at'
        ])->whereDate('created_at', now())->where('is_paid', 0);

        if ($request->service) {
            $query->where('service_id', $request->service);
        }

        return DataTables::of($query)

            ->addIndexColumn()

            ->addColumn('service_name', function ($row) {
                if (!$row->service) {
                    return '-';
                }
                $isTatkal = str_starts_with($row->service->service_code, 'TP');
                $isReissue = str_starts_with($row->service->service_code, 'RP');
                return '<span>'
                    . (
                        $isTatkal
                        ? '🔴'
                        : ($isReissue ? '🔵' : '🟢')
                    ) . $row->service->service_name . '
                        </span>';
            })

            ->addColumn('customer_name', function ($row) {
                return Str::title(strtolower($row->full_name));
            })

            ->editColumn('is_paid', function ($row) {
                if ($row->is_paid == '0') {
                    return '<span class="inline-flex px-3 py-1 font-bold rounded text-xs bg-yellow-100 text-yellow-800">Lead</span>';
                }
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y, h:i A');
            })

            ->addColumn('actions', function ($row) {
                return '
                    <form action="' . route('admin.customer.search') . '" method="POST" style="display:inline;">
                        ' . csrf_field() . '
                        <input type="hidden" name="search" value="' . $row->mobile_number . '">
                        <button type="submit" class="group inline-flex items-center justify-center h-8 w-8 rounded-lg border border-blue-200 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:border-blue-600 transition-all duration-200 shadow-sm" title="View">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </form>
                ';
            })

            ->rawColumns(['service_name', 'is_paid', 'actions'])

            ->make(true);
    }

    public function destroy(Customer $customer)
    {
        if ($customer->is_paid == 1) {
            return back()->with("error", 'Registered customers cannot be deleted as leads.');
        }
        $customer->delete();
        return redirect()
            ->route('admin.customer.search')
            ->with('success', 'Lead deleted successfully.');
    }
}
