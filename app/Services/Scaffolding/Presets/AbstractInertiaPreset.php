<?php

declare(strict_types=1);

namespace App\Services\Scaffolding\Presets;

use App\Services\Scaffolding\Contracts\PresetInterface;

abstract class AbstractInertiaPreset implements PresetInterface
{
    /** Supply the dependencies shared by the bundled Inertia presets.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public function dependencies(): array
    {
        return [
            'composer' => [
                'production' => [
                    'inertiajs/inertia-laravel' => '3.8.0',
                ],
                'development' => [],
            ],
            'pnpm' => [
                'production' => ['@sentry/node' => '11.25.0'],
                'development' => [
                    'typescript' => '6.0.3',
                    '@types/node' => '24.19.4',
                    'eslint' => '9.39.5',
                    '@eslint/js' => '9.39.5',
                    'typescript-eslint' => '8.75.0',
                    'globals' => '17.15.0',
                    'prettier' => '3.10.2',
                    'eslint-config-prettier' => '10.2.0',
                    'prettier-plugin-tailwindcss' => '0.8.1',
                    '@inertiajs/vite' => '3.11.0',
                    '@sentry/vite-plugin' => '11.25.0',
                ],
            ],
        ];
    }
}
