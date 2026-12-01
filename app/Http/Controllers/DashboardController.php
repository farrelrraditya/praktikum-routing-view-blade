<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Key cache portfolio yang dipantau dan dibersihkan dari dashboard.
    private const CACHE_KEYS = [
        'portfolio.featured',
        'portfolio.categories',
        'portfolio.skills',
        'portfolio.technologies',
    ];

    public function index()
    {
        return view('posts.dashboard', [

            'totalProjects' => Project::count(),

            'totalCategories' => Category::count(),

            'totalTechnologies' => Technology::count(),

            'totalSkills' => Skill::count(),

            'latestProjects' => Project::with('category')
                ->latest()
                ->take(5)
                ->get(),

            'publishedProjects' => Project::where(
                'status', 'published'
            )->count(),

            'draftProjects' => Project::where(
                'status', 'draft'
            )->count(),

            'categoriesWithCount' => Category::withCount(
                'projects'
            )->get(),

            'topSkill' => Skill::latest('id')->first(),

            'totalMessages' => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),

            // Latihan 2: status cache portfolio.
            'cacheStatus' => collect(self::CACHE_KEYS)
                ->mapWithKeys(fn ($key) => [$key => Cache::has($key)]),

            // Latihan 4: jumlah job pending dan gagal.
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),

        ]);
    }

    // Latihan 2: membersihkan cache portfolio (bukan cache:clear,
    // supaya counter throttle pada cache yang sama tidak ikut terhapus).
    public function clearCache()
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Cache portfolio berhasil dibersihkan.');
    }
}