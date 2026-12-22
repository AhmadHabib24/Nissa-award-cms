<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class AgentDiscoveryController extends Controller
{
    public function robots(): Response
    {
        $base = rtrim((string) config('app.url'), '/');

        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /livewire/',
            '',
            '# Content-Signal: how automated systems may use this site',
            'Content-Signal: search=yes, ai-input=yes, ai-train=no',
            '',
            'Sitemap: '.$base.'/sitemap.xml',
            '',
        ]);

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function sitemap(): Response
    {
        $base = rtrim((string) config('app.url'), '/');
        $now = now()->toAtomString();

        $urls = [
            ['loc' => $base.'/', 'priority' => '1.0'],
            ['loc' => $base.'/about', 'priority' => '0.8'],
            ['loc' => $base.'/vote', 'priority' => '0.9'],
            ['loc' => $base.'/contact', 'priority' => '0.8'],
            ['loc' => $base.'/sponsor', 'priority' => '0.7'],
            ['loc' => $base.'/partners', 'priority' => '0.6'],
            ['loc' => $base.'/previous-editions', 'priority' => '0.6'],
            ['loc' => $base.'/privacy-policy', 'priority' => '0.3'],
            ['loc' => $base.'/shipping-policy', 'priority' => '0.3'],
            ['loc' => $base.'/terms', 'priority' => '0.3'],
        ];

        foreach (Edition::query()->where('is_active', true)->orderByDesc('year')->get(['year']) as $edition) {
            $urls[] = [
                'loc' => $base.'/edition/'.$edition->year,
                'priority' => '0.5',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.htmlspecialchars($url['loc'], ENT_XML1)."</loc>\n";
            $xml .= '    <lastmod>'.$now."</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= '    <priority>'.$url['priority']."</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function llmsTxt(): Response
    {
        $base = rtrim((string) config('app.url'), '/');

        $settings = Cache::remember('agent.llms_settings', now()->addHour(), function () {
            return Setting::query()->pluck('value', 'key')->all();
        });

        $email = $settings['email'] ?? 'contact@nissaawards.com';
        $phone = $settings['phone'] ?? '+92 309 7961212';

        $body = <<<TXT
# Nissa Awards

> Annual awards celebrating women empowerment, leadership, and innovation. Public voting, sponsorships, and ceremony information.

## Primary pages
- Home: {$base}/
- Vote: {$base}/vote
- About: {$base}/about
- Contact: {$base}/contact
- Sponsor: {$base}/sponsor
- Partners: {$base}/partners
- Previous editions: {$base}/previous-editions

## Policies
- Privacy: {$base}/privacy-policy
- Terms: {$base}/terms
- Shipping: {$base}/shipping-policy

## Machine-readable
- Sitemap: {$base}/sitemap.xml
- Robots: {$base}/robots.txt
- MCP server card: {$base}/.well-known/mcp/server-card.json
- Markdown: append `?format=markdown` to any public page URL, or send `Accept: text/markdown`

## Contact
- Email: {$email}
- Phone: {$phone}
- mailto:{$email}

## Content use
Content-Signal: search=yes, ai-input=yes, ai-train=no

TXT;

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function mcpServerCard(): Response
    {
        $base = rtrim((string) config('app.url'), '/');

        $card = [
            'schema' => 'https://spec.modelcontextprotocol.io/schemas/server-card/v1',
            'name' => 'nissa-awards-site',
            'title' => 'Nissa Awards Website',
            'version' => '1.0.0',
            'description' => 'Read-only discovery surface for the Nissa Awards public website (vote, contact, event info).',
            'homepage' => $base.'/',
            'documentation' => [
                'llms_txt' => $base.'/llms.txt',
                'sitemap' => $base.'/sitemap.xml',
            ],
            'endpoints' => [
                [
                    'type' => 'documentation',
                    'url' => $base.'/llms.txt',
                    'transport' => 'https',
                ],
            ],
            'capabilities' => [
                'resources' => ['llms.txt', 'sitemap.xml'],
                'tools' => [
                    [
                        'name' => 'nissa_contact',
                        'description' => 'Returns official Nissa Awards contact email and phone.',
                        'browser' => true,
                    ],
                ],
            ],
        ];

        return response()->json($card, 200, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}