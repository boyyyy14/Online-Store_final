<form method="POST" action="{{ route('cart.add', $product) }}" class="add-to-cart-form d-flex gap-2">
    @csrf
    @if ($withQuantity ?? false)
        <input type="number" name="quantity" value="1" min="1"
               max="{{ max(1, $product->stock) }}" class="form-control"
               style="max-width: 90px" aria-label="Quantity">
    @endif
    <button type="submit" class="btn btn-primary flex-grow-1" @disabled($product->stock < 1)>
        <i class="bi bi-cart-plus"></i> Add to cart
    </button>
</form>