<?php

declare(strict_types=1);

use Awcodes\Gravatar\Gravatar;

it('can generate a gravatar URL', function () {
    $url = Gravatar::get('test@example.com');

    expect($url)->toBe('https://www.gravatar.com/avatar/55502f40dc8b7c769880b10874abc9d0?s=80&d=mp&r=g');
});

it('sends the encoded name with the initials default', function () {
    $url = Gravatar::get('test@example.com', default: 'initials', name: ' Zoë "Z" O\'Neil & Co ');

    expect($url)->toBe('https://www.gravatar.com/avatar/55502f40dc8b7c769880b10874abc9d0?s=80&d=initials&r=g&name=Zo%C3%AB%20%22Z%22%20O%27Neil%20%26%20Co');
});

it('omits a blank name', function (?string $name) {
    expect(Gravatar::get('test@example.com', default: 'initials', name: $name))
        ->toEndWith('?s=80&d=initials&r=g');
})->with([null, '', '  ']);

it('does not send the name with other defaults', function () {
    expect(Gravatar::get('test@example.com', default: 'mp', name: 'John Doe'))
        ->toEndWith('?s=80&d=mp&r=g');
});
