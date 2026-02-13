<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function submitProof(Request $request, Transaction $transaction)
    {
        abort_unless(auth()->id() === $transaction->owner_id, 403);

        $request->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,mp4|max:10240',
            'proof_note' => 'nullable|string|max:500',
        ]);

        $path = $request->file('proof')->store('proofs', 'public');

        $transaction->update([
            'proof_path' => $path,
            'proof_note' => $request->proof_note,
            'status' => 'successful',
        ]);

        $transaction->post->update([
            'status' => 'archived',
        ]);

        return back()->with('success', 'Proof uploaded. Post archived.');
    }
}
