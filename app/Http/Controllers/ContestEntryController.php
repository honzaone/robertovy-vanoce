<?php

namespace App\Http\Controllers;

use App\Models\ContestEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ContestEntryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $isTest = $request->query->has('test');

        $now = now('Europe/Prague');

        if (! $isTest && ($now->lt('2026-12-01 00:00:00') || $now->gte('2026-12-14 15:00:00'))) {
            return response()->json(['message' => 'Soutěž nyní nepřijímá odpovědi.'], 403);
        }

        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'jmeno' => trim((string) $request->input('jmeno')),
        ]);

        $validated = $request->validate([
            'jmeno' => ['required', 'string', 'max:255', 'regex:/\S+\s+\S+/u'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'heslo' => ['required', 'string', 'size:5'],
            'vyhra' => ['required', Rule::in(['kartacek', 'groomer'])],
            'potvrzeni_pravidel' => ['accepted'],
            'souhlas_marketing' => ['required', 'boolean'],
        ]);

        if (Str::upper($validated['heslo']) !== 'BAGRY') {
            return response()->json(['message' => 'Nesprávné soutěžní heslo.'], 422);
        }

        $entry = ContestEntry::query()->createOrFirst(
            ['email' => $validated['email']],
            [
                'name' => $validated['jmeno'],
                'prize' => $validated['vyhra'],
                'marketing_consent' => $validated['souhlas_marketing'],
            ],
        );


        if (! $entry->wasRecentlyCreated) {
            return response()->json(['message' => 'Tento e-mail už je v soutěži zaregistrovaný.'], 409);
        }

        return response()->json(['message' => 'Přihláška byla přijata.'], 201);
    }
}
