<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Contracts\Queue\ShouldQueue;

final class QueuedResetPassword extends ResetPassword implements ShouldQueue {}
