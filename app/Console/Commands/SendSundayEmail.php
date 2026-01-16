<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SendSundayEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-sunday';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'débloquer les utilisateur';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users= User::whereDoesntHave('roles')->get();
        foreach ($users as $user) {
            $user->attachRole('user');
        }
    }
}
