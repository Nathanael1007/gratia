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
    /**
     * Landing page – hero hook + contact section.
     */
    public function index(): View
    {
        $settings = SiteSetting::pluck('value', 'key');

        return view('pages.home', compact('settings'));
    }

    /**
     * Tentang – Sejarah, Profil, Visi & Misi.
     */
    public function tentang(): View
    {
        $settings = SiteSetting::pluck('value', 'key');

        $history = Profile::published()->section('history')->first();
        $profile = Profile::published()->section('profile')->first();
        $vision  = Profile::published()->section('vision')->first();
        $missions = Profile::published()->section('mission')->orderBy('order')->get();

        return view('pages.tentang', compact(
            'settings', 'history', 'profile', 'vision', 'missions',
        ));
    }

    /**
     * Struktur Organisasi.
     */
    public function struktur(): View
    {
        $settings = SiteSetting::pluck('value', 'key');

        $orgTree = OrgMember::roots()
            ->published()
            ->orderBy('order')
            ->with('children')
            ->get();

        return view('pages.struktur', compact('settings', 'orgTree'));
    }

    /**
     * Prestasi, Penghargaan & Milestone.
     */
    public function prestasi(): View
    {
        $settings = SiteSetting::pluck('value', 'key');

        $achievements = Achievement::published()
            ->orderByDesc('year')
            ->get();

        $milestones = Milestone::published()
            ->orderBy('order')
            ->get();

        return view('pages.prestasi', compact('settings', 'achievements', 'milestones'));
    }

    /**
     * Dokumentasi – Galeri foto & video.
     */
    public function dokumentasi(): View
    {
        $settings = SiteSetting::pluck('value', 'key');

        $photos = GalleryItem::published()
            ->photos()
            ->orderBy('order')
            ->with('media')
            ->get();

        $videos = GalleryItem::published()
            ->videos()
            ->orderBy('order')
            ->get();

        return view('pages.dokumentasi', compact('settings', 'photos', 'videos'));
    }
}
