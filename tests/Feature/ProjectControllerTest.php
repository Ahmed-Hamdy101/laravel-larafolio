<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;
    protected Skill $skill;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->user = User::factory()->create();
        $this->skill = Skill::factory()->create(['user_id' => $this->user->id]);
    }

    /**
     * Test user can view all projects
     */
    public function test_user_can_view_projects_index(): void
    {
        $projects = Project::factory(3)->create([
            'user_id' => $this->user->id,
            'skill_id' => $this->skill->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('project.index'));

        $response->assertStatus(200);
        $response->assertViewHas('projects');
        
        foreach ($projects as $project) {
            $response->assertSee($project->name);
        }
    }

    /**
     * Test user can view create project form
     */
    public function test_user_can_view_create_project_form(): void
    {
        $response = $this->actingAs($this->user)->get(route('project.create'));

        $response->assertStatus(200);
        $response->assertViewHas('skills');
    }

    /**
     * Test authenticated user can create project
     */
    public function test_authenticated_user_can_create_project(): void
    {
        $image = UploadedFile::fake()->image('project.jpg');
        
        $projectData = [
            'name' => $this->faker->words(3, true),
            'project_url' => $this->faker->url(),
            'image' => $image,
            'skill_id' => $this->skill->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('project.store'), $projectData);

        $response->assertRedirect(route('project.index'));
        $this->assertDatabaseHas('projects', [
            'name' => $projectData['name'],
            'project_url' => $projectData['project_url'],
            'skill_id' => $this->skill->id,
            'user_id' => $this->user->id,
        ]);
    }

    /**
     * Test unauthenticated user cannot create project
     */
    public function test_unauthenticated_user_cannot_create_project(): void
    {
        $image = UploadedFile::fake()->image('project.jpg');
        
        $projectData = [
            'name' => $this->faker->words(3, true),
            'project_url' => $this->faker->url(),
            'image' => $image,
            'skill_id' => $this->skill->id,
        ];

        $response = $this->post(route('project.store'), $projectData);

        $response->assertRedirect(route('login'));
    }

    /**
     * Test project validation - name required
     */
    public function test_project_name_is_required(): void
    {
        $image = UploadedFile::fake()->image('project.jpg');
        
        $projectData = [
            'project_url' => $this->faker->url(),
            'image' => $image,
            'skill_id' => $this->skill->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('project.store'), $projectData);

        $response->assertSessionHasErrors(['name']);
    }

    /**
     * Test project validation - invalid URL
     */
    public function test_project_url_must_be_valid(): void
    {
        $image = UploadedFile::fake()->image('project.jpg');
        
        $projectData = [
            'name' => $this->faker->words(3, true),
            'project_url' => 'not-a-url',
            'image' => $image,
            'skill_id' => $this->skill->id,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('project.store'), $projectData);

        $response->assertSessionHasErrors(['project_url']);
    }

    /**
     * Test user can view specific project
     */
    public function test_user_can_view_specific_project(): void
    {
        $project = Project::factory()->create([
            'user_id' => $this->user->id,
            'skill_id' => $this->skill->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('project.show', ['projects' => $project->id]));

        $response->assertStatus(200);
        $response->assertViewHas('projectSingle');
    }

    /**
     * Test user can view edit form
     */
    public function test_user_can_view_edit_project_form(): void
    {
        $project = Project::factory()->create([
            'user_id' => $this->user->id,
            'skill_id' => $this->skill->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('project.edit', $project));

        $response->assertStatus(200);
        $response->assertViewHas('project', $project);
    }

    /**
     * Test user can update own project
     */
    public function test_user_can_update_own_project(): void
    {
        $project = Project::factory()->create([
            'user_id' => $this->user->id,
            'skill_id' => $this->skill->id,
        ]);

        $updatedData = [
            'name' => 'Updated Project Name',
            'project_url' => 'https://updated-url.com',
            'skill_id' => $this->skill->id,
        ];

        $response = $this->actingAs($this->user)
            ->patch(route('project.update', $project), $updatedData);

        $response->assertRedirect(route('project.index'));
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Updated Project Name',
            'project_url' => 'https://updated-url.com',
        ]);
    }

    /**
     * Test user cannot update another user's project
     */
    public function test_user_cannot_update_another_user_project(): void
    {
        $otherUser = User::factory()->create();
        $project = Project::factory()->create([
            'user_id' => $otherUser->id,
            'skill_id' => $this->skill->id,
        ]);

        $updatedData = [
            'name' => 'Malicious Update',
            'project_url' => 'https://malicious.com',
            'skill_id' => $this->skill->id,
        ];

        $response = $this->actingAs($this->user)
            ->patch(route('project.update', $project), $updatedData);

        $response->assertForbidden();
    }

    /**
     * Test user can delete own project
     */
    public function test_user_can_delete_own_project(): void
    {
        $project = Project::factory()->create([
            'user_id' => $this->user->id,
            'skill_id' => $this->skill->id,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('project.destroy', $project));

        $response->assertRedirect(route('project.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    /**
     * Test user cannot delete another user's project
     */
    public function test_user_cannot_delete_another_user_project(): void
    {
        $otherUser = User::factory()->create();
        $project = Project::factory()->create([
            'user_id' => $otherUser->id,
            'skill_id' => $this->skill->id,
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('project.destroy', $project));

        $response->assertForbidden();
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
    }

    /**
     * Test project image is deleted when project is deleted
     */
    public function test_project_image_deleted_when_project_deleted(): void
    {
        $image = UploadedFile::fake()->image('project.jpg');
        
        $projectData = [
            'name' => $this->faker->words(3, true),
            'project_url' => $this->faker->url(),
            'image' => $image,
            'skill_id' => $this->skill->id,
        ];

        $this->actingAs($this->user)->post(route('project.store'), $projectData);

        $project = Project::first();
        $imagePath = $project->image;

        Storage::disk('public')->assertExists($imagePath);

        $this->actingAs($this->user)->delete(route('project.destroy', $project));

        Storage::disk('public')->assertMissing($imagePath);
    }
}
