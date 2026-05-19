<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Mail;
use App\Mail\ReminderMail;

#[Signature('app:send-reminder')]
#[Description('Command description')]
class SendReminder extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        Mail::to('ssowmiya122003@gmail.com')->send(new ReminderMail());
        return Command::SUCCESS;
    }
}
