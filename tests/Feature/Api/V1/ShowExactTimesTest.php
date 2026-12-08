<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->user = User::factory()->create();
    Sanctum::actingAs($this->user);
});

test('relative times are the default', function () {
    $this->getJson(route('api.v1.user'))
        ->assertOk()
        ->assertJsonPath('data.show_exact_times', false);
});

test('a user can switch to exact times and back', function () {
    $this->patchJson(route('api.v1.profile.update'), ['show_exact_times' => true])
        ->assertOk()
        ->assertJsonPath('data.show_exact_times', true);

    expect($this->user->fresh()->show_exact_times)->toBeTrue();

    $this->getJson(route('api.v1.user'))->assertJsonPath('data.show_exact_times', true);

    $this->patchJson(route('api.v1.profile.update'), ['show_exact_times' => false])
        ->assertOk()
        ->assertJsonPath('data.show_exact_times', false);
});

test('the preference survives an edit that does not mention it', function () {
    $this->user->update(['show_exact_times' => true]);

    $this->patchJson(route('api.v1.profile.update'), ['bio' => 'Hello'])->assertOk();

    expect($this->user->fresh()->show_exact_times)->toBeTrue();
});

test('the preference must be a boolean', function () {
    $this->patchJson(route('api.v1.profile.update'), ['show_exact_times' => 'sometimes'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('show_exact_times');
});

test('nobody else can see the preference', function () {
    $other = User::factory()->create(['show_exact_times' => true]);

    $this->getJson(route('api.v1.users.show', $other))
        ->assertOk()
        ->assertJsonMissingPath('data.show_exact_times');
});
