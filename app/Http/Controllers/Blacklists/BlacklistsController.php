<?php

namespace App\Http\Controllers\Blacklists;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blacklists\StoreBlacklistRequest;
use App\Http\Requests\Blacklists\UpdateBlacklistRequest;
use App\Models\Blacklist;
use App\Services\Blacklists\BlacklistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlacklistsController extends Controller
{
    public function __construct(private readonly BlacklistService $service) {}

    public function index(): View
    {
        $blacklists = $this->service->all();

        return view('blacklists.index', compact('blacklists'));
    }

    public function create(): View
    {
        $blacklist = new Blacklist;

        return view('blacklists.create', compact('blacklist'));
    }

    public function store(StoreBlacklistRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), (int) auth()->id());

        return redirect('blacklist');
    }

    public function edit(int $blacklist): View
    {
        $blacklistModel = $this->service->findWithCreator($blacklist);
        abort_if($blacklistModel === null, 404);

        return view('blacklists.actions', ['blacklist' => $blacklistModel]);
    }

    public function show(int $blacklist): View
    {
        return $this->edit($blacklist);
    }

    public function update(int $blacklist, UpdateBlacklistRequest $request): RedirectResponse
    {
        $record = $this->service->find($blacklist);
        abort_if($record === null, 404);

        $this->service->update($record, $request->validated());

        return redirect('blacklist');
    }

    public function destroy(int $blacklist)
    {
        $record = $this->service->find($blacklist);
        abort_if($record === null, 404);

        $this->service->delete($record);

        return response()->json([
            'success' => true,
            'message' => 'Registro de blacklist eliminado correctamente.',
        ], 200);
    }
}
