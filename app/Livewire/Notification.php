<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class Notification extends Component
{
    public $notifications;

    public $filter = "All";

    public function render()
    {
        $filtered_notifications = [];
        if ($this->filter === "All") {
            $filtered_notifications = $this->notifications;
        }
        if ($this->filter === "Unread") {
            $filtered_notifications = $this->notifications->where('seen', false);
            $user = User::find(auth()->id());
            foreach ($user->notifications()->where('seen', false)->get() as $notification) {
                $notification->seen = true;
                $notification->save();
            }
        }
        if ($this->filter === "Read") {
            $filtered_notifications = $this->notifications->where('seen', true);
        }
        return view('livewire.notification', compact('filtered_notifications'));
    }

    public function mount($notifications)
    {
        $this->notifications = $notifications;
    }

    public function changeFilter($value)
    {
        $this->filter = $value;
    }
}
