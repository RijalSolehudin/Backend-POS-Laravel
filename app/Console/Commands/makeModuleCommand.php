<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('make:module {moduleName}')]
#[Description('Make a new module with clean architecture folder structure and files')]
class makeModuleCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $inputName = $this->argument('moduleName');
        $moduleName = Str::studly($inputName);
        
        $this->info('Creating module: ' . $moduleName);

        $modulePath = app_path("Modules/{$moduleName}");

        if (is_dir($modulePath)) {
            $this->error("Module {$moduleName} already exists!");
            return Command::FAILURE;
        }

        // Create directories
        $dirs = [
            $modulePath,
            $modulePath . '/Controllers',
            $modulePath . '/DTOs',
            $modulePath . '/Models',
            $modulePath . '/Repositories',
            $modulePath . '/Routes',
            $modulePath . '/Services',
            $modulePath . '/UseCases',
        ];

        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
        }

        // Placeholders to replace in stubs
        $placeholders = [
            'moduleName' => $moduleName,
            'moduleNameCamel' => Str::camel($moduleName),
            'moduleNamePlural' => Str::plural($moduleName),
            'moduleNamePluralCamel' => Str::camel(Str::plural($moduleName)),
            'moduleNamePluralLower' => Str::lower(Str::plural($moduleName)),
        ];

        // Files to generate
        $files = [
            'controller' => $modulePath . "/Controllers/{$moduleName}Controller.php",
            'dto' => $modulePath . "/DTOs/{$moduleName}DTO.php",
            'model' => $modulePath . "/Models/{$moduleName}.php",
            'repository-interface' => $modulePath . "/Repositories/{$moduleName}RepositoryInterface.php",
            'repository' => $modulePath . "/Repositories/{$moduleName}Repository.php",
            'routes' => $modulePath . "/Routes/api.php",
            'service' => $modulePath . "/Services/{$moduleName}Service.php",
            'usecase' => $modulePath . "/UseCases/{$moduleName}UseCase.php",
        ];

        foreach ($files as $stubName => $targetPath) {
            $this->generateFile($stubName, $targetPath, $placeholders);
        }

        // Auto register repository binding
        $this->registerRepositoryBinding($moduleName);

        $this->info("Module {$moduleName} generated successfully.");
        return Command::SUCCESS;
    }

    /**
     * Generate file from stub template.
     */
    protected function generateFile($stubName, $targetPath, $placeholders)
    {
        $stubFile = base_path("stubs/module/{$stubName}.stub");

        if (!file_exists($stubFile)) {
            $this->error("Stub file not found: {$stubFile}");
            return;
        }

        $content = file_get_contents($stubFile);

        foreach ($placeholders as $search => $replace) {
            $content = str_replace("{{{$search}}}", $replace, $content);
        }

        file_put_contents($targetPath, $content);
        
        $relativePath = str_replace(base_path() . '/', '', $targetPath);
        $this->line("Created: {$relativePath}");
    }

    /**
     * Automatically register repository binding in ModuleServiceProvider.
     */
    protected function registerRepositoryBinding($moduleName)
    {
        $providerFile = app_path('Providers/ModuleServiceProvider.php');

        if (!file_exists($providerFile)) {
            $this->warn("ModuleServiceProvider not found at {$providerFile}. Skipping repository binding registration.");
            return;
        }

        $content = file_get_contents($providerFile);

        // Check if already registered
        $bindingSearch = "\\App\\Modules\\{$moduleName}\\Repositories\\{$moduleName}RepositoryInterface::class";
        if (strpos($content, $bindingSearch) !== false) {
            $this->info("Repository binding for {$moduleName} is already registered.");
            return;
        }

        $targetPlaceholder = '// Bind Repositories to their Interfaces here';
        if (strpos($content, $targetPlaceholder) === false) {
            $this->warn("Placeholder comment '{$targetPlaceholder}' not found in ModuleServiceProvider. Skipping automatic binding.");
            return;
        }

        // Format binding code nicely
        $bindingCode = "\n        \$this->app->bind(\n            \\App\\Modules\\{$moduleName}\\Repositories\\{$moduleName}RepositoryInterface::class,\n            \\App\\Modules\\{$moduleName}\\Repositories\\{$moduleName}Repository::class\n        );";

        $content = str_replace($targetPlaceholder, $targetPlaceholder . $bindingCode, $content);

        file_put_contents($providerFile, $content);
        $this->info("Registered repository bindings in ModuleServiceProvider.");
    }
}
