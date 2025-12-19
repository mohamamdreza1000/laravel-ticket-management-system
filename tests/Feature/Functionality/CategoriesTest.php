<?php

namespace Tests\Feature\Functionality;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('functionality')]
class CategoriesTest extends TestCase
{
    public function testUpdateAllCategories(): void
    {
        $randomCategory = $this->categories->get(rand(0, 4));
        $newCategories = ['title_A' => 'واحد پشتیبانی', 'title_B' => 'واحد انفورماتیک', 'title_C' => 'واحد فروش',];
        $newCategories = array_merge(['title_' . $randomCategory->id => 'واحد مدیریت',], $newCategories);

        $this->actingAs($this->adminUser)
            ->post(route('categories.update-all'), $newCategories)
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('categories', count($newCategories));

        foreach ($newCategories as $categoryTitle) {
            $this->assertDatabaseHas('categories', ['title' => $categoryTitle]);
            $this->actingAs($this->adminUser)->get(route('categories.manage'))->assertSee($categoryTitle);
        }
    }
}
