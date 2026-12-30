<?php

namespace App\Services\Theme\Experience;

/**
 * The colours of the garden: how a page is lit by day and by night when the merchant chose nothing else.
 *
 * A role that still holds the contract's own colour is drawn as the garden has it, and a colour the merchant chose is drawn as chosen and carried into every light, pane
 * and lamp that is made of it. The customer app holds the same table in garden_colors.dart, so the two are one house.
 */
final class GardenPalette
{
    public const DAY = 'light';

    public const NIGHT = 'dark';

    private const ROLES = [
        self::DAY => [
            'on_accent' => '#321945', 'background' => '#F9F8FB', 'surface' => '#FDFCFC', 'surface_alt' => '#F1EDF4', 'text' => '#321646', 'muted_text' => '#644D75',
            'border' => '#DDD6E2', 'highlight' => '#D2C1DE', 'success' => '#19624D', 'warning' => '#764506', 'error' => '#8E1F3D', 'glass_tint' => '#FEFEFE',
        ],
        self::NIGHT => [
            'primary' => '#DCCFE7', 'on_primary' => '#321945', 'on_accent' => '#321945', 'background' => '#180B21', 'surface' => '#2F1840', 'surface_alt' => '#4C226D',
            'muted_text' => '#B5ABBD', 'border' => '#462C5A', 'highlight' => '#D2C1DE', 'success' => '#61DBBF', 'warning' => '#EFCF9E', 'error' => '#F2AFBC',
            'glass_tint' => '#3E2154',
        ],
    ];

    private const SAND_LAMP = 'linear-gradient(150deg,#EFE7F4,#D2C1DE 46%,#BCA3CF)';

