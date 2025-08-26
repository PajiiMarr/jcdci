<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\General;
use App\Models\Officers;
use App\Models\Objectives;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\Log;


class AboutController extends Controller
{
    public function index()
    {
        track_page_view('about-public');
        $general_contents = General::latest()->first();
        $objectives = Objectives::get();
        $social_media_list = SocialMedia::get();
        $officers = Officers::with('media')->get();
        $officers = Officers::with('media')->get();
        // $core_values = \App\Models\CoreValues::all();

        

        return view('about', [
            'general_contents' => $general_contents,
            'officers' => $officers,
            'objectives'=> $objectives,
            'social_medias_list'=> $social_media_list,
            // 'core_values' => $core_values
        ]);
    }
}