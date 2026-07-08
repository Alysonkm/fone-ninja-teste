<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendaRequest;
use App\Http\Resources\VendaResource;
use App\Models\Venda;
use App\Services\VendaService;
use Illuminate\Http\JsonResponse;

class VendaController extends Controller
{
    public function __construct(private readonly VendaService $vendaService) {}

    public function index()
    {
        $vendas = Venda::query()
            ->with('itens.produto:id,nome')
            ->latest()
            ->get();

        return VendaResource::collection($vendas);
    }

    public function store(StoreVendaRequest $request): JsonResponse
    {
        $venda = $this->vendaService->registrar($request->validated());

        return (new VendaResource($venda))->response()->setStatusCode(201);
    }

    public function cancelar(Venda $venda): JsonResponse
    {
        if ($venda->status === 'cancelada') {
            return response()->json(['message' => 'Venda ja esta cancelada.'], 422);
        }

        $venda = $this->vendaService->cancelar($venda);

        return (new VendaResource($venda))->response();
    }
}
