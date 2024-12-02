<?php

namespace Filament;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

/**
 * @deprecated Use `MinimalTheme::make()` in a middleware or service provider instead.
 */
class MinimalThemeServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-minimal-theme');
    }

    public function packageBooted(): void
    {
        MinimalTheme::configure();
    }
}
