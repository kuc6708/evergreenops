<?php
namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\TreeTag;
use App\Models\InventoryLot;
use App\Models\Product;
use App\Models\Customer;
use App\Services\SalesService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(private SalesService $sales) {}

    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $query = $farm->sales()->with(['customer', 'items']);
        if ($request->from) $query->whereDate('sale_date', '>=', $request->from);
        if ($request->to) $query->whereDate('sale_date', '<=', $request->to);
        $sales = $query->orderByDesc('sale_date')->paginate(25);
        return view('sales.index', compact('farm', 'sales'));
    }

    public function show(Request $request, Sale $sale)
    {
        $sale->load(['customer', 'items.treeTag.treeSpecies', 'items.product']);
        return view('sales.show', ['farm' => $request->get('current_farm'), 'sale' => $sale]);
    }

    public function checkout(Request $request)
    {
        $farm = $request->get('current_farm');
        $customers = $farm->customers()->orderBy('last_name')->get();
        $products = $farm->products()->where('active', true)->orderBy('name')->get();
        $lots = $farm->inventoryLots()->with(['field', 'treeSpecies'])->where('count_available', '>', 0)->get();
        return view('sales.checkout', compact('farm', 'customers', 'products', 'lots'));
    }

    public function storeCheckout(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'payment_method' => 'required|in:cash,card,check,other',
            'customer_id' => 'nullable|exists:customers,id',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:tag,lot,product',
            'items.*.id' => 'required|integer',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);

        $sale = $this->sales->createSale($farm, $data);

        foreach ($data['items'] as $item) {
            match ($item['type']) {
                'tag' => $this->sales->addTreeTagItem($sale, TreeTag::findOrFail($item['id'])),
                'lot' => $this->sales->addInventoryTreeItem($sale, InventoryLot::findOrFail($item['id']), $item['quantity'] ?? 1, $item['price']),
                'product' => $this->sales->addProductItem($sale, Product::findOrFail($item['id']), $item['quantity'] ?? 1),
            };
        }

        $this->sales->calculateTotals($sale);

        return redirect()->route('sales.show', $sale)->with('success', "Sale {$sale->sale_number} completed!");
    }

    public function create(Request $request) { return $this->checkout($request); }

    public function store(Request $request) { return $this->storeCheckout($request); }

    public function edit(Request $request, Sale $sale)
    {
        return view('sales.show', ['farm' => $request->get('current_farm'), 'sale' => $sale->load(['customer', 'items'])]);
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'payment_method' => 'required',
            'payment_status' => 'required',
            'notes' => 'nullable|string',
        ]);
        $sale->update($data);
        return redirect()->route('sales.show', $sale)->with('success', 'Sale updated.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Sale deleted.');
    }
}
