<?php

declare(strict_types=1);

use Awcodes\Gravatar\GravatarPlugin;
use Awcodes\Gravatar\GravatarProvider;
use Filament\Facades\Filament;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Model;
use Workbench\App\Models\User;

beforeEach(function () {
    $this->panel = Filament::getCurrentOrDefaultPanel();
});

it('can generate a gravatar URL', function () {
    $this->panel
        ->plugins([
            GravatarPlugin::make()
                ->default('robohash')
                ->size(200)
                ->rating('pg'),
        ]);

    $user = User::factory()->create([
        'email' => 'test@example.com',
    ])->refresh();

    $url = (new GravatarProvider)->get($user);

    expect($url)->toBe('https://www.gravatar.com/avatar/55502f40dc8b7c769880b10874abc9d0?s=200&d=robohash&r=pg');
});

it('sends only the initials of the user name with the initials default', function () {
    $this->panel->plugins([GravatarPlugin::make()->default('initials')]);

    $user = User::factory()->make(['email' => 'test@example.com', 'name' => 'John Doe']);

    expect((new GravatarProvider)->get($user))
        ->toBe('https://www.gravatar.com/avatar/55502f40dc8b7c769880b10874abc9d0?s=80&d=initials&r=g&initials=JD');
});

it('does not send initials with other defaults', function () {
    $this->panel->plugins([GravatarPlugin::make()->default('robohash')]);

    $user = User::factory()->make(['name' => 'John Doe']);

    expect((new GravatarProvider)->get($user))->not->toContain('initials=');
});

it('uses the Filament name when the user has one', function () {
    $this->panel->plugins([GravatarPlugin::make()->default('initials')]);

    $user = new class extends User implements HasName
    {
        public function getFilamentName(): string
        {
            return 'Jane Smith';
        }
    };

    expect((new GravatarProvider)->get($user))->toEndWith('&initials=JS');
});

it('still generates a URL when the user has no name', function () {
    $this->panel->plugins([GravatarPlugin::make()->default('initials')]);

    $user = new User(['email' => 'test@example.com']);

    expect((new GravatarProvider)->get($user))->toEndWith('?s=80&d=initials&r=g');
});

it('still generates a URL when missing attributes are prevented', function () {
    $this->panel->plugins([GravatarPlugin::make()->default('initials')]);

    $user = User::factory()->create()->newQuery()->select(['id', 'email'])->firstOrFail();

    Model::preventAccessingMissingAttributes();

    try {
        expect((new GravatarProvider)->get($user))->toEndWith('?s=80&d=initials&r=g');
    } finally {
        Model::preventAccessingMissingAttributes(false);
    }
});
