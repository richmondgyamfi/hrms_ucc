<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Model;

/**
 * Base for the models mapped onto the real UCC production schema (see [[legacy-replatform]]).
 *
 * The legacy tables predate Laravel's conventions: the business key is the integer `staff_no`,
 * not `id`; most tables carry no created_at/updated_at pair; and flags are enum('0','1'). So
 * timestamps are off by default and the connection is pinned to `legacy` so these models resolve
 * to the real database even under the SQLite test connection.
 */
abstract class LegacyModel extends Model
{
    protected $connection = 'legacy';

    public $timestamps = false;

    protected $guarded = [];
}
