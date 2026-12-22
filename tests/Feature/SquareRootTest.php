<?php

namespace Tests\Feature;

use Tests\TestCase;

class SquareRootTest extends TestCase
{
    public function test_hitung_akar_kuadrat_valid(): void
    {
        $response = $this->followingRedirects()->post('/square-root', ['x' => 16]);
        $response->assertStatus(200);
        $response->assertSee('<strong>4</strong>', false);
    }

    public function test_akar_kuadrat_menolak_angka_negatif(): void
    {
        $response = $this->post('/square-root', ['x' => -9]);
        $response->assertSessionHasErrors(['x'], null, 'squareRoot');
    }
}