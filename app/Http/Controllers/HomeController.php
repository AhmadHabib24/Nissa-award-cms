<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Nominee;
use App\Models\Partner;
use App\Models\PastWinner;
use App\Models\TeamMember;
use App\Models\VideoGallery;
use App\Support\VoteCaptcha;
use App\Support\VotingSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $static = Cache::remember('home.static_data', now()->addMinutes(10), function () {
            return [
                'categories' => Category::query()
                    ->whereHas('nominees', fn ($query) => $query->where('status', 'approved'))
                    ->orderBy('name')
                    ->get(['id', 'name']),
                'teamMembers' => TeamMember::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(),
                'pastWinners' => PastWinner::query()
                    ->where('is_active', true)
                    ->latest()
                    ->take(8)
                    ->get(),
                'partners' => Partner::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(),
                'galleryImages' => GalleryImage::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->take(8)
                    ->get(['id', 'image', 'title', 'sort_order']),
                'videoGalleries' => VideoGallery::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->take(6)
                    ->get(),
            ];
        });

        $categoryFilter = $request->input('nominee_category', 'all');
        $showAll = blank($categoryFilter) || $categoryFilter === 'all';

        $nomineesQuery = Nominee::query()
            ->select(['id', 'name', 'category_id', 'profile_photo', 'profession'])
            ->with(['category:id,name'])
            ->withCount(['votes as votes_count' => fn ($query) => $query->where('status', 'valid')])
            ->where('status', 'approved')
            ->orderBy('name');

        if (! $showAll) {
            $nomineesQuery->where('category_id', (int) $categoryFilter);
        }

        $featuredNominees = $nomineesQuery
            ->paginate(12, ['*'], 'nominee_page')
            ->withQueryString();

        $captcha = VoteCaptcha::refresh();
        $votingPublic = VotingSettings::isPublicVisible();

        return view('welcome', array_merge($static, compact(
            'featuredNominees',
            'showAll',
            'categoryFilter',
            'captcha',
            'votingPublic',
        )));
    }
}