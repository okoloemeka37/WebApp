<?php

use App\Models\AgentModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->create(), 'web');
});

test('guests cannot access admin agent management', function () {
    Auth::guard('web')->logout();

    $this->get(route('agents.index'))
        ->assertRedirect('/login');

    $this->post(route('agents.store'), [
        'name' => 'Unauthorized Agent',
        'email' => 'unauthorized@example.com',
        'password' => 'strong-password',
    ])->assertRedirect('/login');

    $this->assertDatabaseMissing('agents', ['email' => 'unauthorized@example.com']);
});

test('web users can sign in and out', function () {
    $user = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('admin-password'),
    ]);
    Auth::guard('web')->logout();

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Welcome back');

    $this->post(route('login.store'), [
        'email' => 'admin@example.com',
        'password' => 'admin-password',
    ])->assertRedirect(route('agents.index'));

    $this->assertAuthenticatedAs($user, 'web');

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest('web');
});

test('admin and agent login pages use their role-specific illustrations', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('leadway-admin.svg');

    $this->get(route('GetAgentLogin'))
        ->assertOk()
        ->assertSee('leadway-support.svg');

    $this->assertFileExists(public_path('leadway-admin.svg'));
    $this->assertFileExists(public_path('leadway-support.svg'));
});

test('admin page displays agent accounts and search results', function () {
    AgentModel::create([
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'password' => Hash::make('password123'),
    ]);

    $this->get(route('agents.index', ['q' => 'Ada']))
        ->assertOk()
        ->assertSee('Ada Lovelace')
        ->assertSee('ada@example.com')
        ->assertSee('1 account in your workspace');
});

test('admin page validates the search query', function () {
    $this->get(route('agents.index', ['q' => ['unexpected']]))
        ->assertRedirect()
        ->assertSessionHasErrors('q');
});

test('admin page handles an agent without a creation timestamp', function () {
    $agent = AgentModel::create([
        'name' => 'Legacy Agent',
        'email' => 'legacy@example.com',
        'password' => 'password123',
    ]);
    DB::table('agents')->where('id', $agent->id)->update(['created_at' => null]);

    $this->get(route('agents.index'))
        ->assertOk()
        ->assertSee('Legacy Agent')
        ->assertSee('N/A');
});

test('admin can create an agent with a hashed password', function () {
    $this->post(route('agents.store'), [
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'password' => 'strong-password',
    ])->assertRedirect(route('agents.index'));

    $agent = AgentModel::where('email', 'grace@example.com')->firstOrFail();

    expect($agent->name)->toBe('Grace Hopper')
        ->and(Hash::check('strong-password', $agent->password))->toBeTrue();
});

test('admin can update an agent without changing its password', function () {
    $agent = AgentModel::create([
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'password' => Hash::make('original-password'),
    ]);
    $originalPassword = $agent->password;

    $this->put(route('agents.update', $agent), [
        'name' => 'Ada Byron',
        'email' => 'ada.byron@example.com',
        'password' => '',
    ])->assertRedirect(route('agents.index'));

    expect($agent->refresh()->name)->toBe('Ada Byron')
        ->and($agent->email)->toBe('ada.byron@example.com')
        ->and($agent->password)->toBe($originalPassword);
});

test('admin can delete an agent', function () {
    $agent = AgentModel::create([
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'password' => Hash::make('password123'),
    ]);

    $this->delete(route('agents.destroy', $agent))
        ->assertRedirect(route('agents.index'));

    $this->assertDatabaseMissing('agents', ['id' => $agent->id]);
});
