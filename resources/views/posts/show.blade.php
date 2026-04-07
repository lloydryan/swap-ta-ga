<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Post</h2>
    </x-slot>

    <div class="flex justify-center py-6">
        <div class="w-full max-w-xl space-y-4">

            <x-post-card :post="$post" show-status />

            {{-- If post is archived, stop interactions --}}
            @if ($post->status === 'archived')
                <div class="bg-white p-4 rounded border text-gray-600">
                    This post is closed (Swap Successful). No more offers allowed.
                </div>
            @else

                {{-- Offer form (only if no active transaction yet) --}}
                @if (!$post->transaction)
                    <div class="bg-white p-4 rounded border">
                        <form method="POST" action="{{ route('offers.store', $post) }}">
                            @csrf
                            <textarea name="content" class="w-full border rounded p-2"
                                placeholder="Offer your barter..." required></textarea>

                            <button class="mt-2 px-4 py-2 bg-blue-600 text-white rounded">
                                Submit Offer
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Offers list --}}
                <div class="bg-white p-4 rounded border space-y-3">
                    <h3 class="font-semibold">Offers</h3>

                    @foreach($post->offers as $offer)
                        <div class="border rounded p-3">
                            <div class="flex justify-between">
                                <p class="font-semibold">{{ $offer->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ ucfirst($offer->status) }}</p>
                            </div>

                            <p class="mt-2">{{ $offer->content }}</p>

                            {{-- Owner can accept/decline if no transaction yet --}}
                            @if(auth()->id() === $post->user_id && !$post->transaction && $offer->status === 'pending')
                                <div class="mt-3 flex gap-2">
                                    <form method="POST" action="{{ route('offers.accept', $offer) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-green-600 text-white rounded">
                                            Accept
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('offers.decline', $offer) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-red-600 text-white rounded">
                                            Decline
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Transaction box + proof --}}
                @if($post->transaction)
                    <div class="bg-white p-4 rounded border space-y-3">
                        <h3 class="font-semibold">Transaction</h3>
                        <p>Status: {{ ucfirst($post->transaction->status) }}</p>

                        {{-- Proof upload (poster only) --}}
                        @if(auth()->id() === $post->user_id)
                            <form method="POST" action="{{ route('transactions.proof', $post->transaction) }}"
                                  enctype="multipart/form-data"
                                  class="space-y-2">
                                @csrf
                                <input type="file" name="proof" required>
                                <textarea name="proof_note" class="w-full border rounded p-2"
                                    placeholder="Proof note (optional)"></textarea>

                                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                                    Upload Proof
                                </button>
                            </form>

                            <form method="POST" action="{{ route('transactions.complete', $post->transaction) }}">
                                @csrf
                                <button class="px-4 py-2 bg-green-700 text-white rounded">
                                    Mark Successful & Close Post
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

            @endif
        </div>
    </div>
</x-app-layout>

