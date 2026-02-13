@props(['post'])

@php
    $isOwner = auth()->id() === $post->user_id;
    $tx = $post->transaction;                 // transaction (if exists)
    $hasTransaction = (bool) $tx;
@endphp

<div class="bg-white border rounded-xl p-4 space-y-3">

    {{-- CREATE OFFER FORM (only if no transaction yet and not archived) --}}
    @if(!$hasTransaction && $post->status !== 'archived')
        <form method="POST"
              action="{{ route('offers.store', $post) }}"
              enctype="multipart/form-data">
            @csrf

            <textarea name="content"
                      class="w-full border rounded p-2"
                      placeholder="Offer your barter..."
                      required></textarea>

            <input type="file" name="image" class="mt-2 text-sm">

            <button class="mt-2 bg-blue-600 text-white px-4 py-2 rounded">
                Offer
            </button>
        </form>
    @endif

    {{-- OFFERS LIST --}}
    @foreach($post->offers as $offer)
        @php
            // Show proof form ONLY on the accepted offer
            // If your transaction->comment_id stores the accepted offer id, this will be perfect.
            $showProofForm = $isOwner
                && $hasTransaction
                && (int) $offer->is_selected === 1
                && $tx
                && (int) $tx->comment_id === (int) $offer->id;
        @endphp

        <div class="border rounded p-3">

            <p class="font-semibold">
                {{ $offer->user->name }}
            </p>

            <p class="mt-1">
                {{ $offer->content }}
            </p>

            {{-- OFFER IMAGE (if any) --}}
            @if ($offer->media->count())
                <img
                    src="{{ asset('storage/'.$offer->media->first()->file_path) }}"
                    class="mt-2 rounded max-h-48 object-cover"
                >
            @endif

            {{-- OWNER ACTIONS (only if no transaction yet and offer not selected) --}}
            @if($isOwner && !$hasTransaction && (int)$offer->is_selected === 0)
                <div class="mt-2 flex gap-2">
                    <form method="POST" action="{{ route('offers.accept', $offer) }}">
                        @csrf
                        <button class="bg-green-600 text-white px-3 py-1 rounded">
                            Accept
                        </button>
                    </form>

                    <form method="POST" action="{{ route('offers.decline', $offer) }}">
                        @csrf
                        <button class="bg-red-600 text-white px-3 py-1 rounded">
                            Decline
                        </button>
                    </form>
                </div>
            @endif

            {{-- ACCEPTED BADGE --}}
            @if ((int)$offer->is_selected === 1)
                <span class="text-xs text-green-600 font-semibold mt-2 inline-block">
                    Accepted
                </span>
            @endif

            {{-- PROOF UPLOAD FORM (ONLY ON THE ACCEPTED OFFER) --}}
            @if($showProofForm)
                <form method="POST"
                      action="{{ route('transactions.proof', $tx) }}"
                      enctype="multipart/form-data"
                      class="mt-3 border-t pt-3">
                    @csrf

                    <input type="file" name="proof" required>

                    <textarea name="proof_note"
                              class="w-full border rounded mt-2"
                              placeholder="Proof note"></textarea>

                    <button class="mt-2 bg-green-700 text-white px-4 py-2 rounded">
                        Upload Proof & Close
                    </button>
                </form>
            @endif

        </div>
    @endforeach

</div>
