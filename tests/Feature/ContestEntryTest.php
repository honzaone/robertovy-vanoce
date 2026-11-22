<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;

uses(LazilyRefreshDatabase::class);

function validEntry(array $overrides = []): array
{
    return array_replace([
        'jmeno' => 'Jan Novák',
        'email' => ' Jan@example.com ',
        'heslo' => 'bagry',
        'vyhra' => 'kartacek',
        'potvrzeni_pravidel' => true,
        'souhlas_marketing' => false,
    ], $overrides);
}

test('a valid entry is saved during the contest', function () {
    $this->travelTo(Carbon::parse('2026-12-01 00:00:00', 'Europe/Prague'));

    $this->postJson(route('contest-entries.store'), validEntry())->assertCreated();

    $this->assertDatabaseHas('contest_entries', [
        'name' => 'Jan Novák',
        'email' => 'jan@example.com',
        'prize' => 'kartacek',
        'marketing_consent' => false,
    ]);
});

test('an entry is refused outside the contest window', function (string $time) {
    $this->travelTo(Carbon::parse($time, 'Europe/Prague'));

    $this->postJson(route('contest-entries.store'), validEntry())->assertForbidden();

    $this->assertDatabaseCount('contest_entries', 0);
})->with(['2026-11-30 23:59:59', '2026-12-14 15:00:00']);

test('invalid answers and prize choices are refused', function (array $overrides) {
    $this->travelTo(Carbon::parse('2026-12-02 12:00:00', 'Europe/Prague'));

    $this->postJson(route('contest-entries.store'), validEntry($overrides))->assertUnprocessable();

    $this->assertDatabaseCount('contest_entries', 0);
})->with([
    [['heslo' => 'wrong']],
    [['vyhra' => 'other']],
    [['email' => 'invalid']],
    [['jmeno' => 'Jan']],
    [['potvrzeni_pravidel' => false]],
]);

test('the same email cannot enter twice regardless of case', function () {
    $this->travelTo(Carbon::parse('2026-12-02 12:00:00', 'Europe/Prague'));

    $this->postJson(route('contest-entries.store'), validEntry())->assertCreated();
    $this->postJson(route('contest-entries.store'), validEntry(['email' => 'JAN@example.com']))->assertStatus(409);

    $this->assertDatabaseCount('contest_entries', 1);
});
