<?php

declare(strict_types=1);

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Hash;

test('user attributes are cast', function () {
    $user = User::factory()->make(['password' => 'secret']);

    expect($user->email_verified_at)->toBeInstanceOf(CarbonInterface::class)
        ->and(Hash::check('secret', $user->password))->toBeTrue();
});
