{{-- resources/views/admin/site-options.blade.php --}}

@extends('layouts.app')

@section('title', 'Site Settings')

@section('content')
    <div class="mx-auto">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100">
            <div class="p-4 sm:p-6 lg:p-8">

                {{-- Header --}}
                <div class="flex justify-between items-center mb-6">
                    <h2
                        class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                        Site Settings
                    </h2>
                </div>

                {{-- ================= SMS ================= --}}
                <div class="border border-gray-200 rounded-lg p-5 mt-6 mb-6 bg-gray-50">
                    <h3 class="font-semibold mb-4">SMS Settings</h3>

                    @php
                        $sms = [
                            'sms-user-name' => 'SMS User Name',
                            'sms-password' => 'SMS Password',
                            'sms-sender-id' => 'SMS Sender ID',
                        ];
                    @endphp

                    @foreach ($sms as $key => $label)
                        <form method="POST" action="{{ route('admin.site-options.update') }}" class="mb-4">
                            @csrf
                            <input type="hidden" name="option_key" value="{{ $key }}">
                            <input type="hidden" name="option_label" value="{{ $label }}">

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">{{ $label }}</label>
                                </div>

                                <div class="md:col-span-2 flex gap-3">
                                    <input type="text" name="option_value" value="{{ getOption($key) }}"
                                        placeholder="Enter {{ $label }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm">

                                    <button type="submit"
                                        onclick="this.disabled=true; this.innerText='Updating...'; this.classList.add('opacity-50','cursor-not-allowed'); this.form.submit();"
                                        class="h-full px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white 
                                rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 
                                transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endforeach
                </div>

                {{-- ================= FACEBOOK ================= --}}
                <div class="border border-gray-200 rounded-lg p-5 mt-6 mb-6 bg-gray-50">
                    <h3 class="font-semibold mb-4">Facebook Settings</h3>

                    @php
                        $facebook = [
                            'facebook-domain-verification-id' => 'Facebook Domain Verification Id',
                            'facebook-pixel-key' => 'Facebook Pixel Key',
                            'facebook-access-token' => 'Facebook Access Token',
                            'facebook-event-name' => 'Facebook Event Name',
                            'facebook-event-id' => 'Facebook Event ID',
                        ];
                    @endphp

                    @foreach ($facebook as $key => $label)
                        <form method="POST" action="{{ route('admin.site-options.update') }}" class="mb-4">
                            @csrf
                            <input type="hidden" name="option_key" value="{{ $key }}">
                            <input type="hidden" name="option_label" value="{{ $label }}">

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">{{ $label }}</label>
                                </div>

                                <div class="md:col-span-2 flex gap-3">
                                    <input type="text" name="option_value" value="{{ getOption($key) }}"
                                        placeholder="Enter {{ $label }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm">

                                    <button type="submit"
                                        onclick="this.disabled=true; this.innerText='Updating...'; this.classList.add('opacity-50','cursor-not-allowed'); this.form.submit();"
                                        class="h-full px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white 
                                rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 
                                transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endforeach
                </div>

                {{-- ================= INTERAKT ================= --}}
                <div class="border border-gray-200 rounded-lg p-5 mt-6 mb-6 bg-gray-50">
                    <h3 class="font-semibold mb-4">Interakt Settings</h3>

                    @php
                        $interaktGroups = [
                            'General Interakt Template' => [
                                'interakt-key' => 'Interakt API Key',
                                'interakt-template-name' => 'Interakt Template Name',
                                'interakt-media-url' => 'Interakt Media URL',
                            ],

                            'Appointment Template' => [
                                'interakt-appointment-key' => 'Appointment API Key',
                                'interakt-appointment-template-name' => 'Appointment Template Name',
                                'interakt-appointment-media-url' => 'Appointment Media URL',
                            ],

                            'Regional Appointment Template' => [
                                'interakt-regional-appointment-key' => 'Regional Appointment API Key',
                                'interakt-regional-appointment-template-name' => 'Regional Appointment Template Name',
                                'interakt-regional-appointment-media-url' => 'Regional Appointment Media URL',
                            ],

                            'Details Verification Template' => [
                                'interakt-details-verification-key' => 'Details Verification API Key',
                                'interakt-details-verification-template-name' => 'Details Verification Template Name',
                                'interakt-details-verification-media-url' => 'Details Verification Media URL',
                            ],

                            'Verification OHK Template' => [
                                'interakt-verification-ohk-key' => 'Verification OHK API Key',
                                'interakt-verification-ohk-template-name' => 'Verification OHK Template Name',
                                'interakt-verification-ohk-media-url' => 'Verification OHK Media URL',
                            ],
                        ];
                    @endphp

                    @foreach ($interaktGroups as $groupTitle => $settings)
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 mb-6">

                            {{-- Group heading --}}
                            <h3 class="text-sm font-bold text-gray-800 mb-4 pb-3">
                                {{ $groupTitle }}
                            </h3>

                            @foreach ($settings as $key => $label)
                                <form method="POST" action="{{ route('admin.site-options.update') }}"
                                    class="mb-4 last:mb-0">

                                    @csrf

                                    <input type="hidden" name="option_key" value="{{ $key }}">
                                    <input type="hidden" name="option_label" value="{{ $label }}">

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">

                                        <div>
                                            <label class="text-sm font-medium text-gray-700">
                                                {{ $label }}
                                            </label>
                                        </div>

                                        <div class="md:col-span-2 flex gap-3">
                                            <input type="text" name="option_value" value="{{ getOption($key) }}"
                                                placeholder="Enter {{ $label }}"
                                                class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm">

                                            <button type="submit"
                                                onclick="this.disabled=true; this.innerText='Updating...'; this.form.submit();"
                                                class="px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-800
                            text-white rounded-lg text-sm font-medium
                            hover:from-blue-700 hover:to-blue-900 shadow-md
                            whitespace-nowrap">

                                                Update
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            @endforeach

                        </div>
                    @endforeach
                </div>

                {{-- ================= RCS ================= --}}
                <div class="border border-gray-200 rounded-lg p-5 mt-6 mb-6 bg-gray-50">
                    <h3 class="font-semibold mb-4">RCS Settings</h3>

                    @php
                        $rcs = [
                            'rcs-user-id' => 'RCS User ID',
                            'rcs-api-key' => 'RCS API Key',
                            'rcs-template-id' => 'RCS Template ID',
                        ];
                    @endphp

                    @foreach ($rcs as $key => $label)
                        <form method="POST" action="{{ route('admin.site-options.update') }}" class="mb-4">
                            @csrf
                            <input type="hidden" name="option_key" value="{{ $key }}">
                            <input type="hidden" name="option_label" value="{{ $label }}">

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">{{ $label }}</label>
                                </div>

                                <div class="md:col-span-2 flex gap-3">
                                    <input type="text" name="option_value" value="{{ getOption($key) }}"
                                        placeholder="Enter {{ $label }}"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm">

                                    <button type="submit"
                                        onclick="this.disabled=true; this.innerText='Updating...'; this.classList.add('opacity-50','cursor-not-allowed'); this.form.submit();"
                                        class="h-full px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white 
                                rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 
                                transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endforeach
                </div>

                {{-- ================= CUSTOMER MESSAGE ================= --}}
                <div class="border border-gray-200 rounded-lg p-5 mt-6 mb-6 bg-gray-50">
                    <h3 class="font-semibold mb-4">Customer Message</h3>

                    @php
                        $key = 'customer-message';
                        $label = 'Customer Message';
                    @endphp

                    <form method="POST" action="{{ route('admin.site-options.update') }}">
                        @csrf
                        <input type="hidden" name="option_key" value="{{ $key }}">
                        <input type="hidden" name="option_label" value="{{ $label }}">

                        <textarea name="option_value" rows="3" placeholder="Enter {{ $label }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm">{{ getOption($key) }}</textarea>

                        <button type="submit"
                            onclick="this.disabled=true; this.innerText='Updating...'; this.classList.add('opacity-50','cursor-not-allowed'); this.form.submit();"
                            class="h-full px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-800 text-white 
                                rounded-lg text-sm font-medium hover:from-blue-700 hover:to-blue-900 
                                transition-all duration-200 shadow-md hover:shadow-lg whitespace-nowrap">
                            Update
                        </button>
                    </form>
                </div>

                {{-- ================= WELCOME MESSAGE ================= --}}
                {{-- <div class="mt-6 mb-6 rounded-lg border border-gray-200 bg-gray-50 p-5">
                    <h3 class="mb-4 font-semibold">Welcome Message</h3>

                    @php
                        $key = 'welcome-message';
                        $label = 'Welcome Message';
                    @endphp

                    <form id="welcome-message-form" method="POST" action="{{ route('admin.site-options.update') }}">
                        @csrf

                        <input type="hidden" name="option_key" value="{{ $key }}">
                        <input type="hidden" name="option_label" value="{{ $label }}">

                        <textarea id="welcome-message-editor" name="option_value" placeholder="Enter {{ $label }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">{{ getOption($key) }}</textarea>

                        <button id="welcome-message-update" type="submit"
                            class="mt-4 rounded-lg bg-gradient-to-r from-blue-600 to-blue-800 px-5 py-2 text-sm font-medium text-white shadow-md transition-all duration-200 hover:from-blue-700 hover:to-blue-900 hover:shadow-lg">
                            Update
                        </button>
                    </form>
                </div> --}}


            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.umd.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const textarea = document.querySelector('#welcome-message-editor');
            const form = document.querySelector('#welcome-message-form');
            const updateButton = document.querySelector('#welcome-message-update');

            if (!textarea || !form) return;

            if (typeof CKEDITOR === 'undefined') {
                console.error('CKEditor could not be loaded.');
                return;
            }

            const {
                ClassicEditor,
                Essentials,
                Bold,
                Italic,
                Font,
                Paragraph,
                Link
            } = CKEDITOR;

            ClassicEditor.create(textarea, {
                    licenseKey: 'GPL',

                    plugins: [
                        Essentials,
                        Bold,
                        Italic,
                        Font,
                        Paragraph,
                        Link
                    ],

                    toolbar: [
                        'undo',
                        'redo',
                        '|',
                        'bold',
                        'italic',
                        '|',
                        'fontSize',
                        'fontFamily',
                        'fontColor',
                        'fontBackgroundColor',
                        '|',
                        'link'
                    ],

                    link: {
                        addTargetToExternalLinks: true,
                        defaultProtocol: 'https://'
                    }
                })
                .then(function(editor) {
                    console.log('Welcome Message CKEditor initialized successfully.');

                    form.addEventListener('submit', function() {
                        editor.updateSourceElement();

                        if (updateButton) {
                            updateButton.disabled = true;
                            updateButton.textContent = 'Updating...';
                            updateButton.classList.add(
                                'opacity-50',
                                'cursor-not-allowed'
                            );
                        }
                    });
                })
                .catch(function(error) {
                    console.error(
                        'Welcome Message CKEditor initialization failed:',
                        error
                    );
                });
        });
    </script>
@endpush
