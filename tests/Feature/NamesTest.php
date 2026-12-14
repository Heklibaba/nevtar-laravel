<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NamesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['services.names' => ['client' => 'teszt', 'key' => 'teszt-kulcs', 'origin' => null]]);
        Http::preventStrayRequests();
    }

    public function test_lists_names_and_preserves_search_during_pagination(): void
    {
        Http::fake(['magyarnevek.hu/api/v1/names?*' => Http::response([
            'data' => [['name' => 'Ábel', 'sex' => 1]],
            'nextPageToken' => 'next+page',
        ])]);

        $this->get('/')->assertOk()->assertSee('Ábel');
        $this->get('/?q=%C3%81b&pageToken=cursor')
            ->assertOk()->assertSee('q=%C3%81b&amp;pageToken=next%2Bpage', false);

        Http::assertSent(fn (Request $request) => $request->hasHeader('x-client-id', 'teszt')
            && $request->hasHeader('x-api-key', 'teszt-kulcs')
            && str_contains($request->url(), 'search=%C3%81b')
            && str_contains($request->url(), 'pageToken=cursor'));
    }

    public function test_shows_description_namedays_and_statistics(): void
    {
        Http::fake([
            'magyarnevek.hu/api/v1/names/*' => Http::response(['name' => 'Ábel', 'description' => 'Héber eredetű név.']),
            'magyarnevek.hu/api/v1/namedays/*' => Http::response(['dates' => [['hu' => 'jan. 2.', 'main' => true]]]),
            'magyarnevek.hu/api/v1/stats?*' => Http::response(['data' => [['year' => '2023', 'first' => 312, 'middle' => 88]]]),
        ]);

        $this->get('/nevek/%C3%81bel')->assertOk()
            ->assertSeeInOrder(['Héber eredetű név.', 'jan. 2.', 'Fő névnap', '2023', '312', '88']);
        Http::assertSent(fn (Request $request) => str_contains($request->url(), '/names/%C3%81bel'));
    }

    public function test_empty_search_and_missing_detail_have_distinct_states(): void
    {
        Http::fake([
            'magyarnevek.hu/api/v1/names?*' => Http::response(['data' => []]),
            'magyarnevek.hu/api/v1/names/*' => Http::response([], 404),
        ]);

        $this->get('/?q=Sehol')->assertOk()->assertSee('A keresésre nincs találat.');
        $this->get('/nevek/Sehol')->assertNotFound();
    }

    public function test_invalid_search_does_not_call_api(): void
    {
        Http::fake();
        $this->get('/?q[]=Anna')->assertUnprocessable();
        Http::assertNothingSent();
    }

    public function test_api_rate_limit_has_a_hungarian_error_page(): void
    {
        Http::fake(['magyarnevek.hu/*' => Http::response([], 429)]);
        $this->get('/')->assertServiceUnavailable()->assertSee('túl sok kérést kapott');
    }
}
