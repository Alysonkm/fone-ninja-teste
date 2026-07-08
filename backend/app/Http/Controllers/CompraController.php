<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompraRequest;
use App\Http\Resources\CompraResource;
use App\Models\Compra;
use App\Services\CompraService;
use Illuminate\Http\JsonResponse;

class CompraController extends Controller
{
    public function __construct(private readonly CompraService $compraService) {}

    public function index()
    {
        $compras = Compra::query()
            ->with('itens.produto:id,nome')
            ->latest()
            ->get();

        return CompraResource::collection($compras);
    }

    public function store(StoreCompraRequest $request): JsonResponse
    {
        $compra = $this->compraService->registrar($request->validated());

        return (new CompraResource($compra))->response()->setStatusCode(201);
    }
}
