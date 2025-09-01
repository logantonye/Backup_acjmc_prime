<?php

namespace App\Concerns\Concerns;

trait Notification
{
    private bool $notificationChoked = false;

    protected function message(string $message, string $name, string $avatar, string $title = '')
    {
        $this->prepareNotification([
            'message' => $message,
            'variant' => 'message',
            'title' => $title,
            'sender' => [
                'name' => $name,
                'avatar' => $avatar,
            ],
        ]);
    }

    protected function info(string $message, string $title = '')
    {
        $this->prepareNotification([
            'message' => $message,
            'variant' => 'info',
            'title' => $title,
        ]);
    }

    protected function success(string $message, string $title = '')
    {
        $this->prepareNotification([
            'message' => $message,
            'variant' => 'success',
            'title' => $title,
        ]);
    }

    protected function warning(string $message, string $title = '')
    {
        $this->prepareNotification([
            'message' => $message,
            'variant' => 'warning',
            'title' => $title,
        ]);
    }

    protected function danger(string $message, string $title = '')
    {
        $this->prepareNotification([
            'message' => $message,
            'variant' => 'danger',
            'title' => $title,
        ]);
    }

    protected function choke()
    {
        $this->notificationChoked = true;
        return $this;
    }

    private function prepareNotification(array $data)
    {
        $data = array_merge([
            'message' => '',
            'variant' => 'info',
            'title' => '',
            'sender' => [
                'name' => '',
                'avatar' => '',
            ],
        ], $data);
        (class_exists(\Livewire\Component::class)
            && $this instanceof \Livewire\Component
            && !$this->notificationChoked)
            ? $this->dispatch('notify', $data)
            : session()->put('binkap.notification', $data);
    }
}
