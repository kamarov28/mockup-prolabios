<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Catalog\ProductService;
use App\Traits\ResolvesProducts;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ResolvesProducts;

    public const MAX_ITEM_QUANTITY = 99999;

    public function __construct(protected ProductService $products) {}

    /**
     * Read session cart and normalize any legacy title-keyed entries to string product IDs.
     *
     * @return array<string, array<string, mixed>>
     */
    private function getNormalizedCart(): array
    {
        $rawCart = session()->get('cart', []);
        if (! is_array($rawCart) || $rawCart === []) {
            return [];
        }

        $normalized = [];
        $dirty = false;

        foreach ($rawCart as $key => $item) {
            if (! is_array($item)) {
                $dirty = true;
                continue;
            }

            $qty = max(1, min(self::MAX_ITEM_QUANTITY, (int) ($item['quantity'] ?? 1)));
            $product = $this->resolveProduct(
                isset($item['id']) ? (string) $item['id'] : (is_numeric((string) $key) ? (string) $key : null),
                isset($item['title']) ? (string) $item['title'] : (! is_numeric((string) $key) ? (string) $key : null)
            );

            if ($product) {
                $idKey = (string) $product->id;
                if ((string) $key !== $idKey) {
                    $dirty = true;
                }
                if (isset($normalized[$idKey])) {
                    $qty = min(self::MAX_ITEM_QUANTITY, $normalized[$idKey]['quantity'] + $qty);
                    $dirty = true;
                }
                $normalized[$idKey] = $this->productToCartRow($product, $qty);
            } else {
                $fallbackKey = (string) ($item['id'] ?? $key);
                if ((string) $key !== $fallbackKey) {
                    $dirty = true;
                }
                $normalized[$fallbackKey] = [
                    'id' => $item['id'] ?? $fallbackKey,
                    'slug' => $item['slug'] ?? '',
                    'title' => $item['title'] ?? (string) $key,
                    'catalog' => $item['catalog'] ?? '',
                    'image' => $item['image'] ?? '',
                    'price' => (float) ($item['price'] ?? 0),
                    'stock' => (int) ($item['stock'] ?? 0),
                    'quantity' => $qty,
                ];
            }
        }

        if ($dirty) {
            session()->put('cart', $normalized);
        }

        return $normalized;
    }

    private function resolveCartKeyByIdOrLegacyTitle(array $cart, string $id = '', string $title = ''): ?string
    {
        if ($id !== '' && isset($cart[$id])) {
            return $id;
        }

        if ($id !== '' || $title !== '') {
            $product = $this->resolveProduct($id !== '' ? $id : null, $title !== '' ? $title : null);
            if ($product && isset($cart[(string) $product->id])) {
                return (string) $product->id;
            }
        }

        return null;
    }

    private function productToCartRow(Product $product, int $quantity): array
    {
        return [
            'id' => $product->id,
            'slug' => $product->slug ?? '',
            'title' => $product->title,
            'catalog' => $product->catalog ?? '',
            'image' => $product->image ?? '',
            'price' => max(0.0, (float) ($product->price ?? 0)),
            'stock' => (int) ($product->stock ?? 0),
            'quantity' => $quantity,
        ];
    }

    private function cartTotal(array $cart): float
    {
        return (float) array_sum(array_map(
            fn ($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 0),
            $cart
        ));
    }

    public function index()
    {
        $cart = $this->getNormalizedCart();
        $total = $this->cartTotal($cart);

        return view('cart', ['cart' => $cart, 'total' => $total]);
    }

    public function add(Request $request)
    {
        $id = $request->input('id');
        $title = $request->input('title');
        $qty = max(1, min(self::MAX_ITEM_QUANTITY, (int) $request->input('quantity', 1)));

        $product = $this->resolveProduct($id !== null ? (string) $id : null, $title !== null ? (string) $title : null);

        if (! $product) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan.'], 404);
            }

            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $cart = $this->getNormalizedCart();
        $cartKey = (string) $product->id;

        $currentQty = (int) ($cart[$cartKey]['quantity'] ?? 0);
        $newQty = min(self::MAX_ITEM_QUANTITY, $currentQty + $qty);
        $stock = (int) ($product->stock ?? 0);
        $isIndent = ($stock > 0 && $newQty > $stock) || ($stock === 0);

        $cart[$cartKey] = $this->productToCartRow($product, $newQty);

        session()->put('cart', $cart);

        $cartCount = array_sum(array_column($cart, 'quantity'));
        $successMessage = $isIndent
            ? 'Produk berhasil ditambahkan ke keranjang (Status: Indent / Pre-Order)!'
            : 'Produk berhasil ditambahkan ke keranjang!';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'cartCount' => $cartCount,
                'isIndent' => $isIndent,
                'stock' => $stock,
                'quantity' => $newQty,
            ]);
        }

        return redirect()->back()->with('success', $successMessage);
    }

    public function update(Request $request)
    {
        $id = trim((string) $request->input('id', ''));
        $title = trim((string) $request->input('title', ''));
        $qty = max(1, min(self::MAX_ITEM_QUANTITY, (int) $request->input('quantity', 1)));
        $cart = $this->getNormalizedCart();
        $cartKey = $this->resolveCartKeyByIdOrLegacyTitle($cart, $id, $title);

        if ($cartKey !== null && isset($cart[$cartKey])) {
            $product = $this->resolveProduct($cartKey, null);

            if ($product) {
                $cart[$cartKey] = $this->productToCartRow($product, $qty);
            } else {
                $cart[$cartKey]['quantity'] = $qty;
            }
            session()->put('cart', $cart);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $total = $this->cartTotal($cart);
            $itemSubtotal = ($cartKey !== null && isset($cart[$cartKey]))
                ? (($cart[$cartKey]['price'] ?? 0) * ($cart[$cartKey]['quantity'] ?? 0))
                : 0;

            return response()->json([
                'success' => true,
                'cart' => $cart,
                'total' => $total,
                'totalFormatted' => $total > 0 ? 'Rp '.number_format($total, 0, ',', '.') : 'Rp 0',
                'itemSubtotal' => $itemSubtotal > 0 ? 'Rp '.number_format($itemSubtotal, 0, ',', '.') : 'Est. Penawaran',
                'cartCount' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(Request $request)
    {
        $id = trim((string) $request->input('id', ''));
        $title = trim((string) $request->input('title', ''));
        $cart = $this->getNormalizedCart();
        $targetKey = $this->resolveCartKeyByIdOrLegacyTitle($cart, $id, $title);

        if ($targetKey !== null && isset($cart[$targetKey])) {
            unset($cart[$targetKey]);
            session()->put('cart', $cart);
        }

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            $total = $this->cartTotal($cart);

            return response()->json([
                'success' => true,
                'cart' => $cart,
                'total' => $total,
                'totalFormatted' => $total > 0 ? 'Rp '.number_format($total, 0, ',', '.') : 'Rp 0',
                'cartCount' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja telah dikosongkan.');
    }

    /**
     * Restore items from client-side backup (e.g. after expired session).
     */
    public function restore(Request $request)
    {
        $items = $request->input('items', []);
        if (is_string($items)) {
            $decoded = json_decode($items, true);
            $items = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($items) || empty($items)) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Tidak ada item yang dapat dipulihkan.'], 422);
            }

            return redirect()->route('cart.index')->with('error', 'Tidak ada item yang dapat dipulihkan.');
        }

        $items = array_slice($items, 0, 50);

        $cart = $this->getNormalizedCart();
        $restoredCount = 0;

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $id = isset($item['id']) ? (string) $item['id'] : null;
            $title = isset($item['title']) ? (string) $item['title'] : null;
            $qty = max(1, min(self::MAX_ITEM_QUANTITY, (int) ($item['quantity'] ?? 1)));

            $product = $this->resolveProduct($id, $title);
            if ($product) {
                $cartKey = (string) $product->id;
                $cart[$cartKey] = $this->productToCartRow($product, $qty);
                $restoredCount++;
            }
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Berhasil memulihkan {$restoredCount} item ke keranjang.",
                'cartCount' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', "Berhasil memulihkan {$restoredCount} item ke keranjang.");
    }
}