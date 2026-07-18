<?php

namespace App\Support;

class ConferenceMenu
{
    /**
     * Header navigation tree (groups + top-level links).
     *
     * @return list<array{type: string, label_key: string, page?: string, children?: list<array{page: string, label_key: string}>}>
     */
    public static function navTree(): array
    {
        return [
            [
                'type' => 'group',
                'label_key' => 'conference.nav.groups.conference_info',
                'children' => [
                    ['page' => 'about', 'label_key' => 'conference.nav.about'],
                    ['page' => 'committees', 'label_key' => 'conference.nav.committees'],
                    ['page' => 'speakers', 'label_key' => 'conference.nav.speakers'],
                    ['page' => 'venue', 'label_key' => 'conference.nav.venue'],
                    ['page' => 'layout', 'label_key' => 'conference.nav.layout'],
                ],
            ],
            [
                'type' => 'link',
                'page' => 'program',
                'label_key' => 'conference.nav.program',
            ],
            [
                'type' => 'group',
                'label_key' => 'conference.nav.groups.registration_guide',
                'children' => [
                    ['page' => 'abstract', 'label_key' => 'conference.nav.abstract'],
                    ['page' => 'register', 'label_key' => 'conference.nav.register'],
                    ['page' => 'fees', 'label_key' => 'conference.nav.fees'],
                ],
            ],
            [
                'type' => 'group',
                'label_key' => 'conference.nav.groups.sponsorship',
                'children' => [
                    ['page' => 'sponsorship', 'label_key' => 'conference.nav.sponsorship'],
                    ['page' => 'sponsorship-layout', 'label_key' => 'conference.nav.sponsorship_layout'],
                ],
            ],
            [
                'type' => 'link',
                'page' => 'announcement',
                'label_key' => 'conference.nav.announcement',
            ],
            [
                'type' => 'group',
                'label_key' => 'conference.nav.groups.travel',
                'children' => [
                    ['page' => 'travel', 'label_key' => 'conference.nav.travel'],
                    ['page' => 'visa', 'label_key' => 'conference.nav.visa'],
                    ['page' => 'transportation', 'label_key' => 'conference.nav.transportation'],
                    ['page' => 'accommodation', 'label_key' => 'conference.nav.accommodation'],
                    ['page' => 'about-vietnam-hanoi', 'label_key' => 'conference.nav.about_vietnam_hanoi'],
                ],
            ],
        ];
    }

    /**
     * Split nav for centered-logo header: left cluster / right cluster.
     *
     * @return array{left: list<array>, right: list<array>}
     */
    public static function navTreeSplit(): array
    {
        $tree = self::navTree();
        $mid = (int) ceil(count($tree) / 2);

        return [
            'left' => array_values(array_slice($tree, 0, $mid)),
            'right' => array_values(array_slice($tree, $mid)),
        ];
    }

    /**
     * @return list<string>
     */
    public static function pageKeys(): array
    {
        return [
            'welcome',
            'about',
            'committees',
            'venue',
            'layout',
            'program',
            'speakers',
            'guidelines',
            'abstract-guidelines',
            'fees',
            'register',
            'abstract',
            'sponsorship',
            'sponsorship-layout',
            'announcement',
            'travel',
            'visa',
            'transportation',
            'accommodation',
            'about-vietnam-hanoi',
        ];
    }

    public static function isValidPage(string $page): bool
    {
        return in_array($page, self::pageKeys(), true);
    }

    public static function pageUrl(string $locale, string $page): string
    {
        if ($page === 'welcome') {
            return url('/'.$locale);
        }

        return url('/'.$locale.'/'.$page);
    }
}
