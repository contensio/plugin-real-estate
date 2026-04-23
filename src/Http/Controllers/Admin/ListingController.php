<?php

/**
 * Real Estate - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\RealEstate\Http\Controllers\Admin;

use Contensio\RealEstate\Models\Listing;
use Contensio\RealEstate\Models\ListingImage;
use Contensio\RealEstate\Support\RealEstateConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Listing::with('primaryImage')->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('city',  'like', '%' . $search . '%')
                  ->orWhere('address', 'like', '%' . $search . '%');
            });
        }

        $listings = $query->paginate(20)->withQueryString();

        $counts = [
            'all'      => Listing::count(),
            'draft'    => Listing::where('status', 'draft')->count(),
            'active'   => Listing::where('status', 'active')->count(),
            'sold'     => Listing::where('status', 'sold')->count(),
            'rented'   => Listing::where('status', 'rented')->count(),
            'inactive' => Listing::where('status', 'inactive')->count(),
        ];

        return view('contensio-real-estate::admin.listings.index', compact('listings', 'counts', 'status', 'search'));
    }

    public function create()
    {
        $listing = new Listing([
            'listing_type'     => 'sale',
            'property_type'    => 'apartment',
            'price_period'     => 'total',
            'currency'         => RealEstateConfig::get('default_currency', 'USD'),
            'area_unit'        => RealEstateConfig::get('default_area_unit', 'sqm'),
            'status'           => Listing::STATUS_DRAFT,
            'amenities'        => [],
        ]);

        return view('contensio-real-estate::admin.listings.create', compact('listing'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug']     = Listing::generateSlug($data['title']);
        $data['amenities']= $this->resolveAmenities($request);

        $listing = Listing::create($data);

        $this->saveImages($listing, $request);

        return redirect()
            ->route('contensio-real-estate.edit', $listing->id)
            ->with('success', __('contensio-real-estate::contensio-real-estate.flash.created'));
    }

    public function edit(int $id)
    {
        $listing = Listing::with('images')->findOrFail($id);

        return view('contensio-real-estate::admin.listings.edit', compact('listing'));
    }

    public function update(Request $request, int $id)
    {
        $listing = Listing::findOrFail($id);
        $data    = $this->validated($request);

        if ($data['title'] !== $listing->title) {
            $data['slug'] = Listing::generateSlug($data['title'], $listing->id);
        }

        $data['amenities'] = $this->resolveAmenities($request);

        $listing->update($data);

        $this->saveImages($listing, $request);

        return redirect()
            ->route('contensio-real-estate.edit', $listing->id)
            ->with('success', __('contensio-real-estate::contensio-real-estate.flash.updated'));
    }

    public function destroy(int $id)
    {
        Listing::findOrFail($id)->delete();

        return redirect()
            ->route('contensio-real-estate.index')
            ->with('success', __('contensio-real-estate::contensio-real-estate.flash.deleted'));
    }

    public function deleteImage(int $id, int $imageId)
    {
        $image = ListingImage::where('listing_id', $id)->findOrFail($imageId);
        $image->delete();

        return back()->with('success', __('contensio-real-estate::contensio-real-estate.flash.image_deleted'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string|max:20000',
            'listing_type'  => 'required|in:sale,rent',
            'property_type' => 'required|in:house,apartment,land,office,commercial,other',
            'price'         => 'nullable|numeric|min:0|max:999999999999',
            'currency'      => 'required|string|size:3',
            'price_period'  => 'required|in:total,month,week,day',
            'bedrooms'      => 'nullable|integer|min:0|max:100',
            'bathrooms'     => 'nullable|integer|min:0|max:100',
            'area'          => 'nullable|integer|min:0|max:10000000',
            'area_unit'     => 'required|in:sqm,sqft',
            'year_built'    => 'nullable|integer|min:1800|max:' . (date('Y') + 5),
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:120',
            'region'        => 'nullable|string|max:120',
            'country'       => 'nullable|string|max:120',
            'postal_code'   => 'nullable|string|max:20',
            'latitude'      => 'nullable|numeric|between:-90,90',
            'longitude'     => 'nullable|numeric|between:-180,180',
            'agent_name'    => 'nullable|string|max:150',
            'agent_email'   => 'nullable|email|max:200',
            'agent_phone'   => 'nullable|string|max:50',
            'status'        => 'required|in:draft,active,sold,rented,inactive',
            'is_featured'   => 'nullable|boolean',
        ]);

        $data['title']       = strip_tags(trim($data['title']));
        $data['description'] = isset($data['description']) ? trim($data['description']) : null;
        $data['currency']    = strtoupper($data['currency']);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);

        foreach (['address','city','region','country','postal_code','agent_name','agent_phone'] as $k) {
            if (isset($data[$k])) $data[$k] = strip_tags(trim($data[$k]));
        }

        return $data;
    }

    protected function resolveAmenities(Request $request): array
    {
        $selected = (array) $request->input('amenities', []);
        $allowed  = Listing::amenitiesOptions();

        return array_values(array_intersect($allowed, $selected));
    }

    protected function saveImages(Listing $listing, Request $request): void
    {
        $urls     = (array) $request->input('image_urls', []);
        $captions = (array) $request->input('image_captions', []);

        $existingCount = $listing->images()->count();
        $order         = $existingCount;

        foreach ($urls as $i => $url) {
            $url = trim((string) $url);
            if ($url === '' || !preg_match('#^https?://#i', $url)) continue;

            $listing->images()->create([
                'url'        => $url,
                'caption'    => isset($captions[$i]) ? strip_tags(trim((string) $captions[$i])) : null,
                'sort_order' => $order++,
            ]);
        }
    }
}
