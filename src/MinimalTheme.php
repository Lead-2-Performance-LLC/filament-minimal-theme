<?php

namespace Filament;

use Filament\Contracts\Plugin;
use Filament\Forms\Components\Wizard;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\Support\Facades\FilamentColor;
use Filament\Support\Facades\FilamentIcon;
use Illuminate\Support\HtmlString;

class MinimalTheme implements Plugin
{
    protected bool $shouldBeRegistered = false;

    public static function make(): static
    {
        $plugin = app(static::class);
        $plugin->shouldBeRegistered = true;

        $caller = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1];
        $callerClass = $caller['class'] ?? null;

        if (! ($callerClass && is_subclass_of($callerClass, PanelProvider::class))) {
            FilamentColor::register($plugin::getColors());
            $plugin::registerColorShades();
            FilamentIcon::register($plugin::getIcons());
            $plugin::configureComponents();
        }

        return $plugin;
    }

    public function getId(): string
    {
        return 'minimal-theme';
    }

    public function register(Panel $panel): void
    {
        if (! $this->shouldBeRegistered) {
            return;
        }

        $panel
            ->colors(static::getColors())
            ->icons(static::getIcons())
            ->simplePageMaxContentWidth(MaxWidth::Small);
    }

    public function boot(Panel $panel): void
    {
        static::registerColorShades();
        static::configureComponents();
    }

    /**
     * @return array<string, array{50: string, 100: string, 200: string, 300: string, 400: string, 500: string, 600: string, 700: string, 800: string, 900: string, 950: string} | string>
     */
    public static function getColors(): array
    {
        return [
            'danger' => Color::Rose,
            'gray' => Color::Zinc,
            'info' => Color::Blue,
            'primary' => Color::Blue,
            'success' => Color::Emerald,
            'warning' => Color::Yellow,
        ];
    }

    public static function registerColorShades(): void
    {
        FilamentColor::addShades('badge', [100, 300, 700]);
        FilamentColor::removeShades('badge', [50, 600]);
        FilamentColor::addShades('badge.icon', [400, 600]);
        FilamentColor::removeShades('badge.icon', [500]);
        FilamentColor::addShades('notifications::notification.icon', [500]);
    }

    /**
     * @return array<string, string>
     */
    public static function getIcons(): array
    {
        return [
            'breadcrumbs.separator' => new HtmlString('/'),
            'breadcrumbs.separator.rtl' => new HtmlString('\\'),
            'modal.close-button' => 'heroicon-s-x-mark',
            'actions::delete-action.modal' => 'heroicon-s-trash',
            'actions::detach-action.modal' => 'heroicon-s-x-mark',
            'actions::dissociate-action.modal' => 'heroicon-s-x-mark',
            'actions::force-delete-action.modal' => 'heroicon-s-trash',
            'actions::restore-action.modal' => 'heroicon-s-arrow-uturn-left',
            'forms::components.wizard.completed-step' => 'heroicon-m-check',
            'infolists::components.icon-entry.false' => 'heroicon-s-x-circle',
            'infolists::components.icon-entry.true' => 'heroicon-s-check-circle',
            'notifications::database.modal.empty-state' => 'heroicon-s-bell-slash',
            'panels::pages.dashboard.navigation-item' => 'heroicon-m-home',
            'panels::resources.pages.edit-record.navigation-item' => 'heroicon-m-pencil-square',
            'panels::resources.pages.manage-related-records.navigation-item' => 'heroicon-m-rectangle-stack',
            'panels::resources.pages.view-record.navigation-item' => 'heroicon-m-eye',
            'panels::sidebar.collapse-button' => 'heroicon-s-chevron-left',
            'panels::sidebar.collapse-button.rtl' => 'heroicon-s-chevron-right',
            'panels::sidebar.expand-button' => 'heroicon-s-chevron-right',
            'panels::sidebar.expand-button.rtl' => 'heroicon-s-chevron-left',
            'panels::topbar.open-database-notifications-button' => 'heroicon-s-bell',
            'panels::topbar.open-sidebar-button' => 'heroicon-s-bars-3',
            'panels::topbar.close-sidebar-button' => 'heroicon-s-x-mark',
            'tables::columns.icon-column.false' => 'heroicon-s-x-circle',
            'tables::columns.icon-column.true' => 'heroicon-s-check-circle',
            'tables::empty-state' => 'heroicon-s-x-mark',
        ];
    }

    public static function configureComponents(): void
    {
        Wizard::configureUsing(function (Wizard $wizard) {
            $wizard->contained(false);
        });
    }

    /**
     * @deprecated Use `make()` instead.
     */
    public static function configure(): void
    {
        static::make();
    }

    /**
     * @deprecated Use `make()` instead.
     */
    public static function configureColors(): void
    {
        FilamentColor::register(static::getColors());
    }

    /**
     * @deprecated Use `registerColorShades()` instead.
     */
    public static function configureColorShades(): void
    {
        static::registerColorShades();
    }

    /**
     * @deprecated Use `make()` instead.
     */
    public static function configureIcons(): void
    {
        FilamentIcon::register(static::getIcons());
    }
}
