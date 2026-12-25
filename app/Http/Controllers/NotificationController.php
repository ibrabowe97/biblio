<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesNotifications;

class NotificationController extends Controller
{
    use ManagesNotifications;

    protected function notificationsView(): string
    {
        return 'notifications.index';
    }
}
