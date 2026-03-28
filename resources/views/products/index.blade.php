<x-layout>

    <h1>Products list</h1>
    @if (session('success'))
        <p style="color: green">{{session('success')}}</p>
    @endif


    <a href="{{ url('/products/new') }}"> Add new Product</a>
    @foreach ($products as $product)
        <h1><a href="{{ url('/products/' . $product->gtin) }}">{{$product->name}}</a></h1>
        <p>{{$product->french_name}}</p>
        <p>{{$product->description}}</p>
        <p>{{$product->french_description}}</p>
        <p>{{$product->gtin}}</p>
        <p>{{$product->brand}}</p>
        <p>{{$product->country}}</p>
        <p>{{$product->category?->name}}</p>
        <p>{{$product->company?->name}}</p>
        <p>{{$product->gross_weight}} {{$product->weight_unit}}</p>
        <p>{{$product->net_weight}} {{$product->weight_unit}}</p>
        <p>{{$product->weight_unit}}</p>
        <hr>

    @endforeach

</x-layout>