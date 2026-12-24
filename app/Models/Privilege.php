<?php

namespace App\Models;

use App\Support\StoreNavigation;
use Illuminate\Database\Eloquent\Model;

class Privilege extends Model
{
    protected $fillable = ['name', 'route_name'];

    /**
     * Make sure a privilege row exists for every navigation item in the
     * catalog, so each store link can be assigned to staff.
     */
    public static function syncFromCatalog(): void
    {
        foreach (StoreNavigation::catalog() as $item) {
            static::updateOrCreate(
                ['route_name' => $item['route']],
                ['name' => $item['label']]
            );
        }
    }
}
