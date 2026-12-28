<?php

declare(strict_types=1);

use Awcodes\Gravatar\Gravatar;

it('can generate a gravatar URL', function () {
    $url = Gravatar::get('test@example.com');

    expect($url)->toBe('https://www.gravatar.com/avatar/55502f40dc8b7c769880b10874abc9d0?s=80&d=mp&r=g');
});

it('sends only the initials of the name with the initials default', function (string $name, string $initials) {
    $url = Gravatar::get('test@example.com', default: 'initials', name: $name);

    expect($url)->toBe('https://www.gravatar.com/avatar/55502f40dc8b7c769880b10874abc9d0?s=80&d=initials&r=g&initials=' . rawurlencode($initials));
})->with([
    'two words' => ['John Doe', 'JD'],
    'one word' => ['John', 'J'],
    'first and last of several words' => ['John Michael Doe', 'JD'],
    'surrounding and repeated whitespace' => ["  John \t Doe ", 'JD'],
    'leading punctuation' => ['[SYSTEM] "Admin"', 'SA'],
    'a word without letters' => ['John Doe &', 'JD'],
    'accented letters' => ['Émile Żak', 'ÉŻ'],
    'arabic' => ['جلال رشد', 'جر'],
    'a digit' => ['John 2nd', 'J2'],
    'zero' => ['0', '0'],
]);

it('omits the initials when the name has none', function (?string $name) {
    expect(Gravatar::get('test@example.com', default: 'initials', name: $name))
        ->toEndWith('?s=80&d=initials&r=g');
})->with([null, '', '  ', '--- &', "\xC3\x28"]);

it('does not send initials with other defaults', function () {
    expect(Gravatar::get('test@example.com', default: 'mp', name: 'John Doe'))
        ->toEndWith('?s=80&d=mp&r=g');
});
