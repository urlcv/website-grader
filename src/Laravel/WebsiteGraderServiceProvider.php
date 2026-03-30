<?php

declare(strict_types=1);

namespace URLCV\WebsiteGrader\Laravel;

use Illuminate\Support\ServiceProvider;

class WebsiteGraderServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'website-grader');
    }
}

