# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.0] - 2025-01-01

### Added
- Initial release
- `Wizard` base component (extend for traditional Livewire)
- `HasWizard` trait (compose for Volt class-based components)
- `Step` class with fluent API
- Branching paths via `nextStepUsing()` and `showWhen()`
- Per-step validation with Laravel rules
- Lifecycle hooks: `onComplete`, `onCancel`, `onError`, `beforeLeave`, `onEnter`
- Progress bar with animated fill
- Step dots indicator
- Dark and Light themes via CSS variables
- Artisan generators: `make:wizard` and `make:wizard-step`
- Publishable config, views, and stubs
- Blade components: `option-card`, `field`, `review-row`
- Slide-in/out animation between steps
- Full Octane compatibility (zero static/global state)
- Support for Laravel 11/12 + Livewire 3.4+ + Volt 1.6+
