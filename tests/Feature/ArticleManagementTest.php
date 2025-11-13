<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_writer_can_create_article_with_tags_and_image(): void
    {
        Storage::fake('public');

        $writer   = User::factory()->create(['is_writer' => true]);
        $category = Category::factory()->create();
        $tags     = Tag::factory()->count(2)->create();

        $response = $this->actingAs($writer)
            ->post(route('articles.store'), [
                'title'       => 'Nuovo articolo',
                'subtitle'    => 'Sottotitolo',
                'body'        => 'Corpo dell\'articolo',
                'category_id' => $category->id,
                'tags'        => $tags->pluck('id')->all(),
                'image'       => UploadedFile::fake()->image('cover.jpg'),
            ]);

        $response->assertRedirect(route('writer.dashboard'));

        $this->assertDatabaseHas('posts', [
            'title'       => 'Nuovo articolo',
            'category_id' => $category->id,
            'is_accepted' => null,
        ]);

        $post = Post::where('title', 'Nuovo articolo')->first();
        $this->assertNotNull($post);
        $this->assertCount(2, $post->tags);
        Storage::disk('public')->assertExists($post->image);
    }

    public function test_non_writer_cannot_access_article_creation(): void
    {
        $user = User::factory()->create(['is_writer' => false, 'is_admin' => false]);

        $this->actingAs($user)
            ->get(route('articles.create'))
            ->assertForbidden();
    }

    public function test_revisor_can_accept_article(): void
    {
        $writer  = User::factory()->create(['is_writer' => true]);
        $revisor = User::factory()->create(['is_revisor' => true]);
        $category = Category::factory()->create();

        $post = Post::factory()->create([
            'user_id'     => $writer->id,
            'category_id' => $category->id,
            'is_accepted' => null,
        ]);

        $this->actingAs($revisor)
            ->patch(route('revisor.articles.accept', $post))
            ->assertRedirect();

        $this->assertTrue($post->fresh()->is_accepted);
        $this->assertEquals($revisor->id, $post->fresh()->reviewed_by);
    }
}
