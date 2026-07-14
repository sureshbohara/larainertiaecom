@php
    $addToCartText = $isOutOfStock ? 'Out of Stock' : 'Add To Cart';
    $disabledAttr = $isOutOfStock ? 'disabled' : '';
    
    $hasVariants = $product->variants->count() > 0;
@endphp

<div class="col">
  <div class="product-card">
    <a href="{{route('front.product.details',$product->slug)}}" data-discover="true">
      <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" />
      <h3>{{ $product->name }}</h3>
    </a>
    
    <p>
      <span class="current-price">${{ number_format($product->sales_price, 2) }}</span>
      @if($hasDiscount)
        <span class="original-price">${{ number_format($product->previous_price, 2) }}</span>
      @endif
    </p>
    
    @if($hasVariants)
      <a href="{{route('front.product.details',$product->slug)}}" 
         class="add_to_cart btn-select-variant" 
         data-product-id="{{ $product->id }}">
        Select Options
      </a>
    @else
      <button class="add_to_cart" 
              data-product-id="{{ $product->id }}"
              data-variant-id=""
              {{ $disabledAttr }}>
        {{ $addToCartText }}
      </button>
    @endif
  </div>
</div>