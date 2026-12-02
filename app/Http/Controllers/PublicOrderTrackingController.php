<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublicOrderTrackingController extends Controller
{
    /**
     * Public Customer Order Tracking Screen (Activity 12 integrated with Activity 15 live data).
     */
    public function index(Request $request)
    {
        $searched = $request->hasAny(['invoice_number', 'customer_number']);
        [$order, $notFoundMessage] = $searched ? $this->lookup($request) : [null, null];

        $stages = [
            [
                'key'         => 'Ordered',
                'title'       => 'Ordered',
                'description' => 'Order registered at counter and queued in KOPION.',
            ],
            [
                'key'         => 'In process',
                'title'       => 'In process',
                'description' => 'Supplies & print jobs are being prepared by Inventory/Production.',
            ],
            [
                'key'         => 'In route',
                'title'       => 'In route',
                'description' => 'Order packed and ready for campus delivery / counter pickup.',
            ],
            [
                'key'         => 'Delivered',
                'title'       => 'Delivered',
                'description' => 'Order successfully delivered to the customer.',
            ],
        ];

        $stageIndexMap = [
            'Ordered'    => 0,
            'In process' => 1,
            'In route'   => 2,
            'Delivered'  => 3,
        ];

        $currentStageIndex = $stageIndexMap[$order?->status] ?? -1;

        return view($request->routeIs('home') ? 'welcome' : 'public.track', [
            'order'             => $order,
            'searched'          => $searched,
            'notFoundMessage'   => $notFoundMessage,
            'invoiceNumber'     => is_string($request->input('invoice_number')) ? $request->input('invoice_number') : '',
            'customerNumber'    => is_string($request->input('customer_number')) ? $request->input('customer_number') : '',
            'stages'            => $stages,
            'currentStageIndex' => $currentStageIndex,
        ]);
    }
    public function track(Request $request)
    {
        [$order, $message, $status] = $this->lookup($request);

        return $order
            ? response()->json($order->only(['invoice_number', 'status']))
            : response()->json(['message' => $message], $status);
    }

    private function lookup(Request $request): array
    {
        $validator = Validator::make($request->only(['invoice_number', 'customer_number']), [
            'invoice_number' => ['required_without:customer_number', 'nullable', 'string', 'max:255'],
            'customer_number' => ['required_without:invoice_number', 'nullable', 'string', 'max:50'],
        ], [
            'required_without' => 'Enter an invoice number, a customer number, or both.',
        ]);

        if ($validator->fails()) {
            return [null, $validator->errors()->first(), 422];
        }

        $invoice = $validator->validated()['invoice_number'] ?? null;
        $customer = $validator->validated()['customer_number'] ?? null;
        $order = Order::query()
            ->with('branch')
            ->when($invoice !== null, fn ($query) => $query->where('invoice_number', $invoice))
            ->when($customer !== null, fn ($query) => $query->where('customer_number', $customer))
            ->latest('ordered_at')
            ->latest('id')
            ->first();

        if (! $order && $invoice !== null && $customer !== null) {
            $legacyCustomerId = filter_var($customer, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            if ($legacyCustomerId !== false) {
                $order = Order::with('branch')
                    ->whereNull('customer_number')
                    ->where('user_id', $legacyCustomerId)
                    ->where(function ($query) use ($invoice) {
                        $query->where('invoice_number', $invoice);
                        $legacyOrderId = filter_var($invoice, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

                        if ($legacyOrderId !== false) {
                            $query->orWhere(fn ($legacy) => $legacy->whereNull('invoice_number')->whereKey($legacyOrderId));
                        }
                    })
                    ->first();
            }
        }

        $message = match (true) {
            $invoice !== null && $customer !== null => 'No active order matches that customer and invoice combination.',
            $invoice !== null => 'No active order matches that invoice number.',
            default => 'No active order matches that customer number.',
        };

        return [$order, $message, 404];
    }
}
