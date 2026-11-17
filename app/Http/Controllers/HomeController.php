<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\ContactPerson;
use App\Models\GalleryItem;
use App\Models\Milestone;
use App\Models\OrgMember;
use App\Models\Profile;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::pluck('value', 'key');

        $history = Profile::published()->section('history')->first();
        $profile = Profile::published()->section('profile')->first();
        $vision = Profile::published()->section('vision')->first();
        $missions = Profile::published()->section('mission')->orderBy('order')->get();

        $orgTree = OrgMember::roots()
            ->published()
            ->orderBy('order')
            ->with('children')
            ->get();

        $achievements = Achievement::published()
            ->orderByDesc('year')
            ->get();

        $milestones = Milestone::published()
            ->orderBy('order')
            ->get();

        $photos = GalleryItem::published()
            ->photos()
            ->orderBy('order')
            ->with('media')
            ->get();

        $videos = GalleryItem::published()
            ->videos()
            ->orderBy('order')
            ->get();

        $contacts = ContactPerson::orderBy('order')->get();

        return view('home', compact(
            'settings',
            'history',
            'profile',
            'vision',
            'missions',
            'orgTree',
            'achievements',
            'milestones',
            'photos',
            'videos',
            'contacts',
        ));
    }
}

