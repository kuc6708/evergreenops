@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">Checkout</h1>

<div class="grid lg:grid-cols-2 gap-6" x-data="checkout()">
    {{-- Left: Add Items --}}
    <div class="space-y-6">

        {{-- Customer --}}
        <div class="card">
            <h2 class="font-semibold mb-3">Customer (optional)</h2>
            <select x-model="customerId" class="input">
                <option value="">Walk-in / No customer</option>
                @foreach($customers as $c)
                <option value="{{ $c->id }}">{{ $c->full_name }} {{ $c->phone ? '— '.$c->phone : '' }}</option>
                @endforeach
            </select>
        </div>

        {{-- Add by tag number --}}
        <div class="card">
            <h2 class="font-semibold mb-3">Add Tree by Tag Number</h2>
            <div class="flex gap-2">
                <input type="text" x-model="tagInput" @keydown.enter="lookupTag" placeholder="Enter tag number" class="input flex-1">
                <button @click="lookupTag" type="button" class="btn-primary">Add</button>
            </div>
            <p x-show="tagError" x-text="tagError" class="text-red-500 text-sm mt-1"></p>

            {{-- available tags list for quick selection --}}
            <div class="mt-3 max-h-48 overflow-y-auto">
                @foreach($farm->treeTags()->where('status','available')->with(['treeSpecies','field'])->orderBy('tag_number')->limit(100)->get() as $t)
                <div class="flex justify-between items-center py-1 border-b border-gray-50 text-sm hover:bg-gray-50 cursor-pointer" @click="addTag({{ $t->id }}, '{{ $t->tag_number }}', '{{ $t->treeSpecies->common_name }}', {{ $t->price }})">
                    <span class="font-mono text-green-800">#{{ $t->tag_number }}</span>
                    <span class="text-gray-500">{{ $t->treeSpecies->common_name }} · {{ $t->field->name }}</span>
                    <span class="font-medium">${{ $t->price }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Add product --}}
        <div class="card">
            <h2 class="font-semibold mb-3">Add Product</h2>
            <div class="grid grid-cols-2 gap-3">
                @foreach($products as $p)
                <div class="flex justify-between items-center p-3 border rounded hover:bg-green-50 cursor-pointer" @click="addProduct({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->unit_price }})">
                    <span class="text-sm font-medium">{{ $p->name }}</span>
                    <span class="text-green-700 font-medium">${{ $p->unit_price }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Payment --}}
        <div class="card">
            <h2 class="font-semibold mb-3">Payment</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Method *</label>
                    <select x-model="paymentMethod" class="input" required>
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="check">Check</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="label">Discount ($)</label>
                    <input type="number" x-model="discount" class="input" step="0.01" min="0" placeholder="0.00">
                </div>
            </div>
            <div class="mt-3">
                <label class="label">Notes</label>
                <textarea x-model="notes" rows="2" class="input"></textarea>
            </div>
        </div>
    </div>

    {{-- Right: Cart + Summary --}}
    <div class="space-y-6">
        <div class="card">
            <h2 class="font-semibold mb-3">Order Summary</h2>
            <div x-show="items.length === 0" class="text-gray-400 text-sm py-4 text-center">No items added yet.</div>
            <ul class="divide-y divide-gray-100 mb-4">
                <template x-for="(item, i) in items" :key="i">
                    <li class="py-2 flex justify-between items-center">
                        <div>
                            <div class="text-sm font-medium" x-text="item.label"></div>
                            <div class="text-xs text-gray-400" x-text="'$' + item.price.toFixed(2)"></div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-sm" x-text="'$' + (item.price * (item.qty||1)).toFixed(2)"></span>
                            <button @click="items.splice(i,1)" type="button" class="text-red-400 hover:text-red-600 text-xs">✕</button>
                        </div>
                    </li>
                </template>
            </ul>
            <div class="border-t pt-3 space-y-1 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span x-text="'$' + subtotal().toFixed(2)"></span></div>
                <div class="flex justify-between" x-show="Number(discount) > 0"><span class="text-gray-500">Discount</span><span class="text-red-600" x-text="'- $' + Number(discount).toFixed(2)"></span></div>
                <div class="flex justify-between font-bold text-lg pt-1 border-t"><span>Total</span><span class="text-green-700" x-text="'$' + total().toFixed(2)"></span></div>
            </div>

            <form method="POST" action="{{ route('sales.storeCheckout') }}" @submit.prevent="submitSale($el)" id="checkoutForm" class="mt-4">
                @csrf
                <input type="hidden" name="payment_method" :value="paymentMethod">
                <input type="hidden" name="customer_id" :value="customerId">
                <input type="hidden" name="discount" :value="discount">
                <input type="hidden" name="notes" :value="notes">
                <div id="itemsContainer"></div>
                <button type="button" @click="submitSale()" :disabled="items.length === 0"
                    class="w-full btn-primary py-3 text-base disabled:opacity-50 disabled:cursor-not-allowed">
                    Complete Sale
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function checkout() {
    return {
        items: [],
        tagInput: '',
        tagError: '',
        customerId: '',
        paymentMethod: 'cash',
        discount: 0,
        notes: '',

        addTag(id, number, name, price) {
            if (this.items.find(i => i.type === 'tag' && i.id === id)) { this.tagError = 'Tag already added.'; return; }
            this.items.push({ type: 'tag', id, label: name + ' #' + number, price, qty: 1 });
            this.tagInput = '';
            this.tagError = '';
        },
        lookupTag() {
            const num = this.tagInput.trim();
            this.tagError = '';
            if (!num) return;
            const tags = @json($farm->treeTags()->where('status','available')->with('treeSpecies')->get());
            const found = tags.find(t => t.tag_number.toLowerCase() === num.toLowerCase());
            if (!found) { this.tagError = 'Tag #' + num + ' not found or not available.'; return; }
            this.addTag(found.id, found.tag_number, found.tree_species.common_name, found.price);
        },
        addProduct(id, name, price) {
            const existing = this.items.find(i => i.type === 'product' && i.id === id);
            if (existing) { existing.qty = (existing.qty || 1) + 1; return; }
            this.items.push({ type: 'product', id, label: name, price, qty: 1 });
        },
        subtotal() { return this.items.reduce((s, i) => s + i.price * (i.qty || 1), 0); },
        total() { return Math.max(0, this.subtotal() - Number(this.discount)); },
        submitSale() {
            if (!this.items.length) return;
            const form = document.getElementById('checkoutForm');
            const container = document.getElementById('itemsContainer');
            container.innerHTML = '';
            this.items.forEach((item, idx) => {
                const f = (n, v) => { const i = document.createElement('input'); i.type='hidden'; i.name=`items[${idx}][${n}]`; i.value=v; container.appendChild(i); };
                f('type', item.type);
                f('id', item.id);
                f('quantity', item.qty || 1);
                f('price', item.price);
            });
            form.submit();
        }
    }
}
</script>
@endsection
