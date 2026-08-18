<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user has many projects
     */
    public function test_user_has_many_projects(): void
    {
        $user = User::factory()->create();
        Project::factory(3)->create(['user_id' => $user->id]);

        $this->assertCount(3, $user->projects);
        $this->assertInstanceOf(Project::class, $user->projects->first());
    }

    /**
     * Test user has many skills
     */
    public function test_user_has_many_skills(): void
    {
        $user = User::factory()->create();
        Skill::factory(3)->create(['user_id' => $user->id]);

        $this->assertCount(3, $user->skills);
        $this->assertInstanceOf(Skill::class, $user->skills->first());
    }

    /**
     * Test project belongs to skill
     */
    public function test_project_belongs_to_skill(): void
    {
        $skill = Skill::factory()->create();
        $project = Project::factory()->create(['skill_id' => $skill->id]);

        $this->assertInstanceOf(Skill::class, $project->skill);
        $this->assertEquals($skill->id, $project->skill->id);
    }

    /**
     * Test project belongs to user
     */
    public function test_project_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $project->user);
        $this->assertEquals($user->id, $project->user->id);
    }

    /**
     * Test skill has many projects
     */
    public function test_skill_has_many_projects(): void
    {
        $skill = Skill::factory()->create();
        Project::factory(3)->create(['skill_id' => $skill->id]);

        $this->assertCount(3, $skill->projects);
        $this->assertInstanceOf(Project::class, $skill->projects->first());
    }

    /**
     * Test skill belongs to user
     */
    public function test_skill_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $skill->user);
        $this->assertEquals($user->id, $skill->user->id);
    }

    /**
     * Test cascading deletes - user deletion deletes projects
     */
    public function test_user_deletion_cascades_to_projects(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $projectId = $project->id;
        $user->delete();

        $this->assertDatabaseMissing('projects', ['id' => $projectId]);
    }

    /**
     * Test cascading deletes - user deletion deletes skills
     */
    public function test_user_deletion_cascades_to_skills(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['user_id' => $user->id]);

        $skillId = $skill->id;
        $user->delete();

        $this->assertDatabaseMissing('skills', ['id' => $skillId]);
    }

    /**
     * Test project fillable attributes
     */
    public function test_project_fillable_attributes(): void
    {
        $projectData = [
            'name' => 'Test Project',
            'image' => 'path/to/image.jpg',
            'project_url' => 'https://example.com',
            'skill_id' => 1,
            'user_id' => 1,
        ];

        $project = Project::create($projectData);

        foreach ($projectData as $key => $value) {
            $this->assertEquals($value, $project->{$key});
        }
    }

    /**
     * Test skill fillable attributes
     */
    public function test_skill_fillable_attributes(): void
    {
        $skillData = [
            'name' => 'PHP',
            'image' => 'path/to/image.jpg',
            'user_id' => 1,
        ];

        $skill = Skill::create($skillData);

        foreach ($skillData as $key => $value) {
            $this->assertEquals($value, $skill->{$key});
        }
    }
}
