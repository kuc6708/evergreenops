@extends('layouts.app')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="text-sm text-gray-500 mb-1"><a href="{{ route('tree-tags.index') }}" class="hover:underline">Tags</a> /</div>
            <h1 class="text-2xl font-bold">Tag #{{ $tag->tag_number }}</h1>
        </div>
        @php $colors=['available'=>'badge-green','reserved'=>'badge-yellow','sold'=>'badge-blue','cancelled'=>'badge-gray','lost'=>'badge-red'] @endphp
        <span class="{{ $colors[$tag->status] }} text-base">{{ $tag->status }}</span>
    </div>

    <div class="card space-y-3 mb-6">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Species:</span> <span class="font-medium">{{ $tag->treeSpecies->common_name }}</span></div>
            <div><span class="text-gray-500">Field:</span> <span class="font-medium">{{ $tag->field->name }}</span></div>
            <div><span class="text-gray-500">Size:</span> <span class="font-medium">{{ $tag->size_feet ? $tag->size_feet."'" : '—' }}</span></div>
            <div><span class="text-gray-500">Price:</span> <span class="font-medium">${{ $tag->price }}</span></div>
            @if($tag->reserved_at)<div><span class="text-gray-500">Reserved:</span> <span class="font-medium">{{ $tag->reserved_at->format('M j, Y') }}</span></div>@endif
            @if($tag->sold_at)<div><span class="text-gray-500">Sold:</span> <span class="font-medium">{{ $tag->sold_at->format('M j, Y') }}</span></div>@endif
        </div>
        @if($tag->customer)
        <div class="border-t pt-3">
            <p class="text-gray-500 text-sm mb-1">Customer</p>
            <a href="{{ route('customers.show', $tag->customer) }}" class="text-green-700 hover:underline font-medium">{{ $tag->customer->full_name }}</a>
            @if($tag->customer->phone)<p class="text-sm text-gray-500">{{ $tag->customer->phone }}</p>@endif
        </div>
        @endif
        @if($tag->notes)<div class="border-t pt-3 text-sm text-gray-600">{{ $tag->notes }}</div>@endif
    </div>

    <div class="flex gap-3 flex-wrap">
        @if($tag->isAvailable())
        <div x-data="{ open: false }">
            <button @click="open = !open" class="btn-secondary">Reserve for Customer</button>
            <div x-show="open" class="mt-2 card">
                <form method="POST" action="{{ route('tree-tags.reserve', $tag) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="label">Customer ID</label>
                        <input type="number" name="customer_id" class="input" required>
                    </div>
                    <button type="submit" class="btn-primary">Confirm Reservation</button>
                </form>
            </div>
        </div>
        @endif
        @if(!$tag->isSold())
        <form method="POST" action="{{ route('tree-tags.sell', $tag) }}" onsubmit="return confirm('Mark as sold?')">
            @csrf
            <button type="submit" class="btn-primary">Mark Sold</button>
        </form>
        @endif
        @if($tag->isReserved())
        <form method="POST" action="{{ route('tree-tags.cancel', $tag) }}" onsubmit="return confirm('Cancel reservation?')">
            @csrf
            <button type="submit" class="btn-danger">Cancel Reservation</button>
        </form>
        @endif
        <a href="{{ route('tree-tags.edit', $tag) }}" class="btn-secondary">Edit</a>
    </div>
</div>
@endsection
