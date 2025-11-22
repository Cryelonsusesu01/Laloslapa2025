<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\AuditLog;
use App\Models\ApiIntegration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SystemController extends Controller
{
    public function settings()
    {
        $settings = SystemSetting::all()->groupBy('group');
        $groups = [
            'general' => 'General Settings',
            'store' => 'Store Information',
            'payment' => 'Payment Settings',
            'shipping' => 'Shipping Settings',
            'notifications' => 'Notification Settings',
            'seo' => 'SEO Settings',
            'social' => 'Social Media',
            'maintenance' => 'Maintenance'
        ];

        return view('admin.system.settings', compact('settings', 'groups'));
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->except(['_token', '_method']) as $key => $value) {
            SystemSetting::setValue($key, $value);
        }

        // Clear settings cache
        Cache::forget('system_settings');

        return redirect()->back()
            ->with('success', 'System settings updated successfully.');
    }

    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('actor');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('object_type', 'like', "%{$search}%")
                  ->orWhereHas('actor', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by action
        if ($request->has('action') && $request->action !== 'all') {
            $query->where('action', $request->action);
        }

        // Filter by actor type
        if ($request->has('actor_type') && $request->actor_type !== 'all') {
            $query->where('actor_type', $request->actor_type);
        }

        // Filter by date
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->latest()->paginate(50);

        return view('admin.system.audit-logs', compact('logs'));
    }

    public function apiIntegrations(Request $request)
    {
        $query = ApiIntegration::query();

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active');
        }

        $integrations = $query->latest()->paginate(20);

        return view('admin.system.api-integrations', compact('integrations'));
    }

    public function updateApiIntegration(Request $request, ApiIntegration $integration)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
            'credentials' => 'nullable|array',
            'config' => 'nullable|array',
            'webhook_url' => 'nullable|url'
        ]);

        $integration->update($validated);

        return redirect()->back()
            ->with('success', 'API integration updated successfully.');
    }

    public function backup()
    {
        $backupPath = storage_path('app/backups');
        $backups = [];

        if (file_exists($backupPath)) {
            $files = glob($backupPath . '/*.gz');
            foreach ($files as $file) {
                $backups[] = [
                    'filename' => basename($file),
                    'size' => $this->formatBytes(filesize($file)),
                    'modified' => date('Y-m-d H:i:s', filemtime($file))
                ];
            }
        }

        // Sort by modification time (newest first)
        usort($backups, function($a, $b) {
            return strtotime($b['modified']) - strtotime($a['modified']);
        });

        return view('admin.system.backup', compact('backups'));
    }

    public function createBackup(Request $request)
    {
        $request->validate([
            'type' => 'required|in:database,full'
        ]);

        try {
            if ($request->type === 'database') {
                Artisan::call('backup:database');
            } else {
                Artisan::call('backup:run');
            }

            $output = Artisan::output();

            return redirect()->back()
                ->with('success', 'Backup created successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function downloadBackup($filename)
    {
        $filePath = storage_path('app/backups/' . $filename);

        if (!file_exists($filePath)) {
            return redirect()->back()
                ->with('error', 'Backup file not found.');
        }

        return response()->download($filePath);
    }

    public function security(Request $request)
    {
        $query = User::where('status', 'suspended');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $blockedUsers = $query->latest()->paginate(20);

        // Security statistics
        $securityStats = [
            'blocked_users' => User::where('status', 'suspended')->count(),
            'failed_logins' => AuditLog::where('action', 'login_failed')
                ->where('created_at', '>=', now()->subDays(30))
                ->count(),
            'suspicious_activities' => AuditLog::where('action', 'like', '%suspicious%')
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        return view('admin.system.security', compact('blockedUsers', 'securityStats'));
    }

    public function blockUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'reason' => 'required|string|max:500'
        ]);

        $user = User::find($request->user_id);
        $user->update(['status' => 'suspended']);

        // Log the action
        activity()
            ->performedOn($user)
            ->withProperties(['reason' => $request->reason])
            ->log('user_blocked');

        return redirect()->back()
            ->with('success', 'User blocked successfully.');
    }

    public function unblockUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::find($request->user_id);
        $user->update(['status' => 'active']);

        // Log the action
        activity()
            ->performedOn($user)
            ->log('user_unblocked');

        return redirect()->back()
            ->with('success', 'User unblocked successfully.');
    }

    public function health()
    {
        $health = [
            'database' => $this->checkDatabaseHealth(),
            'storage' => $this->checkStorageHealth(),
            'cache' => $this->checkCacheHealth(),
            'queue' => $this->checkQueueHealth(),
            'last_cron' => $this->getLastCronRun(),
        ];

        return view('admin.system.health', compact('health'));
    }

    private function checkDatabaseHealth()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'healthy', 'message' => 'Database connection is OK'];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'message' => $e->getMessage()];
        }
    }

    private function checkStorageHealth()
    {
        $freeSpace = disk_free_space(storage_path());
        $totalSpace = disk_total_space(storage_path());
        $usagePercentage = (($totalSpace - $freeSpace) / $totalSpace) * 100;

        if ($usagePercentage > 90) {
            return ['status' => 'critical', 'message' => 'Storage usage: ' . round($usagePercentage, 1) . '%'];
        } elseif ($usagePercentage > 80) {
            return ['status' => 'warning', 'message' => 'Storage usage: ' . round($usagePercentage, 1) . '%'];
        } else {
            return ['status' => 'healthy', 'message' => 'Storage usage: ' . round($usagePercentage, 1) . '%'];
        }
    }

    private function checkCacheHealth()
    {
        try {
            Cache::put('health_check', 'ok', 10);
            return Cache::get('health_check') === 'ok'
                ? ['status' => 'healthy', 'message' => 'Cache is working properly']
                : ['status' => 'unhealthy', 'message' => 'Cache read/write failed'];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'message' => $e->getMessage()];
        }
    }

    private function checkQueueHealth()
    {
        // Check if queue worker is running by looking for recent jobs
        $recentJobs = DB::table('jobs')
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        return $recentJobs
            ? ['status' => 'healthy', 'message' => 'Queue is processing jobs']
            : ['status' => 'warning', 'message' => 'No recent queue activity'];
    }

    private function getLastCronRun()
    {
        $lastRun = Cache::get('last_cron_run');
        return $lastRun
            ? ['status' => 'healthy', 'message' => 'Last run: ' . $lastRun]
            : ['status' => 'warning', 'message' => 'Cron not running'];
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
