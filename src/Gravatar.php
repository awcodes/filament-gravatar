<?php

declare(strict_types=1);

namespace Awcodes\Gravatar;

use Awcodes\Gravatar\Enums\Defaults;
use Awcodes\Gravatar\Enums\Rating;

class Gravatar
{
    public const DEFAULT_SIZE = 80;

    public const MIN_SIZE = 1;

    public const MAX_SIZE = 2048;

    /**
     * Get either a Gravatar URL or complete image tag for a specified email address.
     *
     * @param  string|null  $email  The email address
     * @param  int  $size  Size in pixels, defaults to 80px [ 1 - 2048 ]
     * @param  string  $default  Default imageset to use [ initials | color | 404 | mp | identicon | monsterid | wavatar | robohash ]
     * @param  string  $rating  Maximum rating (inclusive) [ g | pg | r | x ]
     * @param  bool  $asImage  True to return a complete IMG tag False for just the URL
     * @param  array  $attributes  Optional, additional key/value attributes to include in the IMG tag
     * @param  string|null  $name  Name to take initials from when the default is initials, the name itself is never sent
     * @return string containing either just a URL or a complete image tag
     *
     * @source https://gravatar.com/site/implement/images/php/
     */
    public static function get(
        ?string $email = null,
        int $size = self::DEFAULT_SIZE,
        string $default = Defaults::Mp->value,
        string $rating = Rating::G->value,
        bool $asImage = false,
        array $attributes = [],
        ?string $name = null,
    ): string {
        $url = 'https://www.gravatar.com/avatar';
        if (! in_array($email, [null, '', '0'], true)) {
            $url .= '/' . md5(mb_strtolower(trim($email)));
        }
        $url .= "?s=$size&d=$default&r=$rating";
        if ($default === Defaults::Initials->value && filled($initials = static::initials($name))) {
            $url .= '&initials=' . rawurlencode($initials);
        }
        if ($asImage) {
            $url = '<img src="' . $url . '"';
            foreach ($attributes as $key => $val) {
                $url .= ' ' . $key . '="' . $val . '"';
            }
            $url .= ' />';
        }

        return $url;
    }

    /**
     * Matches the initials Gravatar takes from a full name: the first and last words only.
     */
    protected static function initials(?string $name): string
    {
        $initials = collect(preg_split('/\s+/u', $name ?? '') ?: [])
            ->map(fn (string $word): string => mb_substr((string) preg_replace('/^[^\p{L}\p{N}]+/u', '', $word), 0, 1))
            ->filter(filled(...))
            ->values();

        return $initials->count() > 1
            ? $initials->first() . $initials->last()
            : (string) $initials->first();
    }
}
