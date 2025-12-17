<?php

namespace App\Console\Commands;

use App\Services\CarApiService;
use Illuminate\Console\Command;

class SyncCarApiData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'carapi:sync {--year= : Specific year to sync} {--make= : Specific make to sync}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync car data from CarAPI.app (makes, models, years)';

    protected CarApiService $carApiService;

    public function __construct(CarApiService $carApiService)
    {
        parent::__construct();
        $this->carApiService = $carApiService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚗 Starting CarAPI data sync...');

        $year = $this->option('year');
        $make = $this->option('make');

        if ($make) {
            $this->syncSpecificMake($make, $year);
        } else {
            $this->syncAllData($year);
        }

        $this->newLine();
        $this->info('✅ CarAPI sync completed!');

        return Command::SUCCESS;
    }

    protected function syncAllData($year = null)
    {
        $this->info('Fetching makes...');
        $makes = $this->carApiService->getMakes($year);

        if (empty($makes)) {
            $this->error('No makes found!');
            return;
        }

        $this->info('Found ' . count($makes) . ' makes');

        $selectedMakes = $this->choice(
            'Select makes to sync (comma-separated numbers, or "all")',
            array_merge(['all'], array_map(fn($make) => $make['name'] ?? $make, $makes)),
            'all',
            null,
            true
        );

        if (in_array('all', $selectedMakes)) {
            $makesToSync = $makes;
        } else {
            $makesToSync = array_filter($makes, fn($make) => in_array($make['name'] ?? $make, $selectedMakes));
        }

        $bar = $this->output->createProgressBar(count($makesToSync));
        $bar->start();

        foreach ($makesToSync as $make) {
            $makeName = is_array($make) ? $make['name'] : $make;
            $this->syncMakeData($makeName, $year);
            $bar->advance();
        }

        $bar->finish();
    }

    protected function syncSpecificMake($make, $year = null)
    {
        $this->info("Syncing data for: {$make}");
        $this->syncMakeData($make, $year);
    }

    protected function syncMakeData($make, $year = null)
    {
        $models = $this->carApiService->getModels($make, $year);

        if (empty($models)) {
            $this->warn("No models found for {$make}");
            return;
        }

        // Store in cache for later use in your Livewire components
        cache()->put("car_data_{$make}", [
            'make' => $make,
            'models' => $models,
            'synced_at' => now()
        ], now()->addDays(7));
    }
}
