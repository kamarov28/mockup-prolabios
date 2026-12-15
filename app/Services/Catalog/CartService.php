<?php

namespace App\Services\Catalog;

use App\Models\Product;
use App\Traits\ResolvesProducts;

class CartService
{
    use ResolvesProducts;

    public const MAX_ITEM_QUANTITY = 99999;

    private const SESSION_KEY = 'cart';

    public function __construct(protected ProductService $products) {}

    /**
     * Read session cart and normalize any legacy title-keyed entries to string product IDs.
     *
     * @return array<string, array<string, mixed>>
     */
    public function getNormalizedCart(): array
    {
        $rawCart = session()->get(self::SESSION_KEY, []);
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
            session()->put(self::SESSION_KEY, $normalized);
        }

        return $normalized;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function addItem(?string $id, ?string $title, int $quantity = 1): ?array
    {
        $qty = max(1, min(self::MAX_ITEM_QUANTITY, $quantity));
        $product = $this->resolveProduct($id, $title);

        if (! $product) {
            return null;
        }

        $cart = $this->getNormalizedCart();
        $cartKey = (string) $product->id;

        $currentQty = (int) ($cart[$cartKey]['quantity'] ?? 0);
        $newQty = min(self::MAX_ITEM_QUANTITY, $currentQty + $qty);
        $stock = (int) ($product->stock ?? 0);
        $isIndent = ($stock > 0 && $newQty > $stock) || ($stock === 0);

        $cart[$cartKey] = $this->productToCartRow($product, $newQty);
        session()->put(self::SESSION_KEY, $cart);

        return [
            'cart' => $cart,
            'cartCount' => $this->countItems($cart),
            'isIndent' => $isIndent,
            'stock' => $stock,
            'quantity' => $newQty,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function updateItem(string $id, string $title, int $quantity): array
    {
        $qty = max(1, min(self::MAX_ITEM_QUANTITY, $quantity));
        $cart = $this->getNormalizedCart();
        $cartKey = $this->resolveCartKeyByIdOrLegacyTitle($cart, $id, $title);

        if ($cartKey !== null && isset($cart[$cartKey])) {
            $product = $this->resolveProduct($cartKey, null);
            if ($product) {
                $cart[$cartKey] = $this->productToCartRow($product, $qty);
            } else {
                $cart[$cartKey]['quantity'] = $qty;
            }
            session()->put(self::SESSION_KEY, $cart);
        }

        $total = $this->cartTotal($cart);
        $itemSubtotal = ($cartKey !== null && isset($cart[$cartKey]))
            ? (($cart[$cartKey]['price'] ?? 0) * ($cart[$cartKey]['quantity'] ?? 0))
            : 0;

        return [
            'cart' => $cart,
            'total' => $total,
            'itemSubtotal' => $itemSubtotal,
            'cartCount' => $this->countItems($cart),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function removeItem(string $id, string $title): array
    {
        $cart = $this->getNormalizedCart();
        $targetKey = $this->resolveCartKeyByIdOrLegacyTitle($cart, $id, $title);

        if ($targetKey !== null && isset($cart[$targetKey])) {
            unset($cart[$targetKey]);
            session()->put(self::SESSION_KEY, $cart);
        }

        return [
            'cart' => $cart,
            'total' => $this->cartTotal($cart),
            'cartCount' => $this->countItems($cart),
        ];
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Restore up to 50 items from client-side backup.
     *
     * @param  array<int, mixed>  $items
     * @return array{cart: array<string, array<string, mixed>>, restoredCount: int, cartCount: int}
     */
    public function restoreItems(array $items): array
    {
        $cart = $this->getNormalizedCart();
        $restoredCount = 0;

        foreach (array_slice($items, 0, 50) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $id = isset($item['id']) ? (string) $item['id'] : null;
            $title = isset($item['title']) ? (string) $item['title'] : null;
            $qty = max(1, min(self::MAX_ITEM_QUANTITY, (int) ($item['quantity'] ?? 1)));

            $product = $this->resolveProduct($id, $title);
            if ($product) {
                $cart[(string) $product->id] = $this->productToCartRow($product, $qty);
                $restoredCount++;
            }
        }

        session()->put(self::SESSION_KEY, $cart);

        return [
            'cart' => $cart,
            'restoredCount' => $restoredCount,
            'cartCount' => $this->countItems($cart),
        ];
    }

    /**
     * @param  array<string, array<string, mixed>>  $cart
     */
    public function cartTotal(array $cart): float
    {
        return (float) array_sum(array_map(
            fn ($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 0),
            $cart
        ));
    }

    /**
     * @param  array<string, array<string, mixed>>  $cart
     */
    public function countItems(array $cart): int
    {
        return (int) array_sum(array_column($cart, 'quantity'));
    }

    /**
     * @param  array<string, array<string, mixed>>  $cart
     */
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

    /**
     * @return array<string, mixed>
     */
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
}
