<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SendFridayEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-friday';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'bloquer les utilisateur';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
       $users=User::whereRoleIs('user')->get();
       foreach ($users as $user) {
        $user->detachRole('user');
    }
    }
}
