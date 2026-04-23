<?php

/**
 * Real Estate - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\RealEstate\Http\Controllers\Admin;

use Contensio\RealEstate\Support\RealEstateConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $config = RealEstateConfig::all();

        return view('contensio-real-estate::admin.settings', compact('config'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'page_title'        => 'required|string|max:150',
            'page_intro'        => 'nullable|string|max:500',
            'default_currency'  => 'required|string|size:3',
            'default_area_unit' => 'required|in:sqm,sqft',
            'per_page'          => 'required|integer|min:3|max:60',
            'admin_email'       => 'nullable|email|max:200',
            'from_name'         => 'nullable|string|max:150',
            'from_email'        => 'nullable|email|max:200',
            'show_map'          => 'nullable|boolean',
        ]);

        RealEstateConfig::save($request->all());

        return redirect()
            ->route('contensio-real-estate.settings')
            ->with('success', __('contensio-real-estate::contensio-real-estate.flash.settings_saved'));
    }
}
