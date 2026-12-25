<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesNotifications;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    use ManagesNotifications;

    protected function notificationsView(): string
    {
        return 'admin.notifications.index';
    }
}
