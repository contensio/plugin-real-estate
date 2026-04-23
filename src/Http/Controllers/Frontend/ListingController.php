<?php

/**
 * Real Estate - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\RealEstate\Http\Controllers\Frontend;

use Contensio\RealEstate\Mail\InquiryMail;
use Contensio\RealEstate\Models\Listing;
use Contensio\RealEstate\Support\RealEstateConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $config = RealEstateConfig::all();

        $filters = [
            'listing_type'  => $request->query('listing_type'),
            'property_type' => $request->query('property_type'),
            'city'          => trim((string) $request->query('city', '')),
            'bedrooms'      => $request->query('bedrooms'),
            'min_price'     => $request->query('min_price'),
            'max_price'     => $request->query('max_price'),
            'search'        => trim((string) $request->query('search', '')),
        ];

        $query = Listing::with('primaryImage')->active()->latest();

        if ($filters['listing_type']) {
            $query->where('listing_type', $filters['listing_type']);
        }
        if ($filters['property_type']) {
            $query->where('property_type', $filters['property_type']);
        }
        if ($filters['city'] !== '') {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }
        if ($filters['bedrooms']) {
            $query->where('bedrooms', '>=', (int) $filters['bedrooms']);
        }
        if ($filters['min_price']) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }
        if ($filters['max_price']) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }
        if ($filters['search'] !== '') {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('address', 'like', '%' . $filters['search'] . '%');
            });
        }

        $perPage  = max(3, (int) ($config['per_page'] ?? 12));
        $listings = $query->paginate($perPage)->withQueryString();

        $cities = Listing::active()
            ->whereNotNull('city')
            ->select('city')->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('contensio-real-estate::public.index', compact('listings', 'config', 'filters', 'cities'));
    }

    public function show(string $slug)
    {
        $listing = Listing::with('images')
            ->where('slug', $slug)
            ->where('status', Listing::STATUS_ACTIVE)
            ->firstOrFail();

        $listing->increment('views_count');

        $config = RealEstateConfig::all();

        $related = Listing::active()
            ->where('id', '!=', $listing->id)
            ->where('property_type', $listing->property_type)
            ->with('primaryImage')
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('contensio-real-estate::public.show', compact('listing', 'config', 'related'));
    }

    public function inquiry(Request $request, string $slug)
    {
        $listing = Listing::where('slug', $slug)
            ->where('status', Listing::STATUS_ACTIVE)
            ->firstOrFail();

        $data = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:200',
            'phone'   => 'nullable|string|max:50',
            'message' => 'required|string|max:5000',
        ]);

        $recipients = array_filter([
            $listing->agent_email,
            RealEstateConfig::get('admin_email'),
        ]);

        if (empty($recipients)) {
            $fallback = config('mail.from.address');
            if ($fallback) $recipients[] = $fallback;
        }

        try {
            foreach (array_unique($recipients) as $to) {
                Mail::to($to)->send(new InquiryMail(
                    $listing,
                    strip_tags(trim($data['name'])),
                    trim($data['email']),
                    isset($data['phone']) ? strip_tags(trim($data['phone'])) : null,
                    trim($data['message'])
                ));
            }
        } catch (\Throwable) {}

        return redirect()
            ->route('contensio-real-estate.public.show', $listing->slug)
            ->with('success', __('contensio-real-estate::contensio-real-estate.flash.inquiry_sent'));
    }
}
