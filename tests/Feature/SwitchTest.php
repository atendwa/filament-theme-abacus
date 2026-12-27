<?php

declare(strict_types=1);

use Atendwa\AbacusTheme\AbacusThemePlugin;
use Atendwa\AbacusTheme\Pages\AppearancePage;
use Atendwa\AbacusTheme\Tests\Fixtures\OtherTheme;
use Livewire\Livewire;

$themes = fn (): array => [AbacusThemePlugin::make()->authorize(), new OtherTheme];

it('offers the themes in the menu, on the login page and on the appearance page of a developer', function () use ($themes): void {
    $this->restartWith($themes(), 'local');

    $this->get('/office/login')->assertSee('sk-switch-login')->assertSee('Another theme');
    $this->signIn();
    $this->get('/office')->assertSee('sk-switch-menu');
    $this->get('/office/appearance')->assertSee('sk-switch-page');
});

it('offers nothing to switch outside local development', function (string $environment) use ($themes): void {
    $this->restartWith($themes(), $environment);
    $this->withUnencryptedCookie('filament-theme', 'filament-theme-other');

    $this->get('/office/login')->assertDontSee('sk-switch')->assertSee('abacus.css');
    $this->signIn();
    $this->get('/office')->assertDontSee('sk-switch')->assertSee('abacus.css');
    $this->get('/office/appearance')->assertDontSee('sk-switch')->assertSee('abacus.css');
})->with(['production', 'staging', 'testing']);

it('offers nothing to switch when it is the only theme', function (): void {
    $this->restartWith([AbacusThemePlugin::make()], 'local');

    $this->get('/office/login')->assertDontSee('sk-switch');
});

it('steps back for the theme a developer chose', function () use ($themes): void {
    $this->restartWith($themes(), 'local');
    $this->withUnencryptedCookie('filament-theme', 'filament-theme-other');

    $this->get('/office/login')->assertOk()->assertDontSee('abacus.css');
    $this->signIn();
    $this->get('/office/appearance')->assertRedirect('https://office.test/other-appearance');

    request()->cookies->set('filament-theme', 'filament-theme-other');

    expect(AppearancePage::shouldRegisterNavigation())->toBeFalse();
});

it('adds nothing outside local development when another theme came first', function (): void {
    $this->restartWith([new OtherTheme, AbacusThemePlugin::make()->authorize()]);
    $this->signIn();

    $this->get('/office')->assertOk()->assertDontSee('abacus.css');
    $this->get('/office/appearance')->assertNotFound();
    $this->get('/office/appearance-abacus')->assertNotFound();
});

it('has an address of its own beside a theme that came first', function (): void {
    $this->restartWith([new OtherTheme, AbacusThemePlugin::make()->authorize()], 'local');
    $this->withUnencryptedCookie('filament-theme', 'filament-theme-abacus');
    $this->signIn();

    $this->get('/office/appearance-abacus')->assertOk()->assertSee('abacus.css');
});

it('opens the appearance page to any developer, when nothing was said', function (): void {
    $this->restartWith([AbacusThemePlugin::make()], 'local');
    $this->signIn();

    Livewire::test(AppearancePage::class)->assertOk();
});
