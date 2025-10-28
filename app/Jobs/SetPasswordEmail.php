<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\SetPasswordMail;

class SetPasswordEmail implements ShouldQueue
{
    use Queueable;

    // public $tries = 100;

    protected $user;
    protected $password;

    /**
     * Create a new job instance.
     */
    public function __construct($user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    public function handle()
    {
        $email = $this->user->email;
        $name = $this->user->name;
        $username = $this->user->username;
        $password = $this->password;
        $link = request()->getSchemeAndHttpHost() . '/system/login';

        try {
            Mail::to($email)->send(new SetPasswordMail($name, $username, $password, $link));
        } catch (\Exception $e) {
            return false;
        }
    }
}
