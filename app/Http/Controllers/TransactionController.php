<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Jobs\WatchTheBalance;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        $transactions = $request->user()
            ->transactions()
            ->paginate(10);

        return response()->json([
            'status'  => true,
            'message' => 'This is all transactions',
            'data'    => $transactions
        ], 200);
    }


    public function deposit(TransactionRequest $request)
    {

        $user = $request->user();

        $user->wallet_balance += $request->amount;
        $user->save();

        Transaction::create([
            'user_id' => $user->id,
            'type'    => 'deposit',
            'amount'  => $request->amount,
        ]);

        return response()->json([
            'message' => 'Deposit successful',
            'wallet_balance' => $user->wallet_balance,
        ], 201);
    }


    public function withdraw(TransactionRequest $request)
    {

        $user = $request->user();

        if ($user->wallet_balance < $request->amount) {
            return response()->json([
                'message' => ' wallet_balance Not enfough',
                'wallet_balance' => $user->wallet_balance,
            ], 400);
        }

        $user->wallet_balance -= $request->amount;
        $user->save();

        if($user->wallet_balance < 500){
            WatchTheBalance::dispatch($user->id);
        }

        Transaction::create([
            'user_id' => $user->id,
            'type'    => 'withdraw',
            'amount'  => $request->amount,
        ]);

        return response()->json([
            'message' => 'Withdraw successful',
            'wallet_balance' => $user->wallet_balance,
        ], 201);
    }
}
