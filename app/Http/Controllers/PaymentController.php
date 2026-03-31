<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Indrolements;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function pay(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $request->validate([
            'enrollment_id' => 'required|integer',
            'amount' => 'required|numeric',
            'payment_method' => 'required|string',
        ]);

        $enroll = Indrolements::where('id', $request->enrollment_id)
                    ->where('student_id', $user->id)
                    ->first();

        if (!$enroll) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment not found'
            ]);
        }

        // Create payment entry
        $payment = Payment::create([
            'student_id'     => $user->id,
            'enrollment_id'  => $enroll->id,
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id ?? null,
            'status'         => 'success',
            'payment_date'   => now(),
        ]);

        // Mark course as accepted
        $enroll->status = 'accepted';
        $enroll->save();

        return response()->json([
            'success' => true,
            'message' => 'Payment completed successfully!',
            'payment' => $payment
        ]);
    }

    public function paymentHistory()
    {
        $user = auth()->user();

        $history = Payment::with('enrollment.course')
            ->where('student_id', $user->id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json([
            'success' => true,
            'history' => $history
        ]);
    }
}
