<?php

namespace Tests\Feature\Policies;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('policy')]
class CategoryPolicyTest extends TestCase
{
    public function testAdminUserCanManage(): void
    {
        $this->actingAs($this->adminUser)->get(route('categories.manage'))->assertOk();
    }

    public function testGuestCannotManage(): void
    {
        $this->get(route('categories.manage'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotManage(): void
    {
        $this->actingAs($this->normalUser)->get(route('categories.manage'))->assertForbidden();
    }

    public function testAdminUserCanUpdate(): void
    {
        $this->actingAs($this->adminUser)
            ->post(route('categories.update-all'))
            ->assertRedirect(route('categories.manage'));
    }

    public function testGuestCannotUpdate(): void
    {
        $this->post(route('categories.update-all'))->assertRedirect(route('login.show'))->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotUpdate(): void
    {
        $this->actingAs($this->normalUser)->post(route('categories.update-all'))->assertForbidden();
    }

    public function testAdminUserCanView(): void
    {
        $this->actingAs($this->adminUser)
            ->get(route('categories.show', ['category' => $this->categories->get(0),]))
            ->assertOk();
    }

    public function testGuestCannotView(): void
    {
        $this->get(route('categories.show', ['category' => $this->categories->get(0),]))
            ->assertRedirect(route('login.show'))
            ->assertSessionHasNoErrors();
    }

    public function testNormalUserCannotView(): void
    {
        $this->actingAs($this->normalUser)
            ->get(route('categories.show', ['category' => $this->categories->get(0),]))
            ->assertForbidden();
    }
}
