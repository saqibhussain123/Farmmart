<?php

namespace Botble\Base\Facades;

use Botble\Base\Supports\Breadcrumb as BreadcrumbSupport;
use Illuminate\Support\Facades\Facade;

/**
 * @method static \Botble\Base\Supports\Breadcrumb for(string $group)
 * @method static \Botble\Base\Supports\Breadcrumb default()
 * @method static \Botble\Base\Supports\Breadcrumb add(string $label, string $url = '')
 * @method static \Botble\Base\Supports\Breadcrumb prepend(string $label, string $url = '')
 * @method static \Illuminate\Support\Collection getItems()
 * @method static string render()
 * @method static string toHtml()
 * @method static \Botble\Base\Supports\Breadcrumb renderUsing(\Closure $renderUsingCallback)
 * @method static \Botble\Base\Supports\Breadcrumb beforeRendering(\Closure $beforeRenderCallback)
 * @method static \Botble\Base\Supports\Breadcrumb afterRendering(\Closure $afterRenderCallback)
 * @method static mixed|null rendering(\Closure|string $content)
 *
 * @see \Botble\Base\Supports\Breadcrumb
 */
class Breadcrumb extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BreadcrumbSupport::class;
    }
}
