<?php

namespace App\Http\Controllers;

use App\Repository\Interfaces\ClientRepositoryInterface;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use Inertia\Inertia;
use Inertia\Response;

class ClientController extends Controller
{
    public function __construct(ClientRepositoryInterface $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return Inertia::render('Clients/Index', [
            'clients' => ClientResource::collection($this->clientRepository->paginate(10)),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return Inertia::render('Clients/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        $client = $this->clientRepository->create($request->validated());

        return redirect()->route('clients.index')
            ->with('success', 'Client created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): Response
    {
        $client = $this->clientRepository->find($id);

        if (! $client) {
            abort(404);
        }

        return Inertia::render('Clients/Show', [
            'client' => (new ClientResource($client))->resolve(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): Response
    {
        $client = $this->clientRepository->find($id);

        if (! $client) {
            abort(404);
        }

        return Inertia::render('Clients/Edit', [
            'client' => (new ClientResource($client))->resolve(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, int $id)
    {
        $client = $this->clientRepository->find($id);

        if (! $client) {
            abort(404);
        }

        $client->update($request->validated());

        return redirect()->route('clients.index')
            ->with('success', 'Client updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $client = $this->clientRepository->find($id);

        if (! $client) {
            abort(404);
        }

        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client deleted successfully.');
    }
}
