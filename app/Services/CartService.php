<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Str;

class CartService
{
    protected string $key = 'cart'; // session key

    public function all(): array
    {
        return session($this->key, []);
    }

    public function add(Product $product, int $qty = 1): void
    {
        $qty = max(1, $qty);
        $cart = $this->all();
        $id = (string) $product->getKey();

        if (!isset($cart[$id])) {
            $cart[$id] = [
                'name'  => $product->name,
                'price' => (float) ($product->price ?? 0),
                'qty'   => 0,
                'image' => $this->resolveImage($product),
                'url'   => route('products.show', $product),
            ];
        }

        $cart[$id]['qty'] += $qty;
        session([$this->key => $cart]);
    }

    public function update(Product $product, int $qty): void
    {
        $cart = $this->all();
        $id = (string) $product->getKey();

        if (!isset($cart[$id])) return;

        if ($qty <= 0) unset($cart[$id]);
        else $cart[$id]['qty'] = min(999, $qty);

        session([$this->key => $cart]);
    }

    public function remove(Product $product): void
    {
        $cart = $this->all();
        $id = (string) $product->getKey();
        unset($cart[$id]);
        session([$this->key => $cart]);
    }

    public function clear(): void
    {
        session()->forget($this->key);
    }

    public function count(): int
    {
        return array_sum(array_column($this->all(), 'qty'));
    }

    public function subtotal(): float
    {
        $sum = 0;
        foreach ($this->all() as $row) {
            $sum += (float)$row['price'] * (int)$row['qty'];
        }
        return $sum;
    }

    private function resolveImage(Product $p): string
    {
        if (isset($p->image_url_resolved)) return (string) $p->image_url_resolved;

        $raw = $p->image_url ?? $p->image ?? null;
        if (!$raw) return asset('images/no-image.png');

        $path = Str::of($raw)->replace('\\','/');
        if ($path->startsWith(['http://','https://'])) return (string)$path;

        $rel = (string) $path->after('public/')->after('storage/')->ltrim('/');
        if ($rel === '' && Str::contains($path, 'products/')) {
            $rel = 'products/'.(string) $path->after('products/');
        }
        return $rel ? asset('storage/'.$rel) : asset('images/no-image.png');
    }
}
