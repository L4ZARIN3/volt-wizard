<?php

declare(strict_types=1);

namespace VoltWizard\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeWizardCommand extends Command
{
    protected $signature = 'make:wizard
        {name : Path/name of the wizard (e.g. forms/whatsapp/create-whatsapp-wizard)}
        {--volt : Generate as a Volt class-based page}
        {--livewire : Generate as a traditional Livewire component}
        {--steps=* : Step slugs to scaffold (e.g. --steps=type --steps=config --steps=review)}
        {--force : Overwrite existing files}';

    protected $description = 'Create a new Volt Wizard component with co-located step views';

    public function handle(): int
    {
        $name   = $this->argument('name');
        $isVolt = $this->option('volt') || ! $this->option('livewire');
        $steps  = $this->option('steps');
        $force  = $this->option('force');

        if (empty($steps)) {
            $steps = ['step-one', 'step-two', 'step-three'];
        }

        // Normalize slashes and parse path parts
        $name      = str_replace('\\', '/', trim($name, '/\\'));
        $segments  = explode('/', $name);
        $component = Str::kebab(array_pop($segments));
        $directory = implode('/', $segments); // e.g. "forms/whatsapp"

        if ($isVolt) {
            $this->generateVolt($directory, $component, $steps, $force);
        } else {
            $this->generateLivewire($directory, $component, $steps, $force);
        }

        $this->newLine();
        $this->info('✅  Wizard created successfully!');
        $this->newLine();

        // Show the generated structure
        $baseDir = $isVolt
            ? config('volt-wizard.generator.volt', 'pages')
            : config('volt-wizard.generator.livewire', 'livewire');

        $base = "resources/views/{$baseDir}/" . ($directory ? "{$directory}/" : '');

        $this->components->twoColumnDetail('<fg=gray>Structure</>', '');
        $this->components->twoColumnDetail(
            "  <fg=gray>{$base}</>",
            ''
        );
        $this->components->twoColumnDetail(
            "  <fg=green>├── {$component}.blade.php</>",
            'Wizard component'
        );
        $this->components->twoColumnDetail(
            "  <fg=green>└── steps/</>",
            ''
        );
        foreach ($steps as $i => $step) {
            $slug   = Str::kebab($step);
            $prefix = $i === count($steps) - 1 ? '    └──' : '    ├──';
            $this->components->twoColumnDetail(
                "  <fg=green>{$prefix} {$slug}.blade.php</>",
                ''
            );
        }

        return self::SUCCESS;
    }

    /* ─── Volt generation ───────────────────────────────────────────── */

    protected function generateVolt(string $directory, string $component, array $steps, bool $force): void
    {
        $baseDir  = config('volt-wizard.generator.volt', 'pages');
        $basePath = resource_path("views/{$baseDir}" . ($directory ? "/{$directory}" : ''));
        $compPath = "{$basePath}/{$component}.blade.php";
        $stepsDir = "{$basePath}/steps";

        if (file_exists($compPath) && ! $force) {
            $this->error("File already exists: {$compPath}");
            $this->line('Use --force to overwrite.');
            return;
        }

        // View prefix for @include: {baseDir}.{directory}.steps
        $viewPrefix = $baseDir
            . ($directory ? '.' . str_replace('/', '.', $directory) : '')
            . '.steps';

        $stub = $this->getVoltStub($component, $steps, $viewPrefix);

        if (! is_dir(dirname($compPath))) {
            mkdir(dirname($compPath), 0755, true);
        }

        file_put_contents($compPath, $stub);
        $this->components->info("Volt page: <comment>{$compPath}</comment>");

        $this->generateStepViews($stepsDir, $steps, $force);
    }

    /* ─── Livewire generation ───────────────────────────────────────── */

    protected function generateLivewire(string $directory, string $component, array $steps, bool $force): void
    {
        // PHP class: app/Livewire/{Directory}/{ClassName}.php
        $className = Str::studly($component);
        $namespace = 'App\\Livewire';
        $classDir  = app_path('Livewire');

        if ($directory) {
            $nsParts   = array_map(fn ($s) => Str::studly($s), explode('/', $directory));
            $namespace .= '\\' . implode('\\', $nsParts);
            $classDir  .= '/' . implode('/', $nsParts);
        }

        $classPath = "{$classDir}/{$className}.php";

        if (file_exists($classPath) && ! $force) {
            $this->error("File already exists: {$classPath}");
            $this->line('Use --force to overwrite.');
            return;
        }

        // Step views: resources/views/{baseDir}/{directory}/steps/
        $baseDir   = config('volt-wizard.generator.livewire', 'livewire');
        $viewsBase = resource_path("views/{$baseDir}" . ($directory ? "/{$directory}" : ''));
        $stepsDir  = "{$viewsBase}/steps";

        $viewPrefix = $baseDir
            . ($directory ? '.' . str_replace('/', '.', $directory) : '')
            . '.steps';

        $stub = $this->getLivewireStub($namespace, $className, $steps, $viewPrefix);

        if (! is_dir($classDir)) {
            mkdir($classDir, 0755, true);
        }

        file_put_contents($classPath, $stub);
        $this->components->info("Livewire component: <comment>{$classPath}</comment>");

        $this->generateStepViews($stepsDir, $steps, $force);
    }

