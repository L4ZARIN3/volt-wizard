<?php

declare(strict_types=1);

namespace VoltWizard\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeStepViewCommand extends Command
{
    protected $signature = 'make:wizard-step
        {name : The step slug (e.g. cloud-config)}
        {--wizard= : Path to the wizard to co-locate with (e.g. forms/whatsapp/create-whatsapp-wizard)}
        {--volt : Steps are co-located with a Volt page (resources/views/pages/...)}
        {--livewire : Steps are co-located with a Livewire component (resources/views/livewire/...)}
        {--force : Overwrite existing file}';

    protected $description = 'Create a new wizard step Blade view (co-located with its wizard)';

    public function handle(): int
    {
        $slug    = Str::kebab($this->argument('name'));
        $wizard  = $this->option('wizard');
        $force   = $this->option('force');
        $isVolt  = $this->option('volt') || ! $this->option('livewire');

        if ($wizard) {
            // Co-locate with the wizard
            $wizard   = str_replace('\\', '/', trim($wizard, '/\\'));
            $segments = explode('/', $wizard);
            array_pop($segments); // remove the component name, keep directory
            $directory = implode('/', $segments);

            $generatorBase = $isVolt
                ? config('volt-wizard.generator.volt', 'pages')
                : config('volt-wizard.generator.livewire', 'livewire');

            $stepsDir = resource_path("views/{$generatorBase}" . ($directory ? "/{$directory}" : '') . '/steps');
        } else {
            // Fallback to config prefix
            $prefix   = config('volt-wizard.views_prefix', 'wizard.steps');
            $stepsDir = resource_path('views/' . str_replace('.', '/', $prefix));
        }

        $path = "{$stepsDir}/{$slug}.blade.php";

        if (file_exists($path) && ! $force) {
            $this->error("Step view already exists: {$path}");
            $this->line('Use --force to overwrite.');
            return self::FAILURE;
        }

        if (! is_dir($stepsDir)) {
            mkdir($stepsDir, 0755, true);
        }

        $title = Str::title(str_replace('-', ' ', $slug));
        $field = Str::snake(str_replace('-', '_', $slug));

        $stub = <<<BLADE
{{-- Step: {$title} --}}
<div>
    <div class="vw-field">
        <label class="vw-label">{$title}</label>
        <input
            class="vw-input @error('wizardState.{$field}') vw-input--error @enderror"
            wire:model.live="wizardState.{$field}"
            placeholder="Digite aqui..."
        />
        @error('wizardState.{$field}')
            <p class="vw-error">{{ \$message }}</p>
        @enderror
    </div>
</div>
BLADE;

        file_put_contents($path, $stub);

        $this->components->info("Step view created: <comment>{$path}</comment>");

        return self::SUCCESS;
    }
}
