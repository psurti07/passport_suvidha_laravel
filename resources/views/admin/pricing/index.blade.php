@extends('layouts.app')

@section('title', 'Pricing Management')

@section('content')

    <div class="mx-auto">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100">

            <div class="p-4 sm:p-6 lg:p-8">

                {{-- Header --}}
                <div class="flex flex-col md:flex-row justify-between items-center mb-6">

                    <div class="flex items-center gap-4 mb-3 md:mb-6">

                        <h2
                            class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                            PRICING MANAGEMENT
                        </h2>
                        <button type="button" onclick="openBulkPricingModal()"
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            <i class="fas fa-edit mr-1"></i> Update All Services
                        </button>

                    </div>

                </div>

                {{-- Information --}}
                {{-- <div class="mb-5 p-4 bg-blue-50 border border-blue-100 rounded-lg">

                    <p class="text-sm text-blue-800 font-semibold">
                        Manage Service Pricing
                    </p>

                    <p class="text-sm text-blue-700 mt-1">
                        Update government fees, service charges and GST.
                        All updated prices are saved in the services table.
                    </p>

                </div> --}}

                {{-- Success Message --}}
                {{-- @if (session('success'))
                    <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif --}}

                {{-- DataTable --}}
                <div class="mt-4 overflow-x-auto">

                    <div class="whitespace-nowrap text-sm text-gray-700">

                        <table id="pricing-table" class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-blue-50">

                                <tr>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        ID
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Service Name
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Service Code
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Government Amount
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Service Charges
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        GST
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Total Amount
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Last Updated
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Actions
                                    </th>

                                </tr>

                            </thead>

                            <tbody></tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Edit Pricing Modal --}}

    <div id="pricingModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">

        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">

            {{-- Modal Header --}}
            <div class="flex justify-between items-center border-b p-5 sticky top-0 bg-white z-10">

                <h3 id="pricingModalTitle" class="text-xl font-bold text-gray-800">
                    EDIT SERVICE PRICING
                </h3>

                <button type="button" onclick="closePricingModal()" class="text-gray-500 text-2xl hover:text-gray-800">
                    &times;
                </button>

            </div>

            {{-- Form --}}
            <form id="pricingForm" action="" method="POST" class="p-6">

                @csrf

                <input type="hidden" name="_method" id="pricingMethod" value="PUT">
                <input type="hidden" name="modal_mode" id="modal_mode" value="edit">
                <input type="hidden" name="service_id" id="pricing_service_id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Service Name --}}
                    <div>
                        <label class="block font-semibold mb-2 text-sm text-gray-700">
                            Service Name
                        </label>

                        <input type="text" id="pricing_service_name" readonly
                            class="w-full border rounded-lg p-3 bg-gray-50 text-gray-600">
                    </div>

                    {{-- Service Code --}}
                    <div>
                        <label class="block font-semibold mb-2 text-sm text-gray-700">
                            Service Code
                        </label>

                        <input type="text" id="pricing_service_code" readonly
                            class="w-full border rounded-lg p-3 bg-gray-50 text-gray-600">
                    </div>

                    {{-- Government Amount --}}
                    <div>
                        <label class="block font-semibold mb-2 text-sm text-gray-700">
                            Government Amount (₹)
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="number" name="service_gov_amount" id="gov_amount" step="0.01" min="0"
                            required value="{{ old('service_gov_amount') }}"
                            class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">

                        @error('service_gov_amount')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Service Charges --}}
                    <div>
                        <label class="block font-semibold mb-2 text-sm text-gray-700">
                            Service Charges (₹)
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="number" name="service_charges" id="service_charges" step="0.01" min="0"
                            required value="{{ old('service_charges') }}"
                            class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">

                        @error('service_charges')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- GST --}}
                    <div>
                        <label class="block font-semibold mb-2 text-sm text-gray-700">
                            GST Amount (₹)
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="number" name="service_gst" id="service_gst" step="0.01" min="0" required
                            value="{{ old('service_gst') }}"
                            class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">

                        @error('service_gst')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Total Amount --}}
                    <div>
                        <label class="block font-semibold mb-2 text-sm text-gray-700">
                            Total Amount (₹)
                            <span class="text-red-500">*</span>
                        </label>

                        <input type="number" id="total_amount" step="0.01" min="0" required
                            class="w-full border border-blue-300 bg-blue-50 text-blue-700 font-bold rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">

                        <p class="text-xs text-gray-500 mt-1">
                            Edit total or charges/GST to calculate automatically.
                        </p>
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="flex justify-end gap-3 mt-7 border-t pt-5">

                    <button type="button" onclick="closePricingModal()"
                        class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                        Cancel
                    </button>

                    <button type="submit" id="pricingSubmit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700
    disabled:opacity-60 disabled:cursor-not-allowed inline-flex items-center gap-2">

                        <svg id="pricingSubmitLoader" class="hidden animate-spin h-5 w-5 text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">

                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4">
                            </circle>

                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                            </path>

                        </svg>

                        <span id="pricingSubmitText">Update Pricing</span>

                    </button>

                </div>

            </form>

        </div>
    </div>



    {{-- Bulk Pricing Update Modal --}}
    <div id="bulkPricingModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">

        <div class="bg-white rounded-xl shadow-xl w-full max-w-xl">

            <div class="flex justify-between items-center border-b p-5">
                <h3 class="text-xl font-bold text-gray-800">
                    UPDATE ALL SERVICES
                </h3>

                <button type="button" onclick="closeBulkPricingModal()" class="text-gray-500 text-2xl">&times;</button>
            </div>

            <form action="{{ route('admin.pricing.bulk-update') }}" method="POST" id="bulkPricingForm" class="p-6">

                @csrf

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-5">
                    <p class="text-sm text-yellow-800">
                        This will apply the same service charges and GST to every
                        service. Government amounts will remain unchanged.
                    </p>
                </div>

                <div class="space-y-4">

                    <div>
                        <label class="block font-semibold mb-2 text-sm">
                            Service Charges (₹)
                        </label>

                        <input type="number" name="service_charges" id="bulk_service_charges" min="0"
                            step="0.01" required class="w-full border rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2 text-sm">
                            GST Amount (₹)
                        </label>

                        <input type="number" name="service_gst" id="bulk_service_gst" min="0" step="0.01"
                            required class="w-full border rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block font-semibold mb-2 text-sm">
                            Total Amount (₹)
                        </label>

                        <input type="number" id="bulk_total_amount" min="0" step="0.01" required
                            class="w-full border border-blue-300 bg-blue-50
                        text-blue-700 font-bold rounded-lg p-3">

                        <p class="text-xs text-gray-500 mt-1">
                            Total = Service Charges + GST
                        </p>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-6 border-t pt-5">

                    <button type="button" onclick="closeBulkPricingModal()"
                        class="px-5 py-2 bg-gray-500 text-white rounded-lg">
                        Cancel
                    </button>

                    <button type="button" onclick="confirmBulkPricingUpdate()"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700
    disabled:opacity-60 disabled:cursor-not-allowed inline-flex items-center gap-2">
                        Update All Services
                    </button>

                </div>

            </form>
        </div>
    </div>


