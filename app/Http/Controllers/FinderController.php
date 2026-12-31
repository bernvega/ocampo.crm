<?php

namespace App\Http\Controllers;

use App\Http\Requests\Finder\FindClientRequest;
use App\Services\Finder\FinderService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class FinderController extends Controller
{
    public function __construct(private readonly FinderService $service) {}

    public function index(): View
    {
        return view('finder.index');
    }

    public function find(FindClientRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $results = $this->service->findInBucket(
            $validated['bucket'],
            $validated
        );

        $values = view('finder.results', compact('results'))->render();

        return response()->json([
            'success' => true,
            'message' => 'Clientes obtenidos correctamente.',
            'status' => 'OK',
            'empty' => $results->isEmpty(),
            'data' => $values,
        ], 200);
    }
}
