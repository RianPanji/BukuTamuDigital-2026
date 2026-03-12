<?php

namespace App\Notifications;

use App\Models\Visit;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewVisitSubmitted extends Notification
{
    use Queueable;

    public function __construct(public Visit $visit)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Pengajuan baru',
            'code'  => $this->visit->code,
            'name'  => $this->visit->guest_name,

            // INI PENTING: dipakai route open() untuk redirect
            'url'   => route('admin.submissions.show', $this->visit->id),

            // Optional
            'created_at' => now()->toISOString(),
        ];
    }
}