    /* ─── Step views generation ─────────────────────────────────────── */

    protected function generateStepViews(string $stepsDir, array $steps, bool $force): void
    {
        if (! is_dir($stepsDir)) {
            mkdir($stepsDir, 0755, true);
        }

        foreach ($steps as $step) {
            $slug = Str::kebab($step);
            $path = "{$stepsDir}/{$slug}.blade.php";

            if (file_exists($path) && ! $force) {
                $this->warn("  Step view exists (skipping): {$path}");
                continue;
            }

            $stub = $this->getStepViewStub($slug);
            file_put_contents($path, $stub);
            $this->components->info("Step view: <comment>{$path}</comment>");
        }
    }

    /* ─── Stubs ─────────────────────────────────────────────────────── */

    protected function getVoltStub(string $component, array $steps, string $viewPrefix): string
    {
        $title     = Str::title(str_replace('-', ' ', $component));
        $stepsCode = $this->buildStepsArray($steps);

        return <<<PHP
<?php

use Livewire\Volt\Component;
use VoltWizard\Concerns\HasWizard;
use VoltWizard\Step;

new class extends Component {
    use HasWizard;

    public function steps(): array
    {
        return [
{$stepsCode}
        ];
    }

    public function stepsViewPrefix(): string
    {
        return '{$viewPrefix}';
    }

    public function wizardTitle(): string
    {
        return '{$title}';
    }

    public function wizardSubtitle(): string
    {
        return 'Siga os passos para completar o processo.';
    }

    public function initialState(): array
    {
        return [];
    }

    public function onComplete(array \$state): void
    {
        // Handle completion — save to DB, dispatch job, etc.
        // \$this->redirect('/success');
    }

    public function render(): mixed
    {
        return \$this->renderWizard();
    }
}; ?>
PHP;
    }

    protected function getLivewireStub(string $namespace, string $className, array $steps, string $viewPrefix): string
    {
        $title     = Str::title(str_replace('-', ' ', Str::kebab($className)));
        $stepsCode = $this->buildStepsArray($steps);

        return <<<PHP
<?php

declare(strict_types=1);

namespace {$namespace};

use VoltWizard\Wizard;
use VoltWizard\Step;

class {$className} extends Wizard
{
    public function steps(): array
    {
        return [
{$stepsCode}
        ];
    }

    public function stepsViewPrefix(): string
    {
        return '{$viewPrefix}';
    }

    public function wizardTitle(): string
    {
        return '{$title}';
    }

    public function wizardSubtitle(): string
    {
        return 'Siga os passos para completar o processo.';
    }

    public function initialState(): array
    {
        return [];
    }

    public function onComplete(array \$state): void
    {
        // Handle completion — save to DB, dispatch job, etc.
    }
}
PHP;
    }

    protected function buildStepsArray(array $steps): string
    {
        $lines = [];
        $total = count($steps);

        foreach ($steps as $i => $step) {
            $slug    = Str::kebab($step);
            $title   = Str::title(str_replace('-', ' ', $slug));
            $num     = $i + 1;
            $isFirst = $i === 0;
            $isLast  = $i === $total - 1;

            $line = "            Step::make('{$slug}')\n";
            $line .= "                ->title('{$title}')\n";
            $line .= "                ->description('Passo {$num} de {$total}')\n";
            $line .= "                ->view('{$slug}')\n";

            if ($isFirst) {
                $line .= "                ->actions(back: false)";
            } elseif ($isLast) {
                $line .= "                ->actions(cancel: false, close: true)";
            } else {
                $line .= "                ->actions()";
            }

            $line .= ",";
            $lines[] = $line;
        }

        return implode("\n\n", $lines);
    }

    protected function getStepViewStub(string $slug): string
    {
        $title = Str::title(str_replace('-', ' ', $slug));
        $field = Str::snake(str_replace('-', '_', $slug));

        $stub = <<<'BLADE'
{{-- Step: __TITLE__ --}}
<div>
    <div class="vw-field">
        <label class="vw-label">__TITLE__</label>
        <input
            class="vw-input @error('wizardState.__FIELD__') vw-input--error @enderror"
            wire:model.live="wizardState.__FIELD__"
            placeholder="Digite aqui..."
        />
        @error('wizardState.__FIELD__')
            <p class="vw-error">{{ $message }}</p>
        @enderror
    </div>
</div>
BLADE;

        return str_replace(
            ['__TITLE__', '__FIELD__'],
            [$title, $field],
            $stub
        );
    }
}
