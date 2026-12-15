<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an authenticated user can add a team and see it in the teams list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('teams.store'), ['team_name' => 'FC Utrecht'])
        ->assertRedirect(route('teams.index'));

    $this->assertDatabaseHas('teams', [
        'name' => 'FC Utrecht',
        'team_points' => 0,
        'user_id' => $user->id,
    ]);

    $this->get(route('teams.index'))
        ->assertOk()
        ->assertSeeText('FC Utrecht');
});

test('a guest cannot add a team', function () {
    $this->post(route('teams.store'), ['team_name' => 'FC Utrecht'])
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('teams', 0);
});

test('a team cannot be added without a name', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('teams.store'))
        ->assertSessionHasErrors(['team_name']);

    $this->assertDatabaseCount('teams', 0);
});

test('a user cannot add more than one team', function () {
    $user = User::factory()->create();
    $user->team()->create(['name' => 'FC Utrecht']);

    $this->actingAs($user)
        ->from(route('teams.create'))
        ->post(route('teams.store'), ['team_name' => 'Ajax'])
        ->assertRedirect(route('teams.create'))
        ->assertSessionHasErrors('team_name');

    $this->assertDatabaseCount('teams', 1);
    $this->assertDatabaseHas('teams', ['name' => 'FC Utrecht']);
    $this->assertDatabaseMissing('teams', ['name' => 'Ajax']);
});
