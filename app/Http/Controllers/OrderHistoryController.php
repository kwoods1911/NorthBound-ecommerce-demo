<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\AccountService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderHistoryController extends Controller
{
    public function __construct(private readonly AccountService $account)
    {
    }

    public function index(Request $request): Response
    {
        return Inertia::render('account/orders/Index', [
            'orders' => $this->account->orders($request->user()),
        ]);
    }

    public function show(Order $order, Request $request): Response
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return Inertia::render('account/orders/Show', [
            'order' => (new OrderResource($order->load('items')))->resolve(),
        ]);
    }
}
