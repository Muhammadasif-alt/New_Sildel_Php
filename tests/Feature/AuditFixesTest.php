<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Regression tests for the production-readiness audit (Nov 2026).
 */
class AuditFixesTest extends TestCase
{
    public function test_portuguese_home_hero_is_in_portuguese(): void
    {
        $this->get('/pt')
            ->assertOk()
            ->assertSee('BELAS ARTES')
            ->assertSee('PENSAMOS Cortiça Genuína')
            ->assertDontSee('WE THINK Genuine Cork');

        $this->get('/')->assertSee('FINE ARTS')->assertSee('WE THINK Genuine Cork');
    }

    public function test_every_piece_lists_its_size_in_centimetres_and_inches(): void
    {
        foreach (config('treasures.products') as $product) {
            $measures = implode(' ', $product['measures'] ?? []);
            $this->assertStringContainsString(' cm', $measures, $product['slug'].' has no centimetres');
            $this->assertStringContainsString(' in', $measures, $product['slug'].' has no inches');
        }
    }

    public function test_server_error_page_is_branded_and_self_contained(): void
    {
        $html = view('errors.500')->render();

        $this->assertStringContainsString('Something went wrong', $html);
        $this->assertStringContainsString('noindex', $html);
        $this->assertStringNotContainsString('/build/', $html);
    }
}
