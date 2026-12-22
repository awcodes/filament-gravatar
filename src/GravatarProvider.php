<?php

declare(strict_types=1);

namespace Awcodes\Gravatar;

use Awcodes\Gravatar\Enums\Defaults;
use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Filament\Models\Contracts\HasName;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class GravatarProvider implements AvatarProvider
{
    public function get(Model | Authenticatable $record): string
    {
        $email = data_get($record, 'email');
        $default = GravatarPlugin::get()->getDefault();

        return Gravatar::get(
            email: is_string($email) ? $email : null,
            size: GravatarPlugin::get()->getSize(),
            default: $default,
            rating: GravatarPlugin::get()->getRating(),
            name: $default === Defaults::Initials->value ? $this->getName($record) : null,
        );
    }

    protected function getName(Model | Authenticatable $record): ?string
    {
        // Filament throws when the name is missing, but the record should still get an avatar.
        if (! $record instanceof HasName && blank(data_get($record, 'name'))) {
            return null;
        }

        return Filament::getNameForDefaultAvatar($record);
    }
}
