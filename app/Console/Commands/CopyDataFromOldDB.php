<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CopyDataFromOldDB extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:copy-data-from-old-d-b';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all commands to copy data from the old database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
