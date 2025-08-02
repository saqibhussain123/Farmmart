<?php

namespace Botble\Base\Facades;

use Botble\Base\Supports\DashboardMenu as DashboardMenuSupport;
use Illuminate\Support\Facades\Facade;

/**
 * @method static \Botble\Base\Supports\DashboardMenu make()
 * @method static \Botble\Base\Supports\DashboardMenu setGroupId(string $id)
 * @method static \Botble\Base\Supports\DashboardMenu for(string $id)
 * @method static \Botble\Base\Supports\DashboardMenu default()
 * @method static \Botble\Base\Supports\DashboardMenu group(string $id, \Closure $callback)
 * @method static string getGroupId()
 * @method static \Botble\Base\Supports\DashboardMenu registerItem(array $options)
 * @method static \Botble\Base\Supports\DashboardMenu removeItem(array|string $id)
 * @method static bool hasItem(string $id)
 * @method static \Illuminate\Support\Collection getAll(string $id = 'admin')
 * @method static array|null getItemById(string $itemId)
 * @method static \Illuminate\Support\Collection|null getItemsByParentId(string $parentId)
 * @method static \Botble\Base\Supports\DashboardMenu beforeRetrieving(\Closure $callback)
 * @method static \Botble\Base\Supports\DashboardMenu afterRetrieved(\Closure $callback)
 * @method static void clearCachesForCurrentUser()
 * @method static void clearCaches()
 * @method static bool hasCache()
 * @method static \Botble\Base\Supports\DashboardMenu|mixed when(\Closure|mixed|null $value = null, callable|null $callback = null, callable|null $default = null)
 * @method static \Botble\Base\Supports\DashboardMenu|mixed unless(\Closure|mixed|null $value = null, callable|null $callback = null, callable|null $default = null)
 * @method static \Botble\Base\Supports\DashboardMenu|\Illuminate\Support\HigherOrderTapProxy tap(callable|null $callback = null)
 *
 * @see \Botble\Base\Supports\DashboardMenu
 */
class DashboardMenu extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DashboardMenuSupport::class;
    }
}
