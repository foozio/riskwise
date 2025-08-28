<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetupIRMCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'irm:setup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set up the Integrated Risk Management system';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Setting up Integrated Risk Management system...');
        
        // Run migrations
        $this->info('Running migrations...');
        $this->call('migrate:fresh');
        
        // Seed the database with initial data
        $this->info('Seeding database...');
        $this->call('db:seed');
        
        // Create storage directories
        $this->info('Creating storage directories...');
        $this->call('storage:link');
        
        $this->info('IRM system setup completed successfully!');
    }
}