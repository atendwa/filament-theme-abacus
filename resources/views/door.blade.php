@if (isset($code) || \Atendwa\AbacusTheme\Theme::PICTURE_ON_LOGIN)
    <div class="sk-scene" aria-hidden="true">
        @include('filament-theme-abacus::scene', ['code' => $code ?? null])
    </div>
@endif
