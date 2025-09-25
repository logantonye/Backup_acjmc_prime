<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('messages.{profileType}.{profileId}', function ($user, $profileType, $profileId) {
    // Allow access if the user is the owner of this profile
    return $user->profileable_type === $profileType && (string) $user->profileable_id === (string) $profileId;
});
