<?php

namespace App\Http\Controllers;

use App\Http\Requests\Buckets\StoreBucketRequest;
use App\Http\Requests\Buckets\UpdateBucketRequest;
use App\Http\Requests\Buckets\VerifyBucketDatabaseRequest;
use App\Models\Bucket;
use App\Services\Buckets\BucketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BucketsController extends Controller
{
    public function __construct(
        private readonly BucketService $service
    ) {}

    public function index(): View
    {
        $buckets = $this->service->all();

        return view('buckets.index', compact('buckets'));
    }

    public function create(): View
    {
        $bucket = new Bucket;

        return view('buckets.create', compact('bucket'));
    }

    public function store(StoreBucketRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect('buckets');
    }

    public function edit(int $id): View
    {
        $bucket = $this->service->find($id);

        abort_if($bucket === null, 404);

        return view('buckets.edit', compact('bucket'));
    }

    public function verifydatabase(VerifyBucketDatabaseRequest $request): JsonResponse
    {
        return response()->json(
            $this->service->verifyDatabase($request->validated('database')),
            200
        );
    }

    public function update(int $id, UpdateBucketRequest $request): RedirectResponse
    {
        $bucket = $this->service->find($id);

        abort_if($bucket === null, 404);

        $this->service->update($bucket, $request->validated());

        return redirect('buckets');
    }

    public function destroy(int $id): JsonResponse
    {
        $bucket = $this->service->find($id);

        abort_if($bucket === null, 404);

        $this->service->delete($bucket);

        return response()->json([
            'success' => true,
            'message' => 'Bucket eliminado correctamente.',
        ], 200);
    }

    public function list(): JsonResponse
    {
        $buckets = $this->service->listBasic();

        return response()->json([
            'success' => true,
            'message' => 'Bucket obtenidos correctamente.',
            'data' => json_encode($buckets),
        ], 200);
    }

    public function listmetrics(): JsonResponse
    {
        $buckets = $this->service->listWithMetrics();

        return response()->json([
            'success' => true,
            'message' => 'Bucket obtenidos correctamente.',
            'data' => json_encode($buckets),
        ], 200);
    }
}
