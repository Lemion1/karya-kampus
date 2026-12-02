<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class PointTransferController extends Controller
{
    public function store(Request $request, Publication $publication): RedirectResponse
    {
        /** @var User $sender */
        $sender = $request->user();

        Gate::authorize('active-account');

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $amount = (int) $validated['amount'];
        $recipient = $publication->user;

        if ($sender->id === $recipient->id) {
            throw ValidationException::withMessages([
                'amount' => 'Anda tidak dapat mengirim poin apresiasi ke karya sendiri.',
            ]);
        }

        if ($sender->points < $amount) {
            throw ValidationException::withMessages([
                'amount' => 'Poin Anda tidak mencukupi untuk transfer ini.',
            ]);
        }

        DB::transaction(function () use ($sender, $recipient, $amount): void {
            $sender->decrement('points', $amount);
            $recipient->increment('points', $amount);
        });

        return redirect()
            ->route('publications.show', $publication)
            ->with('status', "Berhasil mengirim {$amount} poin apresiasi kepada {$recipient->name}.");
    }
}
