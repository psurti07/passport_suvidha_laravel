@extends('layouts.app')

@section('title', 'Re-Issue Passport - POV Success 20 Days Old')

@section('content')

    <div class="mx-auto">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100">

            <div class="p-4 sm:p-6 lg:p-8">

                <form id="filterForm">
                    <div class="flex flex-col lg:flex-row md:flex-row justify-between items-center mb-6">
                        <div class="flex items-center gap-4">
                            <h2
                                class="text-xl sm:text-2xl md:text-2xl mb-3 font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                                Re-Issue Passport - POV Success 20 Days Old
                            </h2>
                        </div>
                        <div class="flex flex-wrap gap-3">

                            <div>
                                <label class="text-sm">From</label>
                                <input type="date" id="from_date" value="{{ now()->subDays(1)->format('Y-m-d') }}"
                                    class="border rounded-lg px-3 py-2 text-sm">
                            </div>

                            <div>
                                <label class="text-sm">To</label>
                                <input type="date" id="to_date" value="{{ now()->format('Y-m-d') }}"
                                    class="border rounded-lg px-3 py-2 text-sm">
                            </div>

                            {{-- Service Filter --}}
                            <div>
                                <label class="text-sm">Service</label>

                                <select id="service" class="border rounded-lg px-3 py-2 text-sm sm:w-32">

                                    <option value="">All</option>

                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}">
                                            {{ $service->service_name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            {{-- Filter Button --}}
                            <div class="flex items-end">

                                <button type="button" id="filter"
                                    class="w-full sm:w-auto px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">

                                    Show Results

                                </button>

                            </div>

                        </div>
                    </div>
                </form>


                {{-- Table --}}
                <div class="mt-4 overflow-x-auto">

                    <div class="whitespace-nowrap text-sm text-gray-700">

                        <table id="success-table" class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-blue-50">

                                <tr>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        ID
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Service
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Name
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Email
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Mobile
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Status
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Success Date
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

@endsection


@push('scripts')
    <script>
        $(function() {

            let table = $('#success-table').DataTable({

                processing: true,

                serverSide: true,

                responsive: false,

                scrollX: true,

                autoWidth: false,

                order: [
                    [6, 'desc']
                ],

                ajax: {
                    url: "{{ route('admin.customers.pov-success-reissue-20d.data') }}",

                    data: function(d) {
                        d.service = $('#service').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                    }
                },

                columns: [

                    // ID
                    {
                        data: null,
                        name: 'sr_no',
                        orderable: false,
                        searchable: false,

                        render: function(data, type, row, meta) {

                            let total = meta.settings._iRecordsDisplay;

                            let index =
                                meta.row +
                                meta.settings._iDisplayStart;

                            return total - index;
                        }
                    },

                    // Service
                    {
                        data: 'service_name',
                        name: 'service_name'
                    },

                    // Customer Name
                    {
                        data: 'customer_name',
                        name: 'customer_name'
                    },

                    // Email
                    {
                        data: 'email',
                        name: 'email'
                    },

                    // Mobile
                    {
                        data: 'mobile_number',
                        name: 'mobile_number'
                    },

                    // Status
                    {
                        data: 'is_paid',
                        name: 'is_paid'
                    },

                    // Success Date
                    {
                        data: 'success_date',
                        name: 'success_date',
                        searchable: false
                    },

                    // Actions
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }

                ],


                dom: 'Blfrtip',

                buttons: [

                    // Copy
                    {
                        extend: 'copy',

                        exportOptions: {

                            columns: ':not(:last-child)',

                            format: {

                                body: function(data, row, column, node) {

                                    if (column === 1) {

                                        return $(node)
                                            .text()
                                            .replace('🔴 ', '')
                                            .replace('🟢', '').replace('🔵', '')
                                            .trim();
                                    }

                                    return $(node).text();
                                }
                            }
                        }
                    },


                    // Excel
                    {
                        extend: 'excel',

                        exportOptions: {

                            columns: ':not(:last-child)',

                            format: {

                                body: function(data, row, column, node) {

                                    if (column === 1) {

                                        return $(node)
                                            .text()
                                            .replace('🔴 ', '')
                                            .replace('🟢', '').replace('🔵', '')
                                            .trim();
                                    }

                                    return $(node).text();
                                }
                            }
                        }
                    },


                    // CSV
                    {
                        extend: 'csv',

                        exportOptions: {

                            columns: ':not(:last-child)',

                            format: {

                                body: function(data, row, column, node) {

                                    if (column === 1) {

                                        return $(node)
                                            .text()
                                            .replace('🔴 ', '')
                                            .replace('🟢', '').replace('🔵', '')
                                            .trim();
                                    }

                                    return $(node).text();
                                }
                            }
                        }
                    },


                    // PDF
                    {
                        extend: 'pdf',

                        exportOptions: {

                            columns: ':not(:last-child)',

                            format: {

                                body: function(data, row, column, node) {

                                    if (column === 1) {

                                        return $(node)
                                            .text()
                                            .replace('🔴 ', '')
                                            .replace('🟢', '').replace('🔵', '')
                                            .trim();
                                    }

                                    return $(node).text();
                                }
                            }
                        }
                    }

                ],


                lengthMenu: [
                    [50, 100, 250, 500],
                    [50, 100, 250, 500]
                ]

            });


            // Filter
            $('#filter').click(function() {

                table.draw();

            });

        });
    </script>
@endpush
