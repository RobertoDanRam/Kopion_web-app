<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PublicOrderTrackingController extends Controller
{
    /**
     * Public Customer Order Tracking Screen (Activity 12 integrated with Activity 15 live data).
     */
    public function index(Request $request)
    {
        $invoiceNumber = trim((string) $request->input('invoice_number', ''));
        $customerNumber = trim((string) $request->input('customer_number', ''));

        $order = null;
        $searched = false;
        $notFoundMessage = null;

        if ($invoiceNumber !== '' || $customerNumber !== '') {
            $searched = true;

            $query = Order::query();

            if (method_exists(Order::class, 'branch')) {
                $query->with('branch');
            }

            if ($invoiceNumber !== '') {
                $query->where('invoice_number', $invoiceNumber);
            }

            if ($customerNumber !== '') {
                $query->where('customer_number', $customerNumber);
            }

            // SoftDeletes automatically excludes logically deleted orders.
            $order = $query->latest()->first();

            if (!$order) {
                $notFoundMessage = 'No active order matched the provided Customer Number / Invoice Number. Please verify your details and try again.';
            }
        }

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

        $currentStageIndex = $order ? ($stageIndexMap[$order->status] ?? 0) : -1;

        return view('public.track', [
            'order'             => $order,
            'searched'          => $searched,
            'notFoundMessage'   => $notFoundMessage,
            'invoiceNumber'     => $invoiceNumber,
            'customerNumber'    => $customerNumber,
            'stages'            => $stages,
            'currentStageIndex' => $currentStageIndex,
        ]);
    }
}