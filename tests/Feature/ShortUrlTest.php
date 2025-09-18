<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\ShortUrl;

class ShortUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_short_url()
    {
        $response = $this->post('/shorten', [
            'original_url' => 'https://example.com/some-page',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('short_urls', ['original_url' => 'https://example.com/some-page']);
    }

    public function test_redirect_short_url()
    {
        $short = ShortUrl::factory()->create([
            'code' => 'abc123',
            'original_url' => 'https://example.com',
        ]);

        $response = $this->get('/r/abc123');
        $response->assertRedirect('https://example.com');
    }
}
