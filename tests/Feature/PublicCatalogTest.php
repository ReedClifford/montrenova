<?php

namespace Tests\Feature;

use App\Models\CatalogWatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_visits_refresh_the_results_and_can_reset_to_all(): void
    {
        $watch = CatalogWatch::create(['model_name' => 'Diver', 'category' => 'Sport & Dive']);
        CatalogWatch::create(['model_name' => 'Dress watch', 'category' => 'Dress']);
        CatalogWatch::create(['model_name' => 'Hidden diver', 'category' => 'Sport & Dive', 'is_visible' => false]);

        $this->get(route('public.catalog', ['category' => 'Sport & Dive']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->where('activeCategory', 'Sport & Dive')
                ->has('watches', 1)
                ->where('watches.0.id', $watch->id)
                ->where('totalCatalogWatches', 2));

        $this->get(route('public.catalog'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('activeCategory', 'all')->has('watches', 2));
    }

    public function test_invalid_category_query_falls_back_to_all(): void
    {
        CatalogWatch::create(['model_name' => 'Diver', 'category' => 'Sport']);

        $this->get('/catalog?category%5B%5D=Sport')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('activeCategory', 'all')->has('watches', 1));
    }
}
