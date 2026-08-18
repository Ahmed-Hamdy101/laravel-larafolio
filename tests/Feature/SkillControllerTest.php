<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SkillControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->user = User::factory()->create();
    }

    /**
     * Test user can view all skills
     */
    public function test_user_can_view_skills_index(): void
    {
        $skills = Skill::factory(3)->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('skills.index'));

        $response->assertStatus(200);
        $response->assertViewHas('skills');
        
        foreach ($skills as $skill) {
            $response->assertSee($skill->name);
        }
    }

    /**
     * Test skills are paginated
     */
    public function test_skills_are_paginated(): void
    {
        Skill::factory(15)->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('skills.index'));

        $response->assertStatus(200);
        $this->assertInstanceOf(\Illuminate\Pagination\Paginator::class, $response->viewData('skills'));
    }

    /**
     * Test user can view create skill form
     */
    public function test_user_can_view_create_skill_form(): void
    {
        $response = $this->actingAs($this->user)->get(route('skills.create'));

        $response->assertStatus(200);
    }

    /**
     * Test authenticated user can create skill
     */
    public function test_authenticated_user_can_create_skill(): void
    {
        $image = UploadedFile::fake()->image('skill.jpg');
        
        $skillData = [
            'name' => 'Laravel',
            'image' => $image,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('skills.store'), $skillData);

        $response->assertRedirect(route('skills.index'));
        $this->assertDatabaseHas('skills', [
            'name' => 'Laravel',
            'user_id' => $this->user->id,
        ]);
    }

    /**
     * Test unauthenticated user cannot create skill
     */
    public function test_unauthenticated_user_cannot_create_skill(): void
    {
        $image = UploadedFile::fake()->image('skill.jpg');
        
        $skillData = [
            'name' => 'Laravel',
            'image' => $image,
        ];

        $response = $this->post(route('skills.store'), $skillData);

        $response->assertRedirect(route('login'));
    }

    /**
     * Test skill name is required
     */
    public function test_skill_name_is_required(): void
    {
        $image = UploadedFile::fake()->image('skill.jpg');
        
        $skillData = [
            'image' => $image,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('skills.store'), $skillData);

        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Test skill image is required
     */
    public function test_skill_image_is_required(): void
    {
        $skillData = [
            'name' => 'Laravel',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('skills.store'), $skillData);

        $response->assertSessionHasErrors(['image']);
    }

    /**
     * Test skill name must be unique
     */
    public function test_skill_name_must_be_unique(): void
    {
        Skill::factory()->create(['name' => 'Laravel', 'user_id' => $this->user->id]);

        $image = UploadedFile::fake()->image('skill.jpg');
        
        $skillData = [
            'name' => 'Laravel',
            'image' => $image,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('skills.store'), $skillData);

        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Test user can view specific skill
     */
    public function test_user_can_view_specific_skill(): void
    {
        $skill = Skill::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('skills.show', $skill));

        $response->assertStatus(200);
        $response->assertViewHas('findSkills');
    }

    /**
     * Test user can view edit form
     */
    public function test_user_can_view_edit_skill_form(): void
    {
        $skill = Skill::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('skills.edit', $skill));

        $response->assertStatus(200);
        $response->assertViewHas('skill', $skill);
    }

    /**
     * Test user can update own skill
     */
    public function test_user_can_update_own_skill(): void
    {
        $skill = Skill::factory()->create(['user_id' => $this->user->id]);

        $updatedData = [
            'name' => 'Updated Laravel Skill',
            'image' => UploadedFile::fake()->image('updated_skill.jpg'),
        ];

        $response = $this->actingAs($this->user)
            ->patch(route('skills.update', $skill), $updatedData);

        $response->assertRedirect(route('skills.index'));
        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'name' => 'Updated Laravel Skill',
        ]);
    }

    /**
     * Test user cannot update another user's skill
     */
    public function test_user_cannot_update_another_user_skill(): void
    {
        $otherUser = User::factory()->create();
        $skill = Skill::factory()->create(['user_id' => $otherUser->id]);

        $updatedData = [
            'name' => 'Malicious Update',
            'image' => UploadedFile::fake()->image('updated_skill.jpg'),
        ];

        $response = $this->actingAs($this->user)
            ->patch(route('skills.update', $skill), $updatedData);

        $response->assertForbidden();
    }

    /**
     * Test user can delete own skill
     */
    public function test_user_can_delete_own_skill(): void
    {
        $skill = Skill::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)
            ->delete(route('skills.destroy', $skill));

        $response->assertRedirect(route('skills.index'));
        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    /**
     * Test user cannot delete another user's skill
     */
    public function test_user_cannot_delete_another_user_skill(): void
    {
        $otherUser = User::factory()->create();
        $skill = Skill::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)
            ->delete(route('skills.destroy', $skill));

        $response->assertForbidden();
        $this->assertDatabaseHas('skills', ['id' => $skill->id]);
    }

    /**
     * Test skill image is deleted when skill is deleted
     */
    public function test_skill_image_deleted_when_skill_deleted(): void
    {
        $image = UploadedFile::fake()->image('skill.jpg');
        
        $skillData = [
            'name' => 'Laravel',
            'image' => $image,
        ];

        $this->actingAs($this->user)->post(route('skills.store'), $skillData);

        $skill = Skill::first();
        $imagePath = $skill->image;

        Storage::disk('public')->assertExists($imagePath);

        $this->actingAs($this->user)->delete(route('skills.destroy', $skill));

        Storage::disk('public')->assertMissing($imagePath);
    }
}
