<?php

namespace App\Http\Controllers;

use App\Services\Catalog\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public const MAX_ITEM_QUANTITY = CartService::MAX_ITEM_QUANTITY;

    public function __construct(protected CartService $cart) {}

    public function index()
    {
        $cart = $this->cart->getNormalizedCart();
        $total = $this->cart->cartTotal($cart);

        return view('cart', ['cart' => $cart, 'total' => $total]);
    }

    public function add(Request $request)
    {
        $id = $request->input('id');
        $title = $request->input('title');
        $qty = max(1, min(self::MAX_ITEM_QUANTITY, (int) $request->input('quantity', 1)));

        $result = $this->cart->addItem(
            $id !== null ? (string) $id : null,
            $title !== null ? (string) $title : null,
            $qty
        );

        if ($result === null) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan.'], 404);
            }

            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $successMessage = 'Produk berhasil ditambahkan ke keranjang penawaran!';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'cartCount' => $result['cartCount'],
                'quantity' => $result['quantity'],
            ]);
        }

        return redirect()->back()->with('success', $successMessage);
    }

    public function update(Request $request)
    {
        $id = trim((string) $request->input('id', ''));
        $title = trim((string) $request->input('title', ''));
        $rawQty = (int) $request->input('quantity', 1);
        $clampedQty = max(1, min(self::MAX_ITEM_QUANTITY, $rawQty));

        $result = $this->cart->updateItem($id, $title, $clampedQty);

        if ($request->ajax() || $request->wantsJson()) {
            $total = $result['total'];
            $itemSubtotal = $result['itemSubtotal'];

            return response()->json([
                'success' => true,
                'cart' => $this->toPublicCart($result['cart']),
                'quantity' => $clampedQty,
                'total' => $total,
                'totalFormatted' => $total > 0 ? 'Rp '.number_format($total, 0, ',', '.') : 'Rp 0',
                'itemSubtotal' => $itemSubtotal > 0 ? 'Rp '.number_format($itemSubtotal, 0, ',', '.') : 'Est. Penawaran',
                'cartCount' => $result['cartCount'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(Request $request)
    {
        $result = $this->cart->removeItem(
            trim((string) $request->input('id', '')),
            trim((string) $request->input('title', ''))
        );

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            $total = $result['total'];

            return response()->json([
                'success' => true,
                'cart' => $this->toPublicCart($result['cart']),
                'total' => $total,
                'totalFormatted' => $total > 0 ? 'Rp '.number_format($total, 0, ',', '.') : 'Rp 0',
                'cartCount' => $result['cartCount'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function clear()
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('success', 'Keranjang belanja telah dikosongkan.');
    }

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

        $result = $this->cart->restoreItems($items);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Berhasil memulihkan {$result['restoredCount']} item ke keranjang.",
                'cartCount' => $result['cartCount'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', "Berhasil memulihkan {$result['restoredCount']} item ke keranjang.");
    }

    private function toPublicCart(array $cart): array
    {
        return array_map(function (array $row): array {
            unset($row['stock']);

            return $row;
        }, $cart);
    }
}
