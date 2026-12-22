<?php

namespace Tests\Feature;

use Tests\TestCase;

class CircleAreaTest extends TestCase
{
    public function test_hitung_luas_dan_keliling_lingkaran(): void
    {
        $response = $this->followingRedirects()->post('/circle-area', ['r' => 7]);
        $response->assertStatus(200);
        $response->assertSee('<strong>153.94</strong>', false);
        $response->assertSee('<strong>43.98</strong>', false);
    }

    public function test_jari_jari_tidak_boleh_nol(): void
    {
        $response = $this->post('/circle-area', ['r' => 0]);
        $response->assertSessionHasErrors(['r'], null, 'circleArea');
    }
}