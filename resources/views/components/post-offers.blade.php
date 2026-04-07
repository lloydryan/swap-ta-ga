@props([
    'post',
    'embedded' => false,
    'collapsed' => true,
])

@php
    $isOwner = auth()->id() === $post->user_id;
    $tx = $post->transaction;
    $hasTransaction = (bool) $tx;
    $offers = $post->offers->sortByDesc('created_at')->values();
@endphp

<div x-data="{ offerOpen: {{ $collapsed ? 'false' : 'true' }} }" class="{{ $embedded ? '' : 'rounded-2xl' }}">
    <div x-show="!offerOpen" class="flex justify-end">
        <button
            type="button"
            @click="offerOpen = true"
            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[var(--brand-border)] bg-white text-[var(--brand-700)] hover:bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)]"
            title="Show offers"
            aria-label="Show offers"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.84 8.84 0 01-4.083-.98L2 17l1.338-3.123A6.99 6.99 0 012 10c0-3.866 3.582-7 8-7s8 3.134 8 7zm-8-3a1 1 0 100 2h.01a1 1 0 100-2H10zm-3 2a1 1 0 110-2h.01a1 1 0 110 2H7zm6-1a1 1 0 100 2h.01a1 1 0 100-2H13z" clip-rule="evenodd" />
            </svg>
        </button>
    </div>

    <div x-show="offerOpen" x-cloak class="space-y-4 rounded-2xl border border-[var(--brand-border)] bg-white/90 p-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-[var(--brand-900)]">Offers</h3>
            <button
                type="button"
                @click="offerOpen = false"
                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[var(--brand-border)] text-[var(--brand-700)] hover:bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)]"
                title="Hide offers"
                aria-label="Hide offers"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.293 5.293a1 1 0 011.414 0L10 8.586l3.293-3.293a1 1 0 111.414 1.414L11.414 10l3.293 3.293a1 1 0 01-1.414 1.414L10 11.414l-3.293 3.293a1 1 0 01-1.414-1.414L8.586 10 5.293 6.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <div class="text-sm font-semibold text-[var(--brand-700)]">
            Most relevant <span class="text-[var(--brand-500)]">v</span>
        </div>

        <div class="space-y-3 max-h-[40vh] overflow-y-auto pr-1">
            @forelse($offers as $offer)
                @php
                    $showProofForm = $isOwner
                        && $hasTransaction
                        && (int) $offer->is_selected === 1
                        && $tx
                        && (int) $tx->comment_id === (int) $offer->id;

                    $isAccepted = (int) $offer->is_selected === 1;
                    $avatarInitial = strtoupper(substr($offer->user->name, 0, 1));
                @endphp

                <article class="flex items-start gap-2.5">
                    <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[var(--brand-700)] text-[10px] font-bold uppercase text-white">
                        {{ $avatarInitial }}
                    </div>

                    <div class="w-full">
                        <div class="inline-block max-w-full rounded-2xl bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] border border-[var(--brand-border)] px-3 py-2">
                            <p class="text-sm font-semibold text-[var(--brand-900)]">{{ $offer->user->name }}</p>
                            <p class="mt-0.5 whitespace-pre-line text-sm text-[var(--brand-900)]">{{ $offer->content }}</p>

                            @if ($offer->media->count())
                                <img src="{{ asset('storage/'.$offer->media->first()->file_path) }}" class="mt-2 max-h-64 w-full rounded-xl object-cover border border-black/10" alt="Offer media">
                            @endif
                        </div>

                        <div class="mt-1.5 flex flex-wrap items-center gap-2 pl-2 text-xs font-semibold text-[var(--brand-700)]">
                            <span>{{ $offer->created_at->diffForHumans() }}</span>

                            @if($isAccepted)
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-emerald-700">Accepted</span>
                            @endif

                            @if($isOwner && !$hasTransaction && !$isAccepted)
                                <form method="POST" action="{{ route('offers.accept', $offer) }}">
                                    @csrf
                                    <button class="rounded-md bg-gradient-to-r from-emerald-600 to-emerald-700 px-2.5 py-1 text-white hover:brightness-105">Accept</button>
                                </form>

                                <form method="POST" action="{{ route('offers.decline', $offer) }}">
                                    @csrf
                                    <button class="rounded-md bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] px-2.5 py-1 text-white hover:brightness-105">Decline</button>
                                </form>
                            @endif
                        </div>

                        @if($showProofForm)
                            <form method="POST" action="{{ route('transactions.proof', $tx) }}" enctype="multipart/form-data" class="mt-2 rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-3">
                                @csrf

                                <div class="space-y-2">
                                    <label class="text-xs font-semibold text-[var(--brand-800)]">Upload proof to close this barter</label>
                                    <input type="file" name="proof" required class="w-full rounded-lg border border-[var(--brand-border)] bg-white px-3 py-2 text-xs">
                                    <textarea name="proof_note" class="w-full rounded-lg border border-[var(--brand-border)] bg-white px-3 py-2 text-sm" placeholder="Proof note"></textarea>
                                    <button class="rounded-lg bg-gradient-to-r from-emerald-600 to-emerald-700 px-3 py-2 text-xs font-semibold text-white hover:brightness-105">Upload Proof & Close</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-[var(--brand-border)] px-4 py-5 text-center text-sm text-[var(--brand-700)]">
                    No offers yet. Be the first to offer.
                </p>
            @endforelse
        </div>

        @if(!$hasTransaction && $post->status !== 'archived')
            <form method="POST" action="{{ route('offers.store', $post) }}" enctype="multipart/form-data" class="rounded-2xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-3">
                @csrf

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[var(--brand-700)] text-xs font-bold uppercase text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="w-full space-y-2">
                        <textarea
                            name="content"
                            class="min-h-[64px] w-full rounded-xl border border-[var(--brand-border)] bg-white px-4 py-3 text-sm text-[var(--brand-900)] placeholder:text-[var(--brand-700)]"
                            placeholder="Write an offer..."
                            required
                        ></textarea>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label for="offer-image-{{ $post->id }}" class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-[var(--brand-border)] bg-white px-3 py-1.5 text-xs font-semibold text-[var(--brand-800)] hover:bg-gradient-to-r from-[var(--brand-100)] to-[var(--brand-300)]">
                                <span>Add photo</span>
                            </label>
                            <input id="offer-image-{{ $post->id }}" type="file" name="image" class="hidden" accept="image/*">

                            <button class="inline-flex items-center rounded-full bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] px-4 py-2 text-xs font-semibold text-white hover:brightness-105">
                                Offer
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>

