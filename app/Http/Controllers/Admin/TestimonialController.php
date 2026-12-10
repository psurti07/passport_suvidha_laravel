<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    /**
     * Display testimonial listing page.
     */
    public function index()
    {
        $services = Service::orderBy('id')->get();

        return view('admin.testimonials.index', compact('services'));
    }

    /**
     * Server-side DataTables data.
     */
    public function data(Request $request)
    {
        $query = Testimonial::query()
            ->leftJoin('services', 'testimonials.service_id', '=', 'services.id')
            ->select([
                'testimonials.id',
                'testimonials.service_id',
                'testimonials.full_name',
                'testimonials.city',
                'testimonials.state',
                'testimonials.media_type',
                'testimonials.media_path',
                'testimonials.created_at',
                'services.service_name',
            ])
            ->orderByDesc('testimonials.id');

        // Service filter
        if ($request->filled('service_id')) {
            $query->where('testimonials.service_id', $request->service_id);
        }

        // Media type filter
        if ($request->filled('media_type')) {
            $query->where('testimonials.media_type', $request->media_type);
        }

        // Date filter
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('testimonials.created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('testimonials.created_at', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('testimonials.created_at', '<=', $request->to_date);
        }

        return DataTables::of($query)

            ->addIndexColumn()

            ->editColumn('full_name', function ($row) {
                return e($row->full_name);
            })

            ->addColumn('service_name', function ($row) {
                return e($row->service_name ?? '-');
            })

            ->editColumn('city', function ($row) {
                return e($row->city);
            })

            ->editColumn('state', function ($row) {
                return e($row->state);
            })

            // Media preview
            ->addColumn('media', function ($row) {

                $url = $row->media_path
                    ? asset('storage/' . $row->media_path)
                    : '#';

                return '
        <!-- View Media -->
        <a href="' . e($url) . '" target="_blank"
            class="inline-flex items-center text-blue-600 hover:text-blue-800">

            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>

            View File
        </a>
    ';
            })

            // Media type badge
            ->editColumn('media_type', function ($row) {

                if ($row->media_type === 'image') {
                    return '<span class="inline-flex px-3 py-1 rounded text-xs font-bold bg-blue-100 text-blue-800">Image</span>';
                }

                return '<span class="inline-flex px-3 py-1 rounded text-xs font-bold bg-purple-100 text-purple-800">Video</span>';
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? $row->created_at->format('d M Y, h:i A')
                    : '-';
            })

            // Edit and Delete actions

            ->addColumn('actions', function ($row) {

                $deleteUrl = route('admin.testimonials.destroy', $row->id);

                $html = '<div class="flex items-center space-x-3">';

                // Edit Button
                $html .= '
        <button type="button"
            onclick="editTestimonial(' . (int) $row->id . ')"
            class="group inline-flex items-center justify-center h-9 w-9 rounded-lg border border-yellow-200 bg-yellow-50 text-yellow-600 hover:bg-yellow-100 hover:border-yellow-600 transition-all duration-200 shadow-sm"
            title="Edit Testimonial">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
            </svg>
        </button>
    ';

                // Delete Button with Confirmation
                $html .= '
    <form action="' . $deleteUrl . '"
        method="POST"
        class="inline">

        ' . csrf_field() . '
        ' . method_field('DELETE') . '

        <button type="button"
            onclick="confirmDelete(\'' . addslashes($row->full_name ?? 'Testimonial') . ' Testimonial\', this.form)"
            class="group inline-flex items-center justify-center h-9 w-9 rounded-lg border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 hover:border-red-600 transition-all duration-200 shadow-sm"
            title="Delete Testimonial">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14" />
            </svg>
        </button>
    </form>
';

                $html .= '</div>';

                return $html;
            })


            ->rawColumns([
                'media',
                'media_type',
                'actions'
            ])

            ->make(true);
    }

    /**
     * Store new testimonial.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id' => [
                'required',
                Rule::exists('services', 'id'),
            ],
            'full_name' => 'required|string|max:255',
            'city' => 'required|string|max:150',
            'state' => 'required|string|max:150',
            'media_type' => [
                'required',
                Rule::in(['image', 'video'])
            ],
            'media' => 'required|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:2048',
        ]);

        $file = $request->file('media');
        $mime = $file->getMimeType();

        if (
            ($data['media_type'] === 'image' && !str_starts_with($mime, 'image/')) ||
            ($data['media_type'] === 'video' && !str_starts_with($mime, 'video/'))
        ) {
            return back()
                ->withErrors([
                    'media' => 'Uploaded file does not match the selected media type.'
                ])
                ->withInput();
        }

        $path = $file->store('testimonials', 'public');

        Testimonial::create([
            'service_id' => $data['service_id'],
            'full_name' => $data['full_name'],
            'city' => $data['city'],
            'state' => $data['state'],
            'media_type' => $data['media_type'],
            'media_path' => $path,
        ]);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial added successfully.');
    }

    /**
     * Show edit form.
     */


    public function edit(Testimonial $testimonial)
    {
        return response()->json([
            'testimonial' => $testimonial,
            'media_url' => $testimonial->media_path
                ? asset('storage/' . $testimonial->media_path)
                : null,
        ]);
    }


    /**
     * Update testimonial.
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'service_id' => [
                'required',
                Rule::exists('services', 'id'),
            ],
            'full_name' => 'required|string|max:255',
            'city' => 'required|string|max:150',
            'state' => 'required|string|max:150',
            'media_type' => [
                'required',
                Rule::in(['image', 'video'])
            ],
            'media' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,webm|max:2048',
        ]);

        if ($request->hasFile('media')) {

            $file = $request->file('media');
            $mime = $file->getMimeType();

            if (
                ($data['media_type'] === 'image' && !str_starts_with($mime, 'image/')) ||
                ($data['media_type'] === 'video' && !str_starts_with($mime, 'video/'))
            ) {
                return back()
                    ->withErrors([
                        'media' => 'Uploaded file does not match the selected media type.'
                    ])
                    ->withInput();
            }

            $newPath = $file->store('testimonials', 'public');

            // Delete old media after successful upload.
            Storage::disk('public')->delete($testimonial->media_path);

            $data['media_path'] = $newPath;
        }

        unset($data['media']);

        $testimonial->update($data);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    /**
     * Delete testimonial.
     */
    public function destroy(Testimonial $testimonial)
    {
        Storage::disk('public')->delete($testimonial->media_path);

        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }
}
