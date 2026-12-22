<?php

namespace App\Support;

use App\Models\Edition;
use Illuminate\Http\Request;

class PageMarkdownExporter
{
    public static function wantsMarkdown(Request $request): bool
    {
        if ($request->query('format') === 'markdown') {
            return true;
        }

        $accept = strtolower($request->header('Accept', ''));

        return str_contains($accept, 'text/markdown')
            || str_contains($accept, 'text/x-markdown');
    }

    public static function forRoute(?string $routeName, Request $request, array $settings = []): ?string
    {
        $base = rtrim((string) config('app.url'), '/');
        $email = $settings['email'] ?? 'contact@nissaawards.com';
        $phone = $settings['phone'] ?? '+92 309 7961212';

        return match ($routeName) {
            'home' => self::section('Nissa Awards — Home', <<<MD
The Nissa Awards celebrate visionary women shaping the future through leadership and innovation.

## Quick links
- [Vote for nominees]({$base}/vote)
- [About us]({$base}/about)
- [Become a sponsor]({$base}/sponsor)
- [Contact]({$base}/contact)

## Contact
- Email: [{$email}](mailto:{$email})
- Phone: [{$phone}](tel:{$phone})
MD),
            'about' => self::section('About Nissa Awards', <<<MD
The Nissa Awards is an annual celebration honoring women who empower communities worldwide.

[Home]({$base}/) · [Vote]({$base}/vote) · [Contact]({$base}/contact)
MD),
            'vote.index' => self::section('Vote — Nissa Awards', <<<MD
Cast your public vote for approved nominees by category.

Rules: one vote per email per edition; numeric captcha required on submit.

[Return to home]({$base}/)
MD),
            'contact' => self::section('Contact Nissa Awards', <<<MD
Reach the team for nominations, sponsorships, or event questions.

- Email: [{$email}](mailto:{$email})
- Phone: [{$phone}](tel:{$phone})
- Office: Nishat Hotel, Emporium Mall, Lahore, Pakistan
MD),
            'sponsor' => self::section('Become a Sponsor', <<<MD
Partner with Nissa Awards to support women empowerment and visibility.

[Contact us]({$base}/contact)
MD),
            'partners.index' => self::section('Partners', <<<MD
Organizations partnering with Nissa Awards.

[Home]({$base}/)
MD),
            'editions.index' => self::section('Previous Editions', <<<MD
Archive of past Nissa Awards editions and hall-of-fame winners.

[Home]({$base}/)
MD),
            'edition.detail' => self::editionDetail($request, $base),
            'policy.privacy' => self::section('Privacy Policy', 'See HTML version for full legal text.'),
            'policy.shipping' => self::section('Shipping Policy', 'See HTML version for full legal text.'),
            'terms' => self::section('Terms of Service', 'See HTML version for full legal text.'),
            default => null,
        };
    }

    private static function editionDetail(Request $request, string $base): ?string
    {
        $year = $request->route('year');
        $edition = Edition::query()->where('year', $year)->where('is_active', true)->first();
        if (! $edition) {
            return null;
        }

        return self::section("Nissa Awards {$edition->year}", <<<MD
Edition year: {$edition->year}
Venue: {$edition->venue}
Status: {$edition->status}

[All editions]({$base}/previous-editions)
MD);
    }

    private static function section(string $title, string $body): string
    {
        return "# {$title}\n\n{$body}\n";
    }
}