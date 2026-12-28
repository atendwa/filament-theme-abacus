<?php

declare(strict_types=1);

namespace Atendwa\AbacusTheme;

final class Theme
{
    public const string ID = 'abacus';

    public const string NAME = 'Abacus';

    public const string PACKAGE = 'atendwa/filament-theme-abacus';

    public const string DESCRIPTION = 'A calm page for reading figures, with clear totals';

    public const string SWATCH = 'linear-gradient(#d3dbea, #d3dbea) no-repeat 4px 5px / 18px 2px, linear-gradient(#123a8c, #123a8c) no-repeat 4px 11px / 18px 4px, #fff';

    public const float HUE = 261.5;

    public const float STRENGTH = .157;

    /**
     * Whether the login page has the picture of the error pages behind it. One that stands beside the form is only for errors.
     */
    public const bool PICTURE_ON_LOGIN = false;
}
