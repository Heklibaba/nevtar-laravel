<?php

namespace App\Http\Controllers;

use App\Services\NamesApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NameController extends Controller
{
    public function index(Request $request, NamesApi $api)
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:80', "regex:/^[\\p{L}\\p{M} '\x{2019}-]+$/u"],
            'pageToken' => ['nullable', 'string', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return response()->view('names.index', [
                'query' => '', 'names' => [], 'next' => null, 'pageToken' => null,
                'inputError' => 'Adjon meg egy legfeljebb 80 karakteres nevet.',
            ], 422);
        }

        $input = $validator->validated();
        $query = trim($input['q'] ?? '');
        $pageToken = $input['pageToken'] ?? null;
        $parameters = ['fields' => 'sex', 'limit' => 20];
        if ($query !== '') {
            $parameters['search'] = $query;
        }
        if ($pageToken !== null) {
            $parameters['pageToken'] = $pageToken;
        }

        $results = $api->get('names', $parameters);

        return view('names.index', [
            'query' => $query, 'pageToken' => $pageToken,
            'names' => $results['data'] ?? [], 'next' => $results['nextPageToken'] ?? null,
        ]);
    }

    public function show(string $name, NamesApi $api)
    {
        $encoded = rawurlencode($name);
        $record = $api->get('names/'.$encoded, ['fields' => '*'], allowMissing: true);
        abort_if($record === null || empty($record['name']), 404);

        $canonical = $record['name'];
        $days = $api->get('namedays/'.rawurlencode($canonical), allowMissing: true);
        $stats = $api->get('stats', ['name' => $canonical, 'limit' => 20], allowMissing: true);

        return view('names.show', [
            'record' => $record,
            'days' => collect($days['dates'] ?? [])->sortByDesc('main'),
            'stats' => collect($stats['data'] ?? [])->sortByDesc('year'),
        ]);
    }
}
