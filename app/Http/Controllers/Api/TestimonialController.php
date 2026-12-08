<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    /**
     * Get image testimonials
     */
    public function images()
    {
        $testimonials = Testimonial::with('service:id,service_name')
            ->where('media_type', 'image')
            ->orderByDesc('id')
            ->get();

        $data = $testimonials->map(function ($testimonial) {
            return [
                'id' => (string) $testimonial->id,
                'fullName' => $testimonial->full_name,
                'service' => $testimonial->service->service_name ?? '',
                'pages' => null,
                'city' => $testimonial->city,
                'state' => $testimonial->state,
                'imageUrl' => $testimonial->media_path
                    ? asset('storage/' . $testimonial->media_path)
                    : null,
                'imagePosition' => 'center 35%',
                'quote' => null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Get video testimonials
     */
    public function videos()
    {
        $testimonials = Testimonial::with('service:id,service_name')
            ->where('media_type', 'video')
            ->orderByDesc('id')
            ->get();

        $data = $testimonials->map(function ($testimonial) {
            return [
                'id' => (string) $testimonial->id,
                'customerName' => $testimonial->full_name ?? '',
                'service' => $testimonial->service->service_name ?? '',
                'videoUrl' => asset('storage/' . $testimonial->media_path),

                // Thumbnail is not stored separately yet.
                // Use the video URL as a temporary fallback only if your frontend supports it.
                // 'thumbnailUrl' => asset('storage/' . $testimonial->media_path),
                'thumbnailUrl' => null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
