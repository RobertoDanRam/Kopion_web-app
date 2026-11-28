<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const ADMIN = 'Admin';

    public const EDITOR = 'Editor';

    public const COLLABORATOR = 'Collaborator';

    public const CUSTOMER = 'Customer';

    public const STAFF = [self::ADMIN, self::EDITOR, self::COLLABORATOR];

    public const ALL = [...self::STAFF, self::CUSTOMER];

    public const INVENTORY = [self::ADMIN, self::EDITOR];

    public const SALES = [self::ADMIN, self::COLLABORATOR];

    protected $fillable = ['name'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
