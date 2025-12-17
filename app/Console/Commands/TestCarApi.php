<?php

namespace App\Console\Commands;

use App\Services\CarApiService;
use Illuminate\Console\Command;

class TestCarApi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'carapi:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test CarAPI integration';

    /**
     * Execute the console command.
     */
    public function handle(CarApiService $carApi)
    {
        $this->info('🧪 Testing CarAPI Integration...');
        $this->newLine();

        // Test Years
        $this->info('Testing Years endpoint...');
        $years = $carApi->getYears();
        $this->line('Years count: ' . count($years));
        $this->line('Sample years: ' . implode(', ', array_slice($years, 0, 10)));
        $this->newLine();

        // Test Makes
        $this->info('Testing Makes for 2024...');
        $makes = $carApi->getMakes(2024);
        $this->line('Makes count: ' . count($makes));
        if (!empty($makes)) {
            $sampleMakes = array_slice($makes, 0, 5);
            foreach ($sampleMakes as $make) {
                $this->line('  - ' . (is_array($make) ? ($make['name'] ?? json_encode($make)) : $make));
            }
        }
        $this->newLine();

        // Test Models
        if (!empty($makes)) {
            // Handle both old cache format and new format
            if (isset($makes[1]) && is_array($makes[1])) {
                $actualMakes = $makes[1];
            } else {
                $actualMakes = $makes;
            }

            if (!empty($actualMakes) && isset($actualMakes[0])) {
                $firstMake = is_array($actualMakes[0]) ? ($actualMakes[0]['name'] ?? 'Toyota') : $actualMakes[0];
                $this->info("Testing Models for {$firstMake} 2024...");
                $models = $carApi->getModels($firstMake, 2024);
                $this->line('Models count: ' . count($models));
                if (!empty($models)) {
                    $sampleModels = array_slice($models, 0, 5);
                    foreach ($sampleModels as $model) {
                        $this->line('  - ' . (is_array($model) ? ($model['name'] ?? json_encode($model)) : $model));
                    }
                }
            }
        }

        $this->newLine();
        $this->info('✅ Test Complete!');

        return Command::SUCCESS;
    }
}
