<?php
$user = App\Models\User::where('email', 'admin@gmail.com')->first();
var_dump($user->role);
var_dump($user->role === App\Enums\UserRole::MODERATEUR);
var_dump($user->isModerator());
