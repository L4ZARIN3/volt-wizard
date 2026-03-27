<?php

declare(strict_types=1);

namespace VoltWizard\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use VoltWizard\VoltWizardServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            VoltWizardServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('volt-wizard.theme', 'dark');
        $app['config']->set('volt-wizard.debug', true);
        $app['config']->set('volt-wizard.views_prefix', 'wizard.steps');

        // Register test step views
        $app['view']->addLocation(__DIR__ . '/views');
    }
}
