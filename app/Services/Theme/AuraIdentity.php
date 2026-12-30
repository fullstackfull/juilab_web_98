<?php

namespace App\Services\Theme;

/** Who this shop is. Written by scripts/brand/apply.php from brand/brand.json: change that file, never this one. */
final class AuraIdentity
{
    public const NAME = 'JuveLab';
    public const NAME_IN_ARABIC = 'جوفيلاب';
    public const SHORT_NAME = 'JuveLab';

    /** The letters of a page in Arabic. The files of the site are called after FILE, those of the printed documents after STATIC; ID is the word the studio and the documents know the family by, MEASURE what sets it to the measure the look was drawn in. */
    public const ARABIC = 'IBM Plex Sans Arabic';
    public const ARABIC_FILE = 'ibm-plex-sans-arabic';
    public const ARABIC_STATIC = 'JuveLabSansArabic';
    public const ARABIC_ID = 'ibm_plex_sans_arabic';
    public const ARABIC_MEASURE = 'size-adjust: 100%; ascent-override: 72.6%; descent-override: 27.4%; line-gap-override: 20%;';

    /** The letters of a page in English. */
    public const LATIN = 'IBM Plex Sans';
    public const LATIN_FILE = 'ibm-plex-sans';
    public const LATIN_ID = 'ibm_plex_sans';

    /** How wide the whole logo and the small sign are to their height, and how wide each of them stands at least, in points of a screen and on paper in millimetres; 0 where the brand asks for nothing. */
    public const LOGO_SHAPE = 3.556;
    public const SIGN_SHAPE = 5.172;
    public const LOGO_AT_LEAST = 0;
    public const SIGN_AT_LEAST = 0;
    public const LOGO_IN_PRINT_AT_LEAST = 0;

    /** What stands at the head of the site, `logo` or `monogram`, and how tall. */
    public const HEAD = 'logo';
    public const HEAD_HEIGHT = 54;
}
