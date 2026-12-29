<?php
/**
 * Internationalisation tests: English / Hausa, fallback behaviour.
 *
 * @package AATech\Tests
 * @license MIT
 */

declare(strict_types=1);

use AATech\I18n;

return [

    'supported locales are English and Hausa' => function (): void {
        Assert::same(['en', 'ha'], I18n::SUPPORTED);
    },

    'locale normalisation accepts Hausa' => function (): void {
        Assert::same('ha', I18n::normalise('ha'));
        Assert::same('ha', I18n::normalise('HA'));
        Assert::same('ha', I18n::normalise('ha-NG'));
    },

    'unknown or empty locale falls back to English' => function (): void {
        Assert::same('en', I18n::normalise('fr'));
        Assert::same('en', I18n::normalise(''));
        Assert::same('en', I18n::normalise(null));
    },

    'English strings are returned for the English locale' => function (): void {
        $t = I18n::boot('en');
        Assert::same('AATech Digital Safety', $t->get('app.short'));
    },

    'Hausa strings are returned for the Hausa locale' => function (): void {
        $t = I18n::boot('ha');
        Assert::same('AATech Kare Lafiya ta Yanar Gizo', $t->get('app.short'));
    },

    'placeholder replacement works' => function (): void {
        $t = I18n::boot('en');
        $text = $t->get('result.summary.high', ['count' => 3]);
        Assert::strContains('3', $text, 'count placeholder should be replaced');
        Assert::false(str_contains($text, ':count'), 'placeholder token must be gone');
    },

    'a missing key falls back to the key name (never crashes)' => function (): void {
        $t = I18n::boot('en');
        Assert::same('this.key.does.not.exist', $t->get('this.key.does.not.exist'));
        Assert::false($t->has('this.key.does.not.exist'));
    },

    'English and Hausa files expose the same number of keys (parity)' => function (): void {
        $en = require AATECH_ROOT . '/lang/en.php';
        $ha = require AATECH_ROOT . '/lang/ha.php';
        Assert::same(count($en), count($ha), 'language files must stay in sync');
    },

    'Hausa is a left-to-right Latin-script language' => function (): void {
        Assert::false(I18n::boot('ha')->isRtl());
    },
];
