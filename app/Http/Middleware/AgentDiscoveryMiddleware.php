<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Support\PageMarkdownExporter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgentDiscoveryMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->is('admin*', 'livewire*')) {
            if (PageMarkdownExporter::wantsMarkdown($request)) {
                $routeName = $request->route()?->getName();
                $settings = Setting::query()->pluck('value', 'key')->all();
                $markdown = PageMarkdownExporter::forRoute($routeName, $request, $settings);

                if ($markdown !== null) {
                    return response($markdown, 200, [
                        'Content-Type' => 'text/markdown; charset=UTF-8',
                        'Link' => $this->linkHeaderValue($request),
                    ]);
                }
            }
        }

        /** @var Response $response */
        $response = $next($request);

        if ($request->isMethod('GET')
            && ! $request->is('admin*', 'livewire*', 'robots.txt', 'sitemap.xml', 'llms.txt', '.well-known/*')
            && str_contains($response->headers->get('Content-Type', ''), 'text/html')) {
            $response->headers->set('Link', $this->linkHeaderValue($request), false);
        }

        return $response;
    }

    private function linkHeaderValue(Request $request): string
    {
        $base = rtrim((string) config('app.url'), '/');
        $markdown = $request->fullUrlWithQuery(['format' => 'markdown']);

        return implode(', ', [
            '<'.$base.'/llms.txt>; rel="describedby"; type="text/plain"',
            '<'.$markdown.'>; rel="alternate"; type="text/markdown"',
        ]);
    }
}