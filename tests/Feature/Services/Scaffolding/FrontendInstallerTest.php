<?php

declare(strict_types=1);

namespace Tests\Feature\Services\Scaffolding;

use App\Services\Scaffolding\FrontendInstaller;
use App\Services\Scaffolding\Presets\VuePreset;
use Illuminate\Contracts\Process\ProcessResult;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Symfony\Component\Process\Process as NativeProcess;
use Tests\TestCase;

final class FrontendInstallerTest extends TestCase
{
    /** The fresh project without installed JavaScript dependencies. */
    protected string $root;

    /** Create a minimal starter that has never run pnpm install. */
    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir() . '/frontend-cold-test-' . Str::uuid();
        $files = new Filesystem();
        foreach (['resources/js', 'bootstrap', 'routes'] as $directory) {
            $files->ensureDirectoryExists($this->root . '/' . $directory);
        }

        foreach (['vite.config.js', 'package.json', '.prettierrc'] as $path) {
            $files->copy(base_path($path), $this->root . '/' . $path);
        }

        $files->put($this->root . '/composer.json', '{"require":{}}');
        $files->put($this->root . '/composer.lock', '{"packages":[],"packages-dev":[]}');
        $files->put($this->root . '/resources/js/app.js', '');
        $files->put($this->root . '/bootstrap/app.php', '<?php use Illuminate\\Foundation\\Configuration\\Middleware; return $app->withMiddleware(function (Middleware $middleware): void {});');
        $files->put($this->root . '/routes/web.php', "<?php use Illuminate\\Support\\Facades\\Route; Route::view('/', 'welcome');");
    }

    /** Remove the isolated fixture without following its dependency symlink. */
    protected function tearDown(): void
    {
        $files = new Filesystem();
        $files->delete($this->root . '/node_modules');
        $files->deleteDirectory($this->root);

        parent::tearDown();
    }

    /** Make Vite available through installation before executing the real parser. */
    #[TestWith([false])]
    #[TestWith([true])]
    public function test_installs_existing_dependencies_before_generating_frontend(bool $locked): void
    {
        $files = new Filesystem();
        if ($locked) {
            $files->put($this->root . '/pnpm-lock.yaml', "lockfileVersion: '9.0'\nimporters:\n  .: {}\n");
        }

        Process::preventStrayProcesses();
        Process::fake(function (PendingProcess $process) use ($files): ProcessResult {
            if (is_array($process->command) && array_slice($process->command, 0, 2) === ['pnpm', 'install']) {
                $files->link(base_path('node_modules'), $this->root . '/node_modules');
            }

            if (is_array($process->command) && $process->command[0] === 'node') {
                $parser = new NativeProcess($process->command, $this->root);
                $parser->mustRun();

                return Process::result(output: $parser->getOutput());
            }

            return Process::result();
        });
        $output = '';

        $this->app->make(FrontendInstaller::class)->install($this->root, new VuePreset(), true,
            function (string $buffer) use (&$output): void {
                $output .= $buffer;
            });

        $this->assertFileExists($this->root . '/vite.config.ts');
        $this->assertFileExists($this->root . '/resources/js/app.ts');
        $entry = $files->get($this->root . '/resources/js/app.ts');
        $this->assertStringContainsString("import.meta.env.VITE_APP_NAME || 'Laravel'", $entry);
        $this->assertStringContainsString('title: (title) => (title ? `${title} - ${appName}` : appName)', $entry);
        $this->assertFileDoesNotExist($this->root . '/vite.config.js');
        $this->assertStringContainsString('Frontend installed.', $output);
        Process::assertRan(fn (PendingProcess $process): bool => $process->path === $this->root
            && $process->command === ['pnpm', 'install', '--ignore-scripts', '--no-prod',
                $locked ? '--frozen-lockfile' : '--no-frozen-lockfile']);
    }

    /** Keep application sources untouched when the initial package installation fails. */
    public function test_failed_dependency_installation_stops_before_source_changes(): void
    {
        Process::preventStrayProcesses();
        Process::fake(['*' => Process::result(errorOutput: 'Installation failed', exitCode: 1)]);
        $package = file_get_contents($this->root . '/package.json');
        $output = '';
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Installation failed');

        try {
            $this->app->make(FrontendInstaller::class)->install($this->root, new VuePreset(), true,
                function (string $buffer) use (&$output): void {
                    $output .= $buffer;
                });
        } finally {
            $this->assertSame($package, file_get_contents($this->root . '/package.json'));
            $this->assertFileExists($this->root . '/vite.config.js');
            $this->assertFileDoesNotExist($this->root . '/vite.config.ts');
            Process::assertRanTimes(fn (): bool => true, 1);

        }
    }
}