    private const LIGHTS = [
        self::DAY => [
            'ground' => 'linear-gradient(180deg,#FEFDFE,#FAF8FB 46%,#F4F1F6)', 'light-above' => 'rgba(236,228,242,.9)', 'light-below' => 'rgba(208,193,219,.72)',
            'pane' => 'linear-gradient(180deg,rgba(255,255,255,.94),rgba(252,251,253,.82) 46%,rgba(248,245,249,.78))', 'pane-over' => '#FEFEFE',
            'lit-edge' => '#FFFFFF', 'side-edge' => 'rgba(255,255,255,.9)', 'hair' => 'rgba(102,45,145,.11)', 'hair-strong' => 'rgba(102,45,145,.22)',
            'fill' => 'rgba(102,45,145,.055)', 'fill-strong' => 'rgba(102,45,145,.1)', 'shade' => 'rgba(102,45,145,.42)', 'second-ink' => '#55386B',
            'sand' => '#662D91', 'sand-bright' => '#662D91', 'sand-text' => '#662D91', 'before' => '#9A7EAF', 'rest' => '#8D8097',
            'good' => '#257862', 'good-fill' => '#DDF1EB', 'back' => '#B33C5A', 'back-fill' => '#F7E0E3', 'warning-fill' => '#F7E6CB',
            'lamp' => 'linear-gradient(150deg,#662D91,#662D91 48%,#662D91)', 'lamp-glow' => 'rgba(102,45,145,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
        self::NIGHT => [
            'ground' => 'linear-gradient(180deg,#1E0E2B,#15091D 46%,#22102F)', 'light-above' => 'rgba(188,163,207,.14)', 'light-below' => 'rgba(133,89,166,.22)',
            'pane' => 'linear-gradient(180deg,rgba(102,45,145,.36),rgba(58,30,81,.46) 46%,rgba(43,21,59,.56))', 'pane-over' => '#331A46',
            'lit-edge' => 'rgba(235,226,239,.7)', 'side-edge' => 'rgba(227,216,235,.17)', 'hair' => 'rgba(222,212,229,.12)', 'hair-strong' => 'rgba(222,212,229,.24)',
            'fill' => 'rgba(226,216,234,.07)', 'fill-strong' => 'rgba(226,216,234,.14)', 'shade' => 'rgba(0,0,0,.85)', 'second-ink' => '#D9D2DD',
            'sand' => '#CEBCDC', 'sand-bright' => '#ECE4F3', 'sand-text' => '#DCCFE7', 'before' => '#937BA5', 'rest' => '#897697',
            'good' => '#2AC7A7', 'good-fill' => '#184135', 'back' => '#EE9AAA', 'back-fill' => '#581527', 'warning-fill' => '#482E5B',
            'lamp' => self::SAND_LAMP, 'lamp-glow' => 'rgba(210,193,222,.34)', 'lamp-card' => self::SAND_LAMP,
        ],
    ];

    /** How far a chosen colour is darkened before white is written on it in an evening pane. */
    private const EVENING_LEAST = 11.0;

    /** The deep green the shop's stages, films and evening panes are built of, in every light; the sand is what is written and lit on it. */
    private const EVENING = [
        'evening-lit' => '#662D91', 'evening-soft' => '#662D91', 'evening' => '#662D91', 'evening-ink' => '#662D91', 'evening-deep' => '#522474', 'evening-sand' => '#D9CBE4',
    ];

    private readonly ExperienceContrast $contrast;

    /**
     * @param  array<string, string>  $asked  the palette the look asks for, as the contract names it
     * @param  int|null  $depth  how deep the shop's shadows are; as deep as the garden's own when nothing is said
     */
    public function __construct(private readonly array $asked, private readonly string $light, private readonly ?int $depth = null)
    {
        $this->contrast = new ExperienceContrast();
    }

    /**
     * The palette as it is worn: the garden's colour wherever the look says nothing of its own.
     *
     * @return array<string, string>
     */
    public function worn(): array
    {
        $garden = array_filter(self::ROLES[$this->light], fn (string $role): bool => $this->isUsual($role), ARRAY_FILTER_USE_KEY);

        return array_intersect_key($garden, $this->asked) + $this->asked;
    }

    /**
     * What a page is lit and filled with beyond the palette, by the name its custom property has.
     *
     * @return array<string, string>
     */
    public function lights(): array
    {
        $worn = $this->worn();
        $isNight = $this->light === self::NIGHT;
        $chosen = [];

        if (!$this->isUsual('background')) {
            $chosen['ground'] = $this->groundOf($worn['background']);
        }
        if (!$this->isUsual('accent')) {
            $grounds = [$worn['surface'], $worn['background']];
            $chosen = [
                'light-above' => $isNight ? $this->clear($worn['accent'], 14) : $this->clear($this->mixed($worn['accent'], '#FFFFFF', 55), 70),
                'sand' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::GRAPHICS),
                'sand-bright' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'sand-text' => $this->readable($worn['accent'], on: $grounds, ink: $worn['text'], least: ExperienceContrast::TEXT),
                'lamp-card' => $this->lampOf($worn['accent'], share: 50),
            ] + $chosen;
        }
        if (!$this->isUsual('surface')) {
            [$above, $middle, $below] = array_map(fn (int $share): string => $this->clear($worn['surface'], $share), $isNight ? [62, 72, 80] : [96, 88, 84]);
            $chosen += ['pane' => "linear-gradient(180deg,{$above},{$middle} 46%,{$below})", 'pane-over' => $worn['surface']];
        }
        if (!$this->isUsual('text')) {
            $chosen += ['second-ink' => $this->mixed($worn['text'], $worn['surface'], 18)];
            foreach ($isNight ? ['hair' => 12, 'hair-strong' => 24, 'fill' => 7, 'fill-strong' => 14] : ['hair' => 11, 'hair-strong' => 22, 'fill' => 5, 'fill-strong' => 10] as $name => $share) {
                $chosen[$name] = $this->clear($worn['text'], $share);
            }
        }
        foreach (['success' => 'good', 'error' => 'back', 'warning' => 'warning'] as $role => $name) {
            if (!$this->isUsual($role)) {
                $chosen += [$name => $worn[$role], "{$name}-fill" => $this->mixed($worn['surface'], $worn[$role], 14)];
            }
        }
        if (!$this->isUsual('primary')) {
            $chosen['lamp'] = $this->lampOf($worn['primary'], share: 18);
            $chosen['light-below'] = $isNight ? $this->clear($this->mixed($worn['primary'], '#000000', 45), 24) : $this->clear($this->mixed($worn['primary'], '#FFFFFF', 65), 60);
        } elseif ($isNight && isset($chosen['lamp-card'])) {
            $chosen['lamp'] = $chosen['lamp-card'];
        }
        if (!$this->isUsual('primary') || !$this->isUsual('accent')) {
            $chosen['lamp-glow'] = $this->clear($worn[$isNight ? 'accent' : 'primary'], 34);
        }

        if (!$this->isUsual('highlight')) {
            $ink = $this->contrast->inkOn($worn['highlight']);
            $chosen += ['offer' => $worn['highlight'], 'offer-ink' => $ink, 'highlight-ink' => $ink];
        }

        $usualDepth = ExperienceContract::defaults()['shape']['shadow'];
        if ($this->depth !== null && $this->depth !== $usualDepth) {
            $chosen['shade'] = $this->castAt($this->depth / $usualDepth);
        }

        // An offer is marked in the light of the shop until the look gives the offers a colour of their own.
        return $chosen + self::LIGHTS[$this->light] + [
            'lamp-ink' => $worn['on_primary'], 'lamp-card-ink' => $worn['on_accent'],
            'offer' => 'var(--lk-lamp)', 'offer-ink' => $worn['on_primary'], 'highlight-ink' => '#371C4B',
        ];
    }

