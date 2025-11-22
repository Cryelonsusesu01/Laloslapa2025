<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
*/

// Inspire command
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Custom Console Commands Schedule
Schedule::command('reports:generate-daily')->dailyAt('23:00');
Schedule::command('payouts:process')->dailyAt('02:00');
Schedule::command('orders:check-pending')->everyFiveMinutes();
Schedule::command('notifications:send-reminders')->dailyAt('09:00');
Schedule::command('backup:database')->dailyAt('01:00');

// Cleanup Tasks
Schedule::command('auth:clear-resets')->everyFifteenMinutes();
Schedule::command('telescope:prune --hours=48')->daily();
Schedule::command('cache:clear')->weekly();

// Monitoring Tasks
Schedule::command('system:health-check')->everyMinute();
Schedule::command('orders:check-stuck')->hourly();

// Data Sync Tasks
Schedule::command('shipping:sync-rates')->daily();
Schedule::command('currency:sync-rates')->dailyAt('03:00');

// Backup Tasks
Schedule::command('backup:clean')->daily()->at('01:30');
Schedule::command('backup:run')->dailyAt('02:30');

// Report Generation
Schedule::command('reports:generate-monthly')->monthlyOn(1, '03:00');
Schedule::command('reports:generate-yearly')->yearlyOn(1, 1, '04:00');

// Maintenance Tasks
Schedule::command('temporary-files:clean')->daily();
Schedule::command('logs:clean')->weekly();

// Custom Command for Order Automation
Schedule::command('orders:auto-cancel-unpaid')->everyMinute();
Schedule::command('orders:auto-complete-delivered')->everyMinute();

// Notification Tasks
Schedule::command('notifications:send-order-reminders')->hourly();
Schedule::command('notifications:send-payment-reminders')->everyThirtyMinutes();

// Database Optimization
Schedule::command('database:optimize')->weekly();

// Custom Health Checks
Schedule::call(function () {
    // Check critical services
    \App\Services\SystemHealthService::checkServices();
})->everyFiveMinutes();
