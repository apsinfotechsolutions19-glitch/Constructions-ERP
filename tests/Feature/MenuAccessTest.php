<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_role_can_open_an_assigned_menu_and_is_denied_an_unassigned_menu(): void
    {
        $siteEngineer = User::where('email', 'engineer@apserp.test')->firstOrFail();

        $this->actingAs($siteEngineer)
            ->get(route('site-engineer.index'))
            ->assertOk();

        $this->get(route('procurement.index'))
            ->assertForbidden()
            ->assertSee('Contact your administrator');
    }

    public function test_removing_a_menu_assignment_immediately_removes_route_access(): void
    {
        $siteEngineer = User::where('email', 'engineer@apserp.test')->firstOrFail();
        $menuItem = MenuItem::where('url', '/site-engineer')->firstOrFail();

        $siteEngineer->role->menuItems()->detach($menuItem);

        $this->actingAs($siteEngineer)
            ->get(route('site-engineer.index'))
            ->assertForbidden()
            ->assertSee('Contact your administrator');
    }

    public function test_login_redirects_to_the_first_menu_available_to_the_role(): void
    {
        $this->post(route('login.authenticate'), [
            'email' => 'customer@apserp.test',
            'password' => 'password',
        ])->assertRedirect('/projects');
    }
}