@endsection


@push('scripts')
    <script src="{{ asset('js/confirm-actions.js') }}"></script>
    <script>
        // Open bulk pricing modal
        function openBulkPricingModal() {
            document.getElementById('bulkPricingForm').reset();
            document.getElementById('bulkPricingModal').classList.remove('hidden');
        }

        // Close bulk pricing modal
        function closeBulkPricingModal() {
            document.getElementById('bulkPricingModal').classList.add('hidden');
        }

        // Charges + GST = Total
        function calculateBulkTotal() {

            const charges = parseFloat(
                document.getElementById('bulk_service_charges').value
            ) || 0;

            const gst = parseFloat(
                document.getElementById('bulk_service_gst').value
            ) || 0;

            document.getElementById('bulk_total_amount').value =
                (charges + gst).toFixed(2);
        }

        // Total = Charges + GST (18% GST)
        function calculateBulkFromTotal() {

            const total = parseFloat(
                document.getElementById('bulk_total_amount').value
            ) || 0;

            const charges = total / 1.18;
            const gst = total - charges;

            document.getElementById('bulk_service_charges').value =
                charges.toFixed(2);

            document.getElementById('bulk_service_gst').value =
                gst.toFixed(2);
        }

        document.getElementById('bulk_service_charges')
            .addEventListener('input', calculateBulkTotal);

        document.getElementById('bulk_service_gst')
            .addEventListener('input', calculateBulkTotal);

        document.getElementById('bulk_total_amount')
            .addEventListener('input', calculateBulkFromTotal);

        // Laravel Routes
        const pricingEditUrlTemplate = @json(route('admin.pricing.edit', ['id' => 'SERVICE_ID']));

        const pricingUpdateUrlTemplate = @json(route('admin.pricing.update', ['id' => 'SERVICE_ID']));


        // Open Edit Pricing Modal
        function editPricing(id) {

            const editUrl = pricingEditUrlTemplate.replace('SERVICE_ID', id);

            fetch(editUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })

                .then(response => {

                    if (!response.ok) {
                        throw new Error('Unable to load service pricing.');
                    }

                    return response.json();

                })

                .then(data => {

                    const service = data.service;

                    const form = document.getElementById('pricingForm');

                    form.reset();

                    form.action = pricingUpdateUrlTemplate.replace('SERVICE_ID', id);

                    document.getElementById('pricingMethod').value = 'PUT';

                    document.getElementById('pricing_service_id').value = id;

                    document.getElementById('pricing_service_name').value =
                        service.service_name || '';

                    document.getElementById('pricing_service_code').value =
                        service.service_code || '';

                    document.getElementById('gov_amount').value =
                        service.service_gov_amount ?? 0;

                    document.getElementById('service_charges').value =
                        service.service_charges ?? 0;

                    document.getElementById('service_gst').value =
                        service.service_gst ?? 0;

                    calculateTotal();

                    resetPricingButton();

                    document.getElementById('pricingModal').classList.remove('hidden');

                })

                .catch(error => {

                    alert(error.message);

                });

        }


        // GST Rate
        const GST_RATE = 18;

        // When Service Charges or GST changes, update Total
        function calculateTotal() {

            const charges = parseFloat(
                document.getElementById('service_charges').value
            ) || 0;

            const gst = parseFloat(
                document.getElementById('service_gst').value
            ) || 0;

            const total = charges + gst;

            document.getElementById('total_amount').value = total.toFixed(2);
        }


        // When Total changes, calculate Service Charges and GST
        function calculateFromTotal() {

            const total = parseFloat(
                document.getElementById('total_amount').value
            ) || 0;

            // Total includes 18% GST
            const charges = total / (1 + (GST_RATE / 100));

            const gst = total - charges;

            document.getElementById('service_charges').value = charges.toFixed(2);

            document.getElementById('service_gst').value = gst.toFixed(2);
        }


        // Charges and GST update Total
        document.getElementById('service_charges')
            .addEventListener('input', calculateTotal);

        document.getElementById('service_gst')
            .addEventListener('input', calculateTotal);

        // Total updates Charges and GST
        document.getElementById('total_amount')
            .addEventListener('input', calculateFromTotal);


        // Reset Submit Button
        function resetPricingButton() {

            const button = document.getElementById('pricingSubmit');

            button.disabled = false;

            document.getElementById('pricingSubmitLoader').classList.add('hidden');

            document.getElementById('pricingSubmitText').innerText = 'Update Pricing';

            button.classList.remove('bg-gray-500', 'cursor-not-allowed');

            button.classList.add('bg-blue-600', 'hover:bg-blue-700');

        }


        // Close Modal
        function closePricingModal() {

            document.getElementById('pricingModal').classList.add('hidden');

        }


        // Close Modal on Outside Click
        document.getElementById('pricingModal').addEventListener('click', function(event) {

            if (event.target === this) {
                closePricingModal();
            }

        });


        // Submit Button Loader
        document.getElementById('pricingForm').addEventListener('submit', function() {

            const button = document.getElementById('pricingSubmit');

            if (button.disabled) {
                return;
            }

            button.disabled = true;

            document.getElementById('pricingSubmitLoader').classList.remove('hidden');

            document.getElementById('pricingSubmitText').innerText = 'Updating...';

            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');

            button.classList.add('bg-gray-500', 'cursor-not-allowed');

        });


        // DataTable
        $(document).ready(function() {

            let table = $('#pricing-table').DataTable({

                processing: true,

                serverSide: true,

                responsive: false,

                scrollX: true,

                autoWidth: false,

                order: [
                    [7, 'desc']
                ],

                ajax: {
                    url: "{{ route('admin.pricing.data') }}"
                },

                columns: [

                    {
                        data: null,
                        name: 'sr_no',
                        orderable: false,
                        searchable: false,

                        render: function(data, type, row, meta) {

                            let total = meta.settings._iRecordsDisplay;

                            let index = meta.row + meta.settings._iDisplayStart;

                            return total - index;

                        }
                    },

                    {
                        data: 'service_name',
                        name: 'service_name'
                    },

                    {
                        data: 'service_code',
                        name: 'service_code'
                    },

                    {
                        data: 'service_gov_amount',
                        name: 'service_gov_amount'
                    },

                    {
                        data: 'service_charges',
                        name: 'service_charges'
                    },

                    {
                        data: 'service_gst',
                        name: 'service_gst'
                    },

                    {
                        data: 'service_total_amount',
                        name: 'service_total_amount'
                    },

                    {
                        data: 'updated_at',
                        name: 'updated_at'
                    },

                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }

                ],

                dom: 'Blfrtip',

                buttons: [

                    {
                        extend: 'copy',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },

                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },

                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },

                    {
                        extend: 'pdf',
                        orientation: 'landscape',
                        pageSize: 'A3',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    }

                ],

                lengthMenu: [
                    [50, 100, 250, 500],
                    [50, 100, 250, 500]
                ]

            });


            // Reopen DataTable after successful update
            @if (session('success'))
                table.draw(false);
            @endif

        });


        // Restore modal after validation errors
        @if ($errors->any())

            document.addEventListener('DOMContentLoaded', function() {

                const id = @json(old('service_id'));

                const serviceName = @json(old('service_name', ''));

                document.getElementById('pricingForm').action =
                    pricingUpdateUrlTemplate.replace('SERVICE_ID', id);

                document.getElementById('pricingMethod').value = 'PUT';

                document.getElementById('pricing_service_id').value = id;

                document.getElementById('pricing_service_name').value = serviceName;

                calculateTotal();

                resetPricingButton();

                document.getElementById('pricingModal').classList.remove('hidden');

            });
        @endif
    </script>
@endpush
