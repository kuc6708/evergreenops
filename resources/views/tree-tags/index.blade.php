@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Tree Tags</h1>
    <a href="{{ route('tree-tags.create') }}" class="btn-primary">+ Add Tag</a>
</div>

{{-- Filters --}}
<div class="card mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="label">Tag #</label>
            <input type="text" name="tag_number" value="{{ request('tag_number') }}" class="input w-28" placeholder="Search">
        </div>
        <div>
            <label class="label">Status</label>
            <select name="status" class="input">
                <option value="">All</option>
                @foreach(['available','reserved','sold','cancelled','lost'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Field</label>
            <select name="field_id" class="input">
                <option value="">All Fields</option>
                @foreach($fields as $f)
                <option value="{{ $f->id }}" {{ request('field_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Species</label>
            <select name="species_id" class="input">
                <option value="">All Species</option>
                @foreach($species as $sp)
                <option value="{{ $sp->id }}" {{ request('species_id') == $sp->id ? 'selected' : '' }}>{{ $sp->common_name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('tree-tags.index') }}" class="btn-secondary">Clear</a>
    </form>
</div>

<div class="card overflow-hidden p-0">
    <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-200"><tr>
            <th class="table-header">Tag #</th>
            <th class="table-header">Customer</th>
            <th class="table-header">Field</th>
            <th class="table-header">Species</th>
            <th class="table-header">Size</th>
            <th class="table-header text-right">Price</th>
            <th class="table-header">Status</th>
            <th class="table-header">Reserved</th>
            <th class="table-header"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-100">
        @forelse($tags as $tag)
        @php $colors=['available'=>'badge-green','reserved'=>'badge-yellow','sold'=>'badge-blue','cancelled'=>'badge-gray','lost'=>'badge-red'] @endphp
        <tr class="hover:bg-gray-50">
            <td class="table-cell font-mono font-medium"><a href="{{ route('tree-tags.show', $tag) }}" class="text-green-700 hover:underline">#{{ $tag->tag_number }}</a></td>
            <td class="table-cell text-gray-600">{{ $tag->customer?->full_name ?? '—' }}</td>
            <td class="table-cell text-gray-600">{{ $tag->field->name }}</td>
            <td class="table-cell">{{ $tag->treeSpecies->common_name }}</td>
            <td class="table-cell">{{ $tag->size_feet ? $tag->size_feet."'" : '—' }}</td>
            <td class="table-cell text-right">${{ number_format($tag->price, 2) }}</td>
            <td class="table-cell"><span class="{{ $colors[$tag->status] }}">{{ $tag->status }}</span></td>
            <td class="table-cell text-gray-400 text-xs">{{ $tag->reserved_at?->format('M j') ?? '—' }}</td>
            <td class="table-cell text-right">
                <div class="flex gap-1 justify-end">
                    @if($tag->isAvailable())
                    <form method="POST" action="{{ route('tree-tags.reserve', $tag) }}" x-data @submit.prevent="let c=prompt('Customer ID:'); if(c){$el.querySelector('[name=customer_id]').value=c; $el.submit();}">
                        @csrf
                        <input type="hidden" name="customer_id" value="">
                        <button type="submit" class="btn-secondary btn-sm">Reserve</button>
                    </form>
                    @endif
                    @if(!$tag->isSold())
                    <form method="POST" action="{{ route('tree-tags.sell', $tag) }}" onsubmit="return confirm('Mark as sold?')">
                        @csrf
                        <button type="submit" class="btn-primary btn-sm">Sell</button>
                    </form>
                    @endif
                    @if($tag->isReserved())
                    <form method="POST" action="{{ route('tree-tags.cancel', $tag) }}" onsubmit="return confirm('Cancel reservation?')">
                        @csrf
                        <button type="submit" class="btn-danger btn-sm">Cancel</button>
                    </form>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="9" class="table-cell text-center text-gray-400 py-8">No tags found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">{{ $tags->withQueryString()->links() }}</div>
</div>
@endsection
