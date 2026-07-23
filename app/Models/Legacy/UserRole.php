<?php

namespace App\Models\Legacy;

/**
 * A privilege code and its description (01 = HR Enquiries, 02 = HR Data Clerk, 03 = Unit Staff,
 * 04 = Unit Head, …). Referenced by the code strings in `user.role` / `user.roles`.
 */
class UserRole extends LegacyModel
{
    protected $table = 'user_roles';

    protected $primaryKey = 'role';

    public $incrementing = false;

    protected $keyType = 'string';
}
