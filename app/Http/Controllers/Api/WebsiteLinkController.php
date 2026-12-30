<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebsiteLink;
use Illuminate\Http\JsonResponse;

class WebsiteLinkController extends Controller
{
    public function index(): JsonResponse
    {
        $socialLinks = WebsiteLink::query()
            ->where('link_type', 'social_media')
            ->where('status', 'active')
            ->whereNotNull('platform')
            ->orderBy('id')
            ->get([
                'id',
                'title',
                'link',
                'platform',
            ]);

        return response()->json([
            'success' => true,
            'data' => $socialLinks,
        ]);
    }
}
