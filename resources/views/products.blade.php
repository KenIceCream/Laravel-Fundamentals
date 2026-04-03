@foreach($products as $product)

    {{ $product->product_name }} -
    {{ $product->price }}<br>

@endforeach
