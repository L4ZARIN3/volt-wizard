<?php

return [
    /*
     * |--------------------------------------------------------------------------
     * | Theme
     * |--------------------------------------------------------------------------
     * |
     * | The default visual theme for the wizard. Built-in options: 'dark', 'light'.
     * | You can publish the views and create your own theme.
     * |
     */
    'theme' => 'dark',

    /*
     * |--------------------------------------------------------------------------
     * | Labels
     * |--------------------------------------------------------------------------
     * |
     * | Default button labels. Override per-wizard via methods on your component.
     * |
     */
    'labels' => [
        'next' => 'Próximo',
        'back' => 'Voltar',
        'cancel' => 'Cancelar',
        'close' => 'Fechar',
        'finish' => 'Finalizar',
    ],

    /*
     * |--------------------------------------------------------------------------
     * | Defaults
     * |--------------------------------------------------------------------------
     * |
     * | Default wizard header content.
     * |
     */
    'defaults' => [
        'title' => 'Wizard',
        'subtitle' => '',
    ],

    /*
     * |--------------------------------------------------------------------------
     * | Completed Screen
     * |--------------------------------------------------------------------------
     * |
     * | Configuration for the wizard completion screen.
     * |
     */
    'completed' => [
        'title' => 'Concluído!',
        'message' => 'O processo foi finalizado com sucesso.',
        'show_restart' => true,
        'restart_label' => 'Criar outro',
    ],

    /*
     * |--------------------------------------------------------------------------
     * | Debug
     * |--------------------------------------------------------------------------
     * |
     * | Show the debug/meta bar at the bottom of the wizard.
     * | Useful during development — shows current step, path, and progress.
     * |
     */
    'debug' => env('VOLT_WIZARD_DEBUG', false),

    /*
     * |--------------------------------------------------------------------------
     * | Views Prefix
     * |--------------------------------------------------------------------------
     * |
     * | The prefix for step view resolution. When a step has view('type'),
     * | it resolves to "{prefix}.type". Set to empty string for no prefix.
     * |
     */
    'views_prefix' => 'wizards.steps',

    /*
     * |--------------------------------------------------------------------------
     * | Generator Paths
     * |--------------------------------------------------------------------------
     * |
     * | Base directories for the make:wizard command.
     * | Relative to resource_path('views/').
     * |
     * | 'volt' — where Volt pages are generated.
     * | 'livewire' — where Livewire step views are generated.
     * |
     * | Examples:
     * |   'volt' => 'pages'          → resources/views/pages/{path}/...
     * |   'volt' => 'livewire'       → resources/views/livewire/{path}/...
     * |   'volt' => 'wizards'        → resources/views/wizards/{path}/...
     * |   'livewire' => 'livewire'   → resources/views/livewire/{path}/steps/...
     * |
     */
    'generator' => [
        'volt' => 'wizards',
        'livewire' => 'livewire',
    ],
];
