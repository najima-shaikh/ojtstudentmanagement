<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\House;
use App\Models\SchoolClass;
use App\Models\SchoolEvent;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $data = Cache::remember('home_page_data', 300, function () {
            return [
                'settings' => collect(SchoolSetting::allCached()),
                'stats' => [
                    'students' => Student::where('status', 'active')->count(),
                    'teachers' => Teacher::where('is_active', true)->count(),
                    'classes' => SchoolClass::where('is_active', true)->count(),
                    'subjects' => Subject::where('is_active', true)->count(),
                ],
                'classes' => SchoolClass::with('subjects')
                    ->withCount('divisions')
                    ->where('is_active', true)
                    ->orderBy('numeric_level')
                    ->get(),
                'houses' => House::orderByDesc('points')->get(),
                'announcements' => Announcement::where('target_role', 'all')
                    ->latest('published_at')
                    ->latest('id')
                    ->take(4)
                    ->get(),
                'upcomingEvents' => SchoolEvent::whereDate('start_date', '>=', now()->toDateString())
                    ->orderBy('start_date')
                    ->take(4)
                    ->get(),
            ];
        });

        return view('welcome', $data);
    }

    public function sitemap()
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('public.admission'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('login'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('login.student'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('login.staff'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('register'), 'priority' => '0.6', 'changefreq' => 'monthly'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . now()->toDateString() . "</lastmod>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
