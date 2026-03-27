<?php

declare(strict_types=1);

namespace VoltWizard;

use Illuminate\Support\ServiceProvider;
use VoltWizard\Commands\MakeWizardCommand;
use VoltWizard\Commands\MakeStepViewCommand;

class VoltWizardServiceProvider extends ServiceProvider
{
    /**
     * No singletons, no mutable bindings — fully Octane-safe.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/volt-wizard.php',
            'volt-wizard'
        );
    }

    public function boot(): void
    {
        $this->loadViewsFrom(
            __DIR__ . '/../resources/views',
            'volt-wizard'
        );

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/volt-wizard.php' => config_path('volt-wizard.php'),
            ], 'volt-wizard-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/volt-wizard'),
            ], 'volt-wizard-views');

            $this->publishes([
                __DIR__ . '/../stubs' => base_path('stubs/volt-wizard'),
            ], 'volt-wizard-stubs');

            $this->commands([
                MakeWizardCommand::class,
                MakeStepViewCommand::class,
            ]);
        }
    }
}
