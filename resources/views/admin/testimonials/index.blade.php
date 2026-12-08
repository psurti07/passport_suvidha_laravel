@extends('layouts.app')

@section('title', 'Testimonials')

@section('content')

    <div class="mx-auto">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100">
            <div class="p-4 sm:p-6 lg:p-8">

                <!-- Header and Filters -->
                <div class="flex flex-col lg:flex-row justify-between items-center mb-6 gap-4">

                    <div class="flex flex-col md:flex-row items-center gap-1 md:gap-6 md:mb-6 mb-3">
                        <h2
                            class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                            TESTIMONIALS
                        </h2>

                        <div>
                            <button type="button" onclick="openAddTestimonialModal()"
                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                + Add Testimonial
                            </button>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 lg:gap-3 items-end">


                        <div>
                            <label for="from_date" class="text-sm">From</label>
                            <input type="date" id="from_date" value="{{ now()->subDays(1)->format('Y-m-d') }}"
                                class="border rounded-lg px-3 py-2 text-sm">
                        </div>

                        <!-- To Date -->
                        <div>
                            <label for="to_date" class="text-sm">To</label>
                            <input type="date" id="to_date" value="{{ now()->format('Y-m-d') }}"
                                class="border rounded-lg px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm">Service</label>
                            <select id="service_id" class="border rounded-lg px-3 py-2 text-sm sm:w-48 w-[150px]">
                                <option value="">All Services</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->service_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-sm">Media Type</label>
                            <select id="media_type" class="border rounded-lg px-3 py-2 text-sm sm:w-32 w-[150px]">
                                <option value="">All</option>
                                <option value="image">Image</option>
                                <option value="video">Video</option>
                            </select>
                        </div>

                        <div>
                            <button type="button" id="filter"
                                class="px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 transition-all shadow-md">
                                Show Results
                            </button>
                        </div>



                    </div>
                </div>

                <!-- DataTable -->
                <div class="mt-4 overflow-x-auto">
                    <div class="whitespace-nowrap text-sm text-gray-700">

                        <table id="testimonials-table" class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-blue-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer
                                        Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Service
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">City</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">State</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Media Type
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Media</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Created At
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions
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


    <!-- Add / Edit Testimonial Modal -->
    <div id="testimonialModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">

        <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl max-h-screen overflow-y-auto">

            <!-- Modal Header -->
            <div class="flex justify-between items-center border-b p-5">
                <h3 id="testimonialModalTitle" class="text-xl font-bold">
                    ADD TESTIMONIAL
                </h3>

                <button type="button" onclick="closeTestimonialModal()" class="text-gray-500 text-2xl hover:text-gray-800">
                    &times;
                </button>
            </div>

            <!-- Form -->
            <form id="testimonialForm" action="{{ route('admin.testimonials.store') }}" method="POST"
                enctype="multipart/form-data" class="p-6">

                @csrf

                <!-- Used to switch between POST and PUT -->
                <input type="hidden" name="_method" id="testimonialMethod" value="POST">

                <!-- Used to restore the correct modal after validation errors -->
                <input type="hidden" name="modal_mode" id="modal_mode" value="add">
                <input type="hidden" name="testimonial_id" id="testimonial_id" value="">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block font-semibold mb-2">Service <span class="text-red-500">*</span></label>
                        <select name="service_id" id="testimonial_service_id" class="w-full border rounded-lg p-2" required>
                            <option value="">Select Service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}"
                                    {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->service_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">Customer Name <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" id="testimonial_full_name" value="{{ old('full_name') }}"
                            class="w-full border rounded-lg p-2" placeholder="Enter customer name" required>
                        @error('full_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">City <span class="text-red-500">*</span></label>
                        <input type="text" name="city" id="testimonial_city" value="{{ old('city') }}"
                            class="w-full border rounded-lg p-2" placeholder="Enter city" required>
                        @error('city')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">State <span class="text-red-500">*</span></label>
                        <input type="text" name="state" id="testimonial_state" value="{{ old('state') }}"
                            class="w-full border rounded-lg p-2" placeholder="Enter state" required>
                        @error('state')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">Media Type <span class="text-red-500">*</span></label>
                        <select name="media_type" id="testimonial_media_type" class="w-full border rounded-lg p-2"
                            required>
                            <option value="">Select Media Type</option>
                            <option value="image" {{ old('media_type') == 'image' ? 'selected' : '' }}>Image</option>
                            <option value="video" {{ old('media_type') == 'video' ? 'selected' : '' }}>Video</option>
                        </select>
                        @error('media_type')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">
                            Upload Media
                            <span id="mediaRequiredLabel" class="text-red-500">*</span>
                        </label>

                        <input type="file" name="media" id="testimonial_media"
                            accept="image/jpeg,image/png,image/webp,video/mp4,video/webm"
                            class="w-full border rounded-lg p-2">

                        <p class="text-sm text-gray-500 mt-1">
                            Maximum size: 2 MB. Supported: JPG, PNG, WEBP, MP4, WEBM.
                        </p>

                        <p id="currentMediaText" class="text-sm text-gray-600 mt-2 hidden">
                            Current media:
                            <a id="currentMediaLink" href="#" target="_blank" class="text-blue-600 underline">View
                                current media</a>
                        </p>

                        @error('media')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end gap-3 mt-6 border-t pt-4">

                    <button type="button" onclick="closeTestimonialModal()"
                        class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                        Cancel
                    </button>

                    <button type="submit" id="testimonialSubmit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700
    disabled:opacity-60 disabled:cursor-not-allowed inline-flex items-center gap-2">

                        <svg id="testimonialSubmitLoader" class="hidden animate-spin h-5 w-5 text-white"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">

                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4">
                            </circle>

                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                            </path>
                        </svg>

                        <span id="testimonialSubmitText">Save Testimonial</span>
                    </button>

                </div>

            </form>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        // Disable submit button and show processing loader.
        document.getElementById('testimonialForm').addEventListener('submit', function() {

            const button = document.getElementById('testimonialSubmit');
            const loader = document.getElementById('testimonialSubmitLoader');
            const buttonText = document.getElementById('testimonialSubmitText');

            // Prevent multiple submissions.
            if (button.disabled) {
                return;
            }

            button.disabled = true;

            loader.classList.remove('hidden');

            buttonText.innerText = 'Processing...';

            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-gray-500', 'cursor-not-allowed');
        });

        document.getElementById('testimonialForm').addEventListener('submit', function(e) {

            const mediaInput = document.getElementById('testimonial_media');
            const errorMessage = document.getElementById('mediaSizeError');
            const file = mediaInput.files[0];

            errorMessage.classList.add('hidden');

            if (file && file.size > 2 * 1024 * 1024) {

                e.preventDefault();

                errorMessage.classList.remove('hidden');

                // Reset processing button
                const button = document.getElementById('testimonialSubmit');

                button.disabled = false;

                document.getElementById('testimonialSubmitLoader').classList.add('hidden');

                document.getElementById('testimonialSubmitText').innerText =
                    document.getElementById('modal_mode').value === 'edit' ?
                    'Update Testimonial' :
                    'Save Testimonial';

                button.classList.remove('bg-gray-500', 'cursor-not-allowed');
                button.classList.add('bg-blue-600', 'hover:bg-blue-700');

                return false;
            }

        });

        // Route URLs generated by Laravel.
        const testimonialStoreUrl = @json(route('admin.testimonials.store'));
        const testimonialEditUrlTemplate = @json(route('admin.testimonials.edit', ['testimonial' => 'TESTIMONIAL_ID']));
        const testimonialUpdateUrlTemplate = @json(route('admin.testimonials.update', ['testimonial' => 'TESTIMONIAL_ID']));

        function openAddTestimonialModal() {

            const form = document.getElementById('testimonialForm');

            form.reset();

            form.action = testimonialStoreUrl;

            document.getElementById('testimonialMethod').value = 'POST';
            document.getElementById('modal_mode').value = 'add';
            document.getElementById('testimonial_id').value = '';

            document.getElementById('testimonialModalTitle').innerText = 'ADD TESTIMONIAL';
            document.getElementById('testimonialSubmit').disabled = false;
            document.getElementById('testimonialSubmitLoader').classList.add('hidden');
            document.getElementById('testimonialSubmitText').innerText = 'Save Testimonial';
            document.getElementById('testimonialSubmit').classList.remove('bg-gray-500', 'cursor-not-allowed');
            document.getElementById('testimonialSubmit').classList.add('bg-blue-600', 'hover:bg-blue-700');

            document.getElementById('testimonial_media').required = true;
            document.getElementById('mediaRequiredLabel').classList.remove('hidden');

            document.getElementById('currentMediaText').classList.add('hidden');

            document.getElementById('testimonialModal').classList.remove('hidden');
        }


        function closeTestimonialModal() {
            document.getElementById('testimonialModal').classList.add('hidden');
        }


        function editTestimonial(id) {

            const editUrl = testimonialEditUrlTemplate.replace('TESTIMONIAL_ID', id);

            fetch(editUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Unable to load testimonial details.');
                    }

                    return response.json();
                })
                .then(data => {

                    const testimonial = data.testimonial;

                    const form = document.getElementById('testimonialForm');

                    form.reset();

                    form.action = testimonialUpdateUrlTemplate.replace('TESTIMONIAL_ID', id);

                    document.getElementById('testimonialMethod').value = 'PUT';
                    document.getElementById('modal_mode').value = 'edit';
                    document.getElementById('testimonial_id').value = id;

                    document.getElementById('testimonial_service_id').value = testimonial.service_id;
                    document.getElementById('testimonial_full_name').value = testimonial.full_name;
                    document.getElementById('testimonial_city').value = testimonial.city;
                    document.getElementById('testimonial_state').value = testimonial.state;
                    document.getElementById('testimonial_media_type').value = testimonial.media_type;

                    // A new media file is optional while editing.
                    document.getElementById('testimonial_media').required = false;
                    document.getElementById('mediaRequiredLabel').classList.add('hidden');

                    // Display existing media link.
                    const currentMediaText = document.getElementById('currentMediaText');
                    const currentMediaLink = document.getElementById('currentMediaLink');

                    if (data.media_url) {
                        currentMediaLink.href = data.media_url;
                        currentMediaText.classList.remove('hidden');
                    } else {
                        currentMediaText.classList.add('hidden');
                    }

                    document.getElementById('testimonialModalTitle').innerText = 'EDIT TESTIMONIAL';
                    document.getElementById('testimonialSubmit').disabled = false;
                    document.getElementById('testimonialSubmitLoader').classList.add('hidden');
                    document.getElementById('testimonialSubmitText').innerText = 'Update Testimonial';
                    document.getElementById('testimonialSubmit').classList.remove('bg-gray-500', 'cursor-not-allowed');
                    document.getElementById('testimonialSubmit').classList.add('bg-blue-600', 'hover:bg-blue-700');

                    document.getElementById('testimonialModal').classList.remove('hidden');

                })
                .catch(error => {
                    alert(error.message);
                });
        }


        // Close modal when clicking outside the modal content.
        document.getElementById('testimonialModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeTestimonialModal();
            }
        });


        $(document).ready(function() {

            let table = $('#testimonials-table').DataTable({

                processing: true,
                serverSide: true,

                responsive: true,
                scrollX: true,
                autoWidth: false,

                // Let the server apply orderByDesc('testimonials.id').
                order: [],

                ajax: {
                    url: "{{ route('admin.testimonials.data') }}",
                    data: function(d) {
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.service_id = $('#service_id').val();
                        d.media_type = $('#media_type').val();
                    }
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
                        data: 'full_name',
                        name: 'full_name'
                    },

                    {
                        data: 'service_name',
                        name: 'services.service_name'
                    },

                    {
                        data: 'city',
                        name: 'city'
                    },

                    {
                        data: 'state',
                        name: 'state'
                    },

                    {
                        data: 'media_type',
                        name: 'media_type'
                    },

                    {
                        data: 'media',
                        name: 'media',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'created_at',
                        name: 'created_at'
                    },

                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }

                ],

                dom: 'Blfrtip',

                buttons: [{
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


            $('#filter').click(function() {
                table.draw();
            });

        });


        // Reopen the modal if Laravel validation fails.
        @if ($errors->any())

            document.addEventListener('DOMContentLoaded', function() {

                const mode = @json(old('modal_mode', 'add'));
                const testimonialId = @json(old('testimonial_id'));

                const modal = document.getElementById('testimonialModal');

                if (mode === 'edit' && testimonialId) {

                    document.getElementById('testimonialForm').action =
                        testimonialUpdateUrlTemplate.replace('TESTIMONIAL_ID', testimonialId);

                    document.getElementById('testimonialMethod').value = 'PUT';
                    document.getElementById('modal_mode').value = 'edit';
                    document.getElementById('testimonial_id').value = testimonialId;

                    document.getElementById('testimonialModalTitle').innerText = 'EDIT TESTIMONIAL';
                    document.getElementById('testimonialSubmit').innerText = 'Update Testimonial';

                    document.getElementById('testimonial_media').required = false;
                    document.getElementById('mediaRequiredLabel').classList.add('hidden');

                } else {

                    document.getElementById('testimonialForm').action = testimonialStoreUrl;
                    document.getElementById('testimonialMethod').value = 'POST';
                    document.getElementById('modal_mode').value = 'add';

                    document.getElementById('testimonialModalTitle').innerText = 'ADD TESTIMONIAL';
                    document.getElementById('testimonialSubmit').innerText = 'Save Testimonial';

                    document.getElementById('testimonial_media').required = true;
                }

                modal.classList.remove('hidden');
            });
        @endif
    </script>
@endpush
