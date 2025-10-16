<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use App\Models\Old\OldBook;
use Illuminate\Support\Facades\Log;

class CopyBookDataFromOldDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:copy-book-data-from-old-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy all book data from the old database to the current one';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Copying book data from old database');

        $oldBooks = OldBook::all();
        foreach ($oldBooks as $oldBook) {
            Log::info($oldBook->title);
            $newBook = new Book();
            $newBook->title = $oldBook->title;
            $newBook->year = $oldBook->year;
            $newBook->code = $oldBook->code;
            $newBook->country = $oldBook->country;
            $newBook->type = $oldBook->type;
            $newBook->created_at = $oldBook->created_at;
            $newBook->updated_at = $oldBook->updated_at;
            $newBook->save();
        }

        $this->info('Copied books');
    }
}
