<?php

namespace Templates\Ziza\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class ZizaTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Ziza';

    protected string $moduleNameLower = 'ziza';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
