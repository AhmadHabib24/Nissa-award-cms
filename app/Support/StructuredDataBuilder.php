<?php

namespace App\Support;

use Illuminate\Support\Collection;

class StructuredDataBuilder
{
    /**
     * @param  array<string, string>  $settings
     * @param  Collection<int, object>|array<int, object>  $socialLinks
     * @return array<string, mixed>
     */
    public static function graph(
        array $settings,
        Collection|array $socialLinks,
        string $pageUrl,
        string $pageTitle,
        string $pageDescription,
    ): array {
        $base = rtrim((string) config('app.url'), '/');
        $email = $settings['email'] ?? 'contact@nissaawards.com';
        $phone = $settings['phone'] ?? '+92 309 7961212';

        $sameAs = collect($socialLinks)
            ->pluck('url')
            ->filter()
            ->values()
            ->all();

        $logo = asset('images/nisaalogo.png');

        $organization = [
            '@type' => 'Organization',
            '@id' => $base.'/#organization',
            'name' => 'Nissa Awards',
            'url' => $base.'/',
            'logo' => $logo,
            'image' => $logo,
            'email' => $email,
            'telephone' => $phone,
            'sameAs' => $sameAs,
            'description' => 'Annual awards ceremony celebrating women empowerment, leadership, and innovation.',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Nishat Hotel, Emporium Mall',
                'addressLocality' => 'Lahore',
                'addressCountry' => 'PK',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'email' => $email,
                'telephone' => $phone,
                'availableLanguage' => ['en', 'ur'],
            ],
        ];

        $website = [
            '@type' => 'WebSite',
            '@id' => $base.'/#website',
            'url' => $base.'/',
            'name' => 'Nissa Awards',
            'description' => $pageDescription,
            'publisher' => ['@id' => $base.'/#organization'],
            'inLanguage' => 'en',
        ];

        $webPage = [
            '@type' => 'WebPage',
            '@id' => $pageUrl.'#webpage',
            'url' => $pageUrl,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $base.'/#website'],
            'about' => ['@id' => $base.'/#organization'],
        ];

        $event = [
            '@type' => 'Event',
            '@id' => $base.'/#nissa-awards-event',
            'name' => 'Nissa Awards',
            'description' => 'Awards ceremony and empowerment conference honoring outstanding women.',
            'organizer' => ['@id' => $base.'/#organization'],
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'eventStatus' => 'https://schema.org/EventScheduled',
            'location' => [
                '@type' => 'Place',
                'name' => $settings['Event Venue'] ?? 'Nishat Hotel, Emporium Mall, Lahore',
                'address' => 'Lahore, Pakistan',
            ],
        ];

        return [
            '@context' => 'https://schema.org',
            '@graph' => [$organization, $website, $webPage, $event],
        ];
    }
}