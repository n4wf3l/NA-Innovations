<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPostTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_publish_post_without_legacy_subject_and_description()
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        // Même payload que le formulaire Admin/Posts/Create (pas de description, subject vide)
        $response = $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Mon premier article',
            'slug' => 'mon-premier-article',
            'subject' => '',
            'content' => '<p>Contenu de test</p>',
            'excerpt' => '',
            'category' => '',
            'status' => 'published',
            'published_at' => '',
            'meta_title' => '',
            'meta_description' => '',
        ]);

        $response->assertRedirect(route('admin.posts.index'));

        $post = Post::where('slug', 'mon-premier-article')->first();
        $this->assertNotNull($post);
        $this->assertSame('published', $post->status);
        $this->assertNotNull($post->published_at);
    }

    /** @test */
    public function admin_can_update_post_with_empty_subject()
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $post = Post::create([
            'title' => 'Ancien article',
            'subject' => 'Sujet',
            'description' => 'Description',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($admin)->put("/admin/posts/{$post->id}", [
            'title' => 'Ancien article',
            'slug' => $post->slug,
            'subject' => '',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $this->assertNull($post->fresh()->subject);
    }
}
