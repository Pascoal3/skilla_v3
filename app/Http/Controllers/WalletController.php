<?php

namespace App\Http\Controllers;

use App\Services\WalletService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function balance(WalletService $walletService)
    {
        $perfil = auth()->user()->perfil;
        $carteira = $walletService->getOrCreateWallet($perfil);
        
        return response()->json([
            'saldo' => $carteira->saldo,
            'moeda' => $carteira->moeda,
        ]);
    }

    public function deposit(Request $request, WalletService $walletService)
    {
        $request->validate([
            'valor' => 'required|numeric|min:1',
            'metodo' => 'required|string',
        ]);

        $perfil = auth()->user()->perfil;
        $carteira = $walletService->getOrCreateWallet($perfil);
        
        // Processar depósito (implementar lógica de pagamento)
        $carteira->saldo += $request->valor;
        $carteira->save();

        return response()->json([
            'message' => 'Depósito realizado com sucesso',
            'saldo' => $carteira->saldo,
        ]);
    }
}