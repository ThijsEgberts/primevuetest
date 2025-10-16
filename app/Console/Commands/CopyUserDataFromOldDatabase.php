<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Old\OldUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CopyUserDataFromOldDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:copy-user-data-from-old-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy all user data from the old database to the current one';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Copying user data from old database');

        $oldUsers = OldUser::all();
        foreach ($oldUsers as $oldUser) {
            Log::info($oldUser->getName());

            $newUser = new User();
            $newUser->name = $oldUser->getName();
            $newUser->email = $oldUser->email;
            $newUser->password = $oldUser->password;
            $newUser->created_at = $oldUser->created_at;
            $newUser->updated_at = $oldUser->updated_at;

            $newUser->save();
        }

        $this->info('Copied users');
    }
}
