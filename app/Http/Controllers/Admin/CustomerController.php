<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\ApplicationOrder;
use App\Models\Invoice;
use App\Models\InvoiceLog;
use App\Models\ApplicationStatus;
use App\Models\ApplicationProgress;
use App\Models\Service;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use App\Services\SmsService;
use App\Models\MessageTemplate;
use App\Services\BrevoMailService;
use Illuminate\Support\Facades\Crypt;

class CustomerController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.customers.index', compact('services'));
    }

    public function data(Request $request)
    {
        $from = $request->from_date ?? now()->subDays(1)->format('Y-m-d');
        $to   = $request->to_date ?? now()->format('Y-m-d');

        $query = Customer::with(['service', 'latestApplicationProgress.status'])->select(['id', 'service_id', 'full_name', 'email', 'mobile_number', 'is_paid', 'payment_date'])->where('is_paid', 1);

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('payment_date', [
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
                if ($row->is_paid == '1') {
                    return '<span class="inline-flex px-3 py-1 font-bold rounded text-xs bg-green-100 text-green-800">Paid</span>';
                }
            })

            ->editColumn('payment_date', function ($row) {
                return $row->payment_date->format('d M Y, h:i A');
            })

            ->addColumn('application_status', function ($row) {
                $status = $row->latestApplicationProgress?->status;

                if (!$status) {
                    return '-';
                }

                $color = getStatusColor($status->colorclass ?? 'gray');

                return '<span class="inline-flex items-center px-3 py-1 font-bold rounded text-xs ' .
                    $color['tailwind'] .
                    '">' . e($status->status_name) . '</span>';
            })

            ->addColumn('actions', function ($row) {
                return '
                    <a href="' . route('admin.customers.show', $row->id) . '" 
                    class="group inline-flex items-center justify-center h-8 w-8 rounded-lg border border-blue-200 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:border-blue-600 transition-all duration-200 shadow-sm" 
                    title="View">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                    </a>
                ';
            })

            ->rawColumns(['service_name', 'is_paid', 'application_status', 'actions'])

            ->make(true);
    }

    public function today()
    {
        $services = Service::all();
        return view('admin.customers.today', compact('services'));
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
            'payment_date'
        ])->whereDate('payment_date', now())->where('is_paid', 1);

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
                if ($row->is_paid == '1') {
                    return '<span class="inline-flex px-3 py-1 font-bold rounded text-xs bg-green-100 text-green-800">Paid</span>';
                }
            })

            ->editColumn('payment_date', function ($row) {
                return $row->payment_date->format('d M Y, h:i A');
            })

            ->addColumn('actions', function ($row) {
                return '
                    <a href="' . route('admin.customers.show', $row->id) . '" 
                    class="group inline-flex items-center justify-center h-8 w-8 rounded-lg border border-blue-200 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:border-blue-600 transition-all duration-200 shadow-sm" 
                    title="View Customer">
                       <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                    </a>
                ';
            })

            ->rawColumns(['service_name', 'is_paid', 'actions'])

            ->make(true);
    }

    public function create()
    {
        return view('admin.customers.create', [
            'cardNumber' => generateCardNumber(),
            'paymentId'   => generatePaymentId(),
            'services' => Service::all()
        ]);
    }

    public function store(Request $request, SmsService $smsService, BrevoMailService $brevoMailService)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'mobile_number' => [
                'required',
                'regex:/^[6-9][0-9]{9}$/',
                Rule::unique('customers', 'mobile_number')
                    ->whereNull('deleted_at'),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('customers', 'email')
                    ->whereNull('deleted_at'),
            ],
            'service_id' => 'required|exists:services,id',

            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'marital_status' => [
                'required',
                Rule::in([
                    'single',
                    'married',
                    'widow',
                    'widower',
                    'separated',
                    'divorced',
                ]),
            ],
            'spouse_name' => 'required_if:marital_status,married|nullable|string|max:255',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_mobile' => [
                'required',
                'regex:/^[6-9][0-9]{9}$/',
                'different:mobile_number',
            ],
            'emergency_contact_email' => 'required|email|max:255|different:email',

            'address' => 'required|string',
            'pin_code' => 'required|string|max:10',
            'police_station_name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',

            'is_address_permanent' => 'required|boolean',

            'permanent_address' => 'required_if:is_address_permanent,0|nullable|string',
            'permanent_pin_code' => [
                'required_if:is_address_permanent,0',
                'nullable',
                'string',
                'regex:/^\d{6}$/',
            ],
            'permanent_city' => 'required_if:is_address_permanent,0|nullable|string|max:100',
            'permanent_state' => 'required_if:is_address_permanent,0|nullable|string|max:100',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            // 'place_of_birth' => 'required|string|max:255',
            'birth_city' => 'required|string|max:191',
            'birth_state' => 'required|string|max:191',
            'birth_district' => 'required|string|max:191',

            'is_ps_gov_emp' => 'required|boolean',

            'education_qualification' => 'required|string|max:255',
            'employment_type' => 'required|string|max:255',
            'organisation_name' => 'required_if:employment_type,Government|string|max:255|nullable',
            'nationality' => 'required|string|max:255',
            'card_number' => 'nullable|string|size:16',
            'amount' => 'nullable|numeric|min:1',
            'payment_id' => 'nullable|string|max:50',
            'payment_date' => 'required|date',
            'is_paid' => 'sometimes|boolean',
        ]);

        if ($validated['marital_status'] !== 'married') {
            $validated['spouse_name'] = null;
        }

        if ($validated['employment_type'] !== 'Government') {
            $validated['organisation_name'] = null;
        }

        if ((int) $validated['is_address_permanent'] === 1) {
            $validated['permanent_address'] = '';
            $validated['permanent_pin_code'] = '';
            $validated['permanent_city'] = '';
            $validated['permanent_state'] = '';
        }

        // $validated['payment_date'] = now();
        $paymentDate = Carbon::parse($request->payment_date)->setTimeFrom(now());

        $validated['payment_date'] = $paymentDate;
        $validated['is_paid'] = 1;
        $validated['registration_step'] = 1;

        $this->createOrConvert($validated, $smsService, $brevoMailService, null, 'create');

        return back()->with('success', 'Customer created successfully');
    }

    public function show(Customer $customer)
    {
        if (!$customer->is_paid) {
            return redirect()->back()
                ->with('error', 'Cannot view details for a Lead customer.');
        }

        $customer->load('applicationDocuments.documentType');

        $invoice = $customer->invoices()->latest()->first();

        $statuses = ApplicationStatus::orderBy('priority_no')->get();

        $passportAccount = $customer->passportAccount;

        $passportPassword = '';

        $services = Service::all();

        if ($passportAccount && $passportAccount->password) {
            try {
                $passportPassword = Crypt::decryptString(
                    $passportAccount->password
                );
            } catch (\Throwable $e) {
                Log::error('Unable to decrypt Passport password.', [
                    'customer_id' => $customer->id,
                    'passport_account_id' => $passportAccount->id,
                    'error' => $e->getMessage(),
                ]);

                $passportPassword = '';
            }
        }
        $predefinedMessages = \App\Models\PreDefinedMessage::select(
            'id',
            'message_name',
            'message_remarks',
            'status_id'
        )->get();

        return view('admin.customers.show', compact('customer', 'statuses', 'predefinedMessages', 'invoice', 'passportAccount', 'passportPassword', 'services'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', [
            'cardNumber' => generateCardNumber(),
            'paymentId'   => generatePaymentId(),
            'customer' => $customer
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $rules = [
            'service_id' => 'required|exists:services,id',
            'full_name' => 'required|string|max:255',
            'mobile_number' => [
                'required',
                'regex:/^[6-9][0-9]{9}$/',
                Rule::unique('customers', 'mobile_number')
                    ->ignore($customer->id)
                    ->whereNull('deleted_at'),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('customers', 'email')
                    ->ignore($customer->id)
                    ->whereNull('deleted_at'),
            ],

            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'marital_status' => [
                'required',
                Rule::in([
                    'single',
                    'married',
                    'widow',
                    'widower',
                    'separated',
                    'divorced',
                ]),
            ],
            'spouse_name' => 'required_if:marital_status,married|nullable|string|max:255',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_mobile' => [
                'required',
                'regex:/^[6-9][0-9]{9}$/',
                'different:mobile_number',
            ],
            'emergency_contact_email' => 'required|email|max:255',

            'address' => 'required|string',
            'pin_code' => 'required|string|max:10',
            'police_station_name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',

            'is_address_permanent' => 'required|boolean',

            'permanent_address' => 'required_if:is_address_permanent,0|nullable|string',
            'permanent_pin_code' => [
                'required_if:is_address_permanent,0',
                'nullable',
                'string',
                'regex:/^\d{6}$/',
            ],
            'permanent_city' => 'required_if:is_address_permanent,0|nullable|string|max:100',
            'permanent_state' => 'required_if:is_address_permanent,0|nullable|string|max:100',

            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            // 'place_of_birth' => 'required|string|max:255',
            'birth_city' => 'required|string|max:191',
            'birth_state' => 'required|string|max:191',
            'birth_district' => 'required|string|max:191',

            'is_ps_gov_emp' => 'required|boolean',

            'education_qualification' => 'required|string|max:255',
            'employment_type' => 'required|string|max:255',
            'organisation_name' => 'required_if:employment_type,Government|string|nullable|max:255',
            'nationality' => 'required|string|max:255'
        ];

        $validatedData = $request->validate($rules);

        $validatedData['spouse_name'] =
            $validatedData['marital_status'] === 'married'
            ? $request->spouse_name
            : null;

        $validatedData['organisation_name'] =
            $validatedData['employment_type'] === 'Government'
            ? $request->organisation_name
            : null;

        if ((int) $validatedData['is_address_permanent'] === 1) {
            $validatedData['permanent_address'] = null;
            $validatedData['permanent_pin_code'] = null;
            $validatedData['permanent_city'] = null;
            $validatedData['permanent_state'] = null;
        }

        $customer->update($validatedData);

        return redirect()->back()->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        DB::transaction(function () use ($customer) {

            $customer->applicationDocuments()->delete();
            $customer->applicationOrders()->delete();
            $customer->applicationProgress()->delete();
            $customer->appointmentLetters()->delete();
            $customer->finalDetails()->delete();
            $customer->tickets()->delete();

            foreach ($customer->invoices as $invoice) {
                $invoice->logs()->delete();
                $invoice->delete();
            }

            $customer->delete();
        });

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    public function convertToCustomer(Request $request, Customer $customer, SmsService $smsService, BrevoMailService $brevoMailService)
    {
        if ($customer->is_paid) {
            return back()->with('error', 'Already converted');
        }

        $validator = Validator::make($request->all(), [
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'marital_status' => [
                'required',
                Rule::in([
                    'single',
                    'married',
                    'widow',
                    'widower',
                    'separated',
                    'divorced',
                ]),
            ],
            'spouse_name' => 'required_if:marital_status,married|nullable|string|max:255',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_mobile' => [
                'required',
                'regex:/^[6-9][0-9]{9}$/',
                'different:mobile_number',
            ],
            'emergency_contact_email' => 'required|email|max:255',

            'address' => 'required|string',
            'pin_code' => 'required|string|max:10',
            'police_station_name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',

            'is_address_permanent' => 'required|boolean',

            'permanent_address' => 'required_if:is_address_permanent,0|nullable|string',
            'permanent_pin_code' => [
                'required_if:is_address_permanent,0',
                'nullable',
                'string',
                'regex:/^\d{6}$/',
            ],
            'permanent_city' => 'required_if:is_address_permanent,0|nullable|string|max:100',
            'permanent_state' => 'required_if:is_address_permanent,0|nullable|string|max:100',

            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            // 'place_of_birth' => 'required|string|max:255',
            'birth_city' => 'required|string|max:191',
            'birth_state' => 'required|string|max:191',
            'birth_district' => 'required|string|max:191',

            'is_ps_gov_emp' => 'required|boolean',

            'education_qualification' => 'required|string|max:255',
            'employment_type' => 'required|string|max:255',
            'organisation_name' => 'required_if:employment_type,Government|string|nullable|max:255',
            'nationality' => 'required|string|max:255',
            'card_number' => 'nullable|string|size:16',
            'amount' => 'nullable|numeric|min:1',
            'payment_id' => 'nullable|string|max:50',
            'payment_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.customer.search.form')
                ->withErrors($validator)
                ->withInput()
                ->with([
                    'mobileNo' => $customer->mobile_number,
                    'customer_id' => $customer->id
                ]);
        }

        $validated = $validator->validated();

        $paymentDate = Carbon::parse($validated['payment_date'])->setTimeFrom(now());

        $validated['payment_date'] = $paymentDate;

        if ($validated['marital_status'] !== 'married') {
            $validated['spouse_name'] = null;
        }

        if ($validated['employment_type'] !== 'Government') {
            $validated['organisation_name'] = null;
        }

        if ((int) $validated['is_address_permanent'] === 1) {
            $validated['permanent_address'] = null;
            $validated['permanent_pin_code'] = null;
            $validated['permanent_city'] = null;
            $validated['permanent_state'] = null;
        }

        $validated['is_paid'] = true;

        $this->createOrConvert($validated, $smsService, $brevoMailService, $customer, 'convert');

        return redirect()
            ->route('admin.customers.show', $customer->id)
            ->with('success', 'Lead converted successfully')
            ->withFragment('info');
    }

    private function createOrConvert($validated, SmsService $smsService, BrevoMailService $brevoMailService, $customer = null, $type = 'create')
    {
        return DB::transaction(function () use ($validated, $customer, $type, $smsService, $brevoMailService) {

            $isPaid = $validated['is_paid'];

            // $customerData = collect($validated)->except([
            //     'amount',
            //     'card_number',
            //     'payment_id',
            //     'payment_date',
            // ])->toArray();


            // $customerData['payment_date'] = $isPaid ? now() : null;

            $customerData = collect($validated)->except([
                'amount',
                'card_number',
                'payment_id',
            ])->toArray();

            $customerData['payment_date'] = $isPaid
                ? $validated['payment_date']
                : null;

            $customerData['registration_step'] = $isPaid ? 5 : 1;

            if ($customer) {
                $customer->update($customerData);
            } else {
                $customer = Customer::create($customerData);
            }

            if (!$isPaid) {
                return $customer;
            }

            // $netAmount = $validated['amount'] ?? 0;

            $cardNumber = $validated['card_number'] ?? generateCardNumber();
            $paymentId  = $validated['payment_id'] ?? generatePaymentId();

            $cgst = $sgst = $igst = 0;

            // if (strtolower($validated['state']) === 'gujarat') {
            //     $cgst = round($netAmount * 0.09, 2);
            //     $sgst = round($netAmount * 0.09, 2);
            // } else {
            //     $igst = round($netAmount * 0.18, 2);
            // }

            // $totalAmount = $netAmount + $cgst + $sgst + $igst;

            $totalAmount = $validated['amount'] ?? 0;
            $netAmount = ($totalAmount * 100) / 118;

            if (strtolower($validated['state']) === 'gujarat') {
                $cgst = round($netAmount * 0.09, 2);
                $sgst = round($netAmount * 0.09, 2);
            } else {
                $igst = round($netAmount * 0.18, 2);
            }

            $order = ApplicationOrder::create([
                'customer_id' => $customer->id,
                'card_number' => $cardNumber,
                'amount' => $totalAmount,
                'payment_id' => $paymentId,
            ]);

            $invoice = Invoice::create([
                'customer_id' => $customer->id,
                'service_id' => $customer->service_id,
                'order_id' => $order->id,
                // 'inv_date' => now(),
                'inv_date' => $validated['payment_date']->format('Y-m-d'),
                'net_amount' => $netAmount,
                'cgst' => $cgst,
                'sgst' => $sgst,
                'igst' => $igst,
                'total_amount' => $totalAmount
            ]);

            $invoice->inv_no = 'INV_' . $invoice->id;
            $invoice->save();

            InvoiceLog::create([
                'invoice_id' => $invoice->id,
                'user_id' => auth()->id(),
                'log_detail' => $type === 'convert'
                    ? 'Convert Lead to Customer'
                    : 'Create New Customer',
                'card_number' => $order->id
            ]);

            if (!empty($customer->mobile_number)) {
                $smsService->sendTemplateSms(
                    $customer->mobile_number,
                    'account-sms'
                );
            }

            if (!empty($customer->email)) {
                $messageTemplate = MessageTemplate::where('slug', 'application-submitted-sms')->first();
                if ($messageTemplate) {
                    $html = view(
                        'emails.sms_message',
                        [
                            'customer' => $customer,
                            'message'  => $messageTemplate->message,
                        ]
                    )->render();

                    $subject = 'Welcome to Passport Suvidha';

                    $brevoMailService->sendBrevoHtmlMail(
                        $customer->email,
                        $customer->full_name,
                        $subject,
                        $html
                    );
                }
            }

            return $customer;
        });
    }

    public function activate(Customer $customer)
    {
        $customer->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.customers.show', $customer->id)
            ->with('success', 'Customer activated successfully')
            ->withFragment('actions');
    }

    public function deactivate(Customer $customer)
    {
        $customer->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.customers.show', $customer->id)
            ->with('success', 'Customer deactivated successfully')
            ->withFragment('actions');
    }

    // public function povSuccess20dData(Request $request)
    // {
    //     $fromDate = $request->filled('from_date')
    //         ? \Carbon\Carbon::parse($request->from_date)->startOfDay()
    //         : now()->startOfDay();

    //     $toDate = $request->filled('to_date')
    //         ? \Carbon\Carbon::parse($request->to_date)->endOfDay()
    //         : now()->endOfDay();


    //     $query = Customer::select([
    //         'customers.id',
    //         'customers.service_id',
    //         'customers.full_name',
    //         'customers.email',
    //         'customers.mobile_number',
    //         'customers.is_paid',
    //         'customers.payment_date',
    //     ])
    //         ->addSelect([
    //             'success_date' => ApplicationProgress::select('status_date')
    //                 ->whereColumn(
    //                     'application_progress.customer_id',
    //                     'customers.id'
    //                 )
    //                 ->where('id', function ($subQuery) {

    //                     $subQuery->select('latest_progress.id')
    //                         ->from('application_progress as latest_progress')
    //                         ->whereColumn(
    //                             'latest_progress.customer_id',
    //                             'application_progress.customer_id'
    //                         )
    //                         ->whereNull('latest_progress.deleted_at')
    //                         ->orderByDesc('latest_progress.id')
    //                         ->limit(1);
    //                 })
    //                 ->limit(1),
    //         ])
    //         ->where('customers.is_paid', 1)
    //         ->whereHas('applicationProgress', function ($q) use (
    //             $fromDate,
    //             $toDate
    //         ) {
    //             $q->where(
    //                 'application_progress.id',
    //                 function ($subQuery) {

    //                     $subQuery->select('latest_progress.id')
    //                         ->from('application_progress as latest_progress')
    //                         ->whereColumn(
    //                             'latest_progress.customer_id',
    //                             'application_progress.customer_id'
    //                         )
    //                         ->whereNull('latest_progress.deleted_at')
    //                         ->orderByDesc('latest_progress.id')
    //                         ->limit(1);
    //                 }
    //             )
    //                 ->whereHas('status', function ($statusQuery) {

    //                     $statusQuery->where(
    //                         'slug',
    //                         'pov_success'
    //                     );
    //                 })
    //                 ->whereBetween(
    //                     \DB::raw(
    //                         'DATE_ADD(application_progress.status_date, INTERVAL 20 DAY)'
    //                     ),
    //                     [
    //                         $fromDate,
    //                         $toDate,
    //                     ]
    //                 );
    //         });

    //     if ($request->filled('service')) {

    //         $query->where(
    //             'customers.service_id',
    //             $request->service
    //         );
    //     }

    //     return DataTables::of($query)

    //         ->addIndexColumn()

    //         ->addColumn('service_name', function ($row) {

    //             if (!$row->service) {
    //                 return '-';
    //             }

    //             $isTatkal = str_starts_with(
    //                 $row->service->service_code,
    //                 'TP'
    //             );

    //             return '<span>'
    //                 . ($isTatkal ? '🔴 ' : '🟢 ')
    //                 . e($row->service->service_name)
    //                 . '</span>';
    //         })

    //         ->addColumn('customer_name', function ($row) {

    //             return Str::title(
    //                 strtolower($row->full_name)
    //             );
    //         })


    //         ->editColumn('is_paid', function ($row) {

    //             return '
    //             <span class="inline-flex px-3 py-1 font-bold rounded text-xs bg-green-100 text-green-800">
    //                 Paid
    //             </span>
    //         ';
    //         })

    //         ->editColumn('payment_date', function ($row) {

    //             return $row->payment_date
    //                 ? $row->payment_date->format('d M Y, h:i A')
    //                 : '-';
    //         })

    //         ->editColumn('success_date', function ($row) {

    //             return $row->success_date
    //                 ? \Carbon\Carbon::parse(
    //                     $row->success_date
    //                 )->format('d M Y, h:i A')
    //                 : '-';
    //         })

    //         ->addColumn('actions', function ($row) {

    //             return '
    //             <a href="' . route(
    //                 'admin.customers.show',
    //                 $row->id
    //             ) . '"
    //                 class="group inline-flex items-center justify-center h-8 w-8 rounded-lg border border-blue-200 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:border-blue-600 transition-all duration-200 shadow-sm"
    //                 title="View">

    //                 <svg xmlns="http://www.w3.org/2000/svg"
    //                     class="h-5 w-5"
    //                     fill="none"
    //                     viewBox="0 0 24 24"
    //                     stroke="currentColor">

    //                     <path
    //                         stroke-linecap="round"
    //                         stroke-linejoin="round"
    //                         stroke-width="2"
    //                         d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

    //                     <path
    //                         stroke-linecap="round"
    //                         stroke-linejoin="round"
    //                         stroke-width="2"
    //                         d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7z" />

    //                 </svg>

    //             </a>
    //         ';
    //         })

    //         ->rawColumns([
    //             'service_name',
    //             'is_paid',
    //             'actions'
    //         ])

    //         ->make(true);
    // }

    public function povSuccess20d()
    {
        $services = Service::select('id', 'service_name')
            ->where('service_code', 'like', 'NP%')
            ->orderBy('service_name')
            ->get();

        return view('admin.customers.povSuccess20d', compact('services'));
    }
    public function povSuccess7d()
    {
        $services = Service::select('id', 'service_name')
            ->where('service_code', 'like', 'TP%')
            ->orderBy('service_name')
            ->get();

        return view('admin.customers.povSuccess7d', compact('services'));
    }
    public function povSuccess20dData(Request $request)
    {
        return $this->povSuccessData($request, 'NP');
    }
    public function povSuccess7dData(Request $request)
    {
        return $this->povSuccessData($request, 'TP');
    }

    public function povSuccessReissue20d()
    {
        $services = Service::select('id', 'service_name')
            ->where('service_code', 'like', 'RP%')
            ->orderBy('service_name')
            ->get();

        return view('admin.customers.povSuccessReissue20d', compact('services'));
    }

    public function povSuccessReissue20dData(Request $request)
    {
        return $this->povSuccessData($request, 'RP');
    }

    private function povSuccessData(Request $request, string $type)
    {
        $type = strtoupper($type);

        if (!in_array($type, ['TP', 'NP', 'RP'], true)) {
            abort(400, 'Invalid passport service type.');
        }

        // Normal = 20 days; Tatkal = 7 days; Re-Issue = 20 days.
        $days = $type === 'TP' ? 7 : 20;

        $fromDate = $request->filled('from_date')
            ? \Carbon\Carbon::parse($request->from_date)->startOfDay()
            : now()->startOfDay();

        $toDate = $request->filled('to_date')
            ? \Carbon\Carbon::parse($request->to_date)->endOfDay()
            : now()->endOfDay();

        $query = Customer::query()
            ->select([
                'customers.id',
                'customers.service_id',
                'customers.full_name',
                'customers.email',
                'customers.mobile_number',
                'customers.is_paid',
                'customers.payment_date',
            ])

            // Get the status date of the latest progress record.
            ->addSelect([
                'success_date' => DB::table('application_progress as latest_progress')
                    ->select('latest_progress.status_date')
                    ->whereColumn(
                        'latest_progress.customer_id',
                        'customers.id'
                    )
                    ->orderByDesc('latest_progress.id')
                    ->limit(1),
            ])

            ->where('customers.is_paid', 1)

            // The latest progress record must be POV Success
            // and its reminder due date must fall in the selected range.
            ->whereHas('applicationProgress', function ($progressQuery) use (
                $fromDate,
                $toDate,
                $days
            ) {
                $progressQuery
                    ->whereIn('application_progress.id', function ($subQuery) {
                        $subQuery
                            ->selectRaw('MAX(latest_progress.id)')
                            ->from('application_progress as latest_progress')
                            ->whereColumn(
                                'latest_progress.customer_id',
                                'application_progress.customer_id'
                            );
                    })

                    ->whereHas('status', function ($statusQuery) {
                        $statusQuery->where('slug', 'pov_success');
                    })

                    ->whereBetween(
                        DB::raw(
                            "DATE_ADD(application_progress.status_date, INTERVAL {$days} DAY)"
                        ),
                        [$fromDate, $toDate]
                    );
            })

            // Filter by passport type.
            ->whereHas('service', function ($serviceQuery) use ($type) {
                $serviceQuery->where(
                    'service_code',
                    'like',
                    $type . '%'
                );
            });

        // Optional service filter.
        if ($request->filled('service')) {
            $query->where('customers.service_id', $request->service);
        }

        return DataTables::of($query)
            ->addIndexColumn()

            ->addColumn('service_name', function ($row) {
                if (!$row->service) {
                    return '-';
                }

                // $isTatkal = str_starts_with(
                //     $row->service->service_code ?? '',
                //     'TP'
                // );

                // return '<span>'
                //     . ($isTatkal ? '🔴 ' : '🟢 ')
                //     . e($row->service->service_name)
                //     . '</span>';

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
                return \Illuminate\Support\Str::title(
                    strtolower($row->full_name ?? '')
                );
            })

            ->editColumn('is_paid', function ($row) {
                return '<span class="inline-flex px-3 py-1 font-bold rounded text-xs bg-green-100 text-green-800">Paid</span>';
            })

            ->editColumn('payment_date', function ($row) {
                return $row->payment_date
                    ? \Carbon\Carbon::parse($row->payment_date)
                    ->format('d M Y, h:i A')
                    : '-';
            })

            ->editColumn('success_date', function ($row) {
                return $row->success_date
                    ? \Carbon\Carbon::parse($row->success_date)
                    ->format('d M Y, h:i A')
                    : '-';
            })

            ->addColumn('actions', function ($row) {
                return '<a href="' . route('admin.customers.show', $row->id) . '"
                class="group inline-flex items-center justify-center h-8 w-8 rounded-lg border border-blue-200 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:border-blue-600 transition-all duration-200 shadow-sm"
                title="View">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
            </a>';
            })

            ->rawColumns(['service_name', 'is_paid', 'actions'])
            ->make(true);
    }
}