    /**
     * The evening of the shop, made of the colours it wears by day: a stage is as dark in a light page as in a dark one.
     *
     * @return array<string, string>
     */
    public function evening(): array
    {
        $worn = $this->worn();
        $chosen = [];

        if (!$this->isUsual('primary')) {
            $ink = $this->readable($worn['primary'], on: ['#FFFFFF'], ink: '#000000', least: self::EVENING_LEAST);
            $chosen = [
                'evening-lit' => $this->mixed($ink, '#FFFFFF', 18), 'evening-soft' => $this->mixed($ink, '#FFFFFF', 7), 'evening' => $ink, 'evening-ink' => $ink,
                'evening-deep' => $this->mixed($ink, '#000000', 48),
            ];
        }
        if (!$this->isUsual('accent')) {
            $chosen['evening-sand'] = $this->readable($worn['accent'], on: [($chosen + self::EVENING)['evening-lit']], ink: '#FCFDFE', least: ExperienceContrast::TEXT);
        }

        return $chosen + self::EVENING;
    }

    private function isUsual(string $role): bool
    {
        return ($this->asked[$role] ?? null) === ExperienceContract::defaults()[$this->light][$role];
    }

    /** A page in the merchant's own colour with the same fall of light the garden has. */
    private function groundOf(string $background): string
    {
        $isDark = $this->contrast->inkOn($background) === ExperienceContrast::LIGHT_INK;
        $above = $this->mixed($background, '#FFFFFF', $isDark ? 3 : 30);
        $below = $this->mixed($background, '#000000', $isDark ? 16 : 4);

        return "linear-gradient(180deg,{$above},{$background} 46%,{$below})";
    }

    /** The garden's own shadow, as many times as dark. */
    private function castAt(float $times): string
    {
        return (string) preg_replace_callback('/[\d.]+(?=\)$)/', static fn (array $share): string => (string) round(min(1, (float) $share[0] * $times), 3), self::LIGHTS[$this->light]['shade']);
    }

    /** A lamp in one colour: lit where the light falls on it, itself where it ends. */
    private function lampOf(string $colour, int $share): string
    {
        return sprintf('linear-gradient(150deg,%s,%s 48%%,%s)', $this->mixed($colour, '#FFFFFF', $share), $this->mixed($colour, '#FFFFFF', (int) ($share * .4)), $colour);
    }

    /**
     * A colour brought towards the ink until it can be told from whatever it stands on: a pane, or the page itself.
     *
     * @param  list<string>  $on
     */
    private function readable(string $colour, array $on, string $ink, float $least): string
    {
        for ($share = 0; $share < 100; $share += 10) {
            $brought = $this->mixed($colour, $ink, $share);
            if (min(array_map(fn (string $ground): float => $this->contrast->ratio($brought, $ground), $on)) >= $least) {
                return $brought;
            }
        }

        return $ink;
    }

    private function mixed(string $over, string $color, int $share): string
    {
        return ExperienceStyles::mix(over: $over, color: $color, share: $share);
    }

    private function clear(string $colour, int $share): string
    {
        return 'rgba(' . ExperienceStyles::channels($colour) . ',' . round($share / 100, 2) . ')';
    }
}
