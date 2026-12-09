<?php

declare(strict_types=1);

namespace App\Services\Scaffolding\Presets;

class SveltePreset extends AbstractInertiaPreset
{
    /**
     * Identify the preset.
     */
    public function identifier(): string
    {
        return 'svelte';
    }

    /**
     * Supply the framework dependencies alongside shared Inertia tooling.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public function dependencies(): array
    {
        $dependencies = parent::dependencies();
        $dependencies['pnpm'] = [
            'production' => [
                ...$dependencies['pnpm']['production'],
                '@sentry/svelte' => '11.25.0',
                'svelte' => '5.60.2',
                '@inertiajs/svelte' => '3.11.0',
            ],
            'development' => [
                ...$dependencies['pnpm']['development'],
                '@sveltejs/vite-plugin-svelte' => '7.3.3',
                'svelte-check' => '4.7.9',
                'eslint-plugin-svelte' => '3.24.1',
                'prettier-plugin-svelte' => '4.2.0',
            ],
        ];

        return $dependencies;
    }

    /**
     * Describe the application entry suffix.
     */
    public function entryExtension(): string
    {
        return 'ts';
    }

    /**
     * Describe the page component suffix.
     */
    public function pageExtension(): string
    {
        return 'svelte';
    }

    /**
     * Supply the framework plugin import.
     */
    public function pluginImport(): string
    {
        return "import { svelte } from '@sveltejs/vite-plugin-svelte'";
    }

    /**
     * Supply the framework plugin expression.
     */
    public function pluginExpression(): string
    {
        return 'svelte()';
    }

    /**
     * Supply the type checking command.
     */
    public function typecheck(): string
    {
        return 'svelte-check --tsconfig ./tsconfig.json && tsc --noEmit';
    }
}
