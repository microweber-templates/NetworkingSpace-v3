<?php

namespace Templates\NetworkingSpace\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class NetworkingSpaceTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'NetworkingSpace';

    protected string $moduleNameLower = 'networkingspace';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
