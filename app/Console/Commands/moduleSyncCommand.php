<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('module:sync')]
#[Description('Scan all modules and ensure standard folder structures exist')]
class moduleSyncCommand extends Command
{
    /**
     * Standard folder structures for each module.
     * Add new directories here to scale the structure.
     *
     * @var array<string>
     */
    protected array $standardDirectories = [
        'Controllers',
        'DTOs',
        'UseCases',
        'Repositories',
        'Services',
        'Models',
        'Routes',
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $modulesPath = app_path('Modules');

        if (!is_dir($modulesPath)) {
            $this->error("Modules directory not found at {$modulesPath}");
            return Command::FAILURE;
        }

        $items = scandir($modulesPath);
        $modules = [];

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            if (is_dir($modulesPath . '/' . $item)) {
                $modules[] = $item;
            }
        }

        if (empty($modules)) {
            $this->info('No modules found in ' . $modulesPath);
            return Command::SUCCESS;
        }

        $this->info('Scanning ' . count($modules) . ' module(s)...');

        foreach ($modules as $module) {
            $this->line("Checking module: <info>{$module}</info>");
            $modulePath = $modulesPath . '/' . $module;

            foreach ($this->standardDirectories as $dir) {
                $dirPath = $modulePath . '/' . $dir;

                if (!is_dir($dirPath)) {
                    if (mkdir($dirPath, 0755, true)) {
                        $this->line("  <comment>[CREATED]</comment> Directory: {$dir}");
                    } else {
                        $this->error("  [FAILED] Could not create directory: {$dir}");
                    }
                } else {
                    $this->line("  <info>[OK]</info> Directory: {$dir}", 'v');
                }
            }
        }

        $this->info('Synchronization complete.');
        return Command::SUCCESS;
    }
}
