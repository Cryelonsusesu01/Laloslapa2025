<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function templates(Request $request)
    {
        $query = NotificationTemplate::query();

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $templates = $query->latest()->paginate(20);

        return view('admin.notifications.templates', compact('templates'));
    }

    public function editTemplate(NotificationTemplate $template)
    {
        return view('admin.notifications.template-edit', compact('template'));
    }

    public function updateTemplate(Request $request, NotificationTemplate $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'template' => 'required|string',
            'is_active' => 'boolean'
        ]);

        $template->update($validated);

        return redirect()->route('admin.notifications.templates')
            ->with('success', 'Notification template updated successfully.');
    }

    public function history(Request $request)
    {
        $query = Notification::with('user');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Filter by read status
        if ($request->has('read_status') && $request->read_status !== 'all') {
            $query->where('is_read', $request->read_status === 'read');
        }

        $notifications = $query->latest()->paginate(50);

        return view('admin.notifications.history', compact('notifications'));
    }

    public function settings()
    {
        $settings = [
            'email_enabled' => \App\Models\SystemSetting::getValue('notifications.email.enabled', true),
            'sms_enabled' => \App\Models\SystemSetting::getValue('notifications.sms.enabled', false),
            'push_enabled' => \App\Models\SystemSetting::getValue('notifications.push.enabled', true),
            'order_notifications' => \App\Models\SystemSetting::getValue('notifications.types.order', true),
            'payment_notifications' => \App\Models\SystemSetting::getValue('notifications.types.payment', true),
            'shipping_notifications' => \App\Models\SystemSetting::getValue('notifications.types.shipping', true),
            'promotion_notifications' => \App\Models\SystemSetting::getValue('notifications.types.promotion', true),
        ];

        return view('admin.notifications.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'email_enabled' => 'boolean',
            'sms_enabled' => 'boolean',
            'push_enabled' => 'boolean',
            'order_notifications' => 'boolean',
            'payment_notifications' => 'boolean',
            'shipping_notifications' => 'boolean',
            'promotion_notifications' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            \App\Models\SystemSetting::setValue('notifications.' . str_replace('_', '.', $key), $value);
        }

        return redirect()->back()
            ->with('success', 'Notification settings updated successfully.');
    }

    public function sendNotification(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:email,sms,push',
            'target' => 'required|in:all_users,specific_users,sellers,buyers',
            'user_ids' => 'required_if:target,specific_users|array',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'schedule_at' => 'nullable|date|after:now'
        ]);

        $notificationService = app(NotificationService::class);

        // Get target users
        $users = $this->getTargetUsers($validated['target'], $validated['user_ids'] ?? []);

        // Send notifications
        foreach ($users as $user) {
            if ($validated['type'] === 'email') {
                $notificationService->sendEmailNotification($user, $validated['subject'], $validated['message']);
            } elseif ($validated['type'] === 'sms') {
                $notificationService->sendSmsNotification($user, $validated['message']);
            } else {
                $notificationService->sendPushNotification($user, $validated['subject'], $validated['message']);
            }

            // Create notification record
            Notification::create([
                'user_id' => $user->id,
                'type' => 'system',
                'title' => $validated['subject'],
                'message' => $validated['message'],
                'data' => ['manual_send' => true]
            ]);
        }

        return redirect()->back()
            ->with('success', 'Notifications sent successfully to ' . $users->count() . ' users.');
    }

    private function getTargetUsers($target, $userIds = [])
    {
        switch ($target) {
            case 'all_users':
                return User::where('status', 'active')->get();
            case 'sellers':
                return User::where('role', 'seller')->where('status', 'active')->get();
            case 'buyers':
                return User::where('role', 'buyer')->where('status', 'active')->get();
            case 'specific_users':
                return User::whereIn('id', $userIds)->get();
            default:
                return collect();
        }
    }
}
