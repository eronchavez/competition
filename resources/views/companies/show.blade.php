<x-layout>



        <a href="{{ url('/companies/' . $company->id . '/edit') }}">Edit Company</a>
        <form action="{{ url('/companies/' . $company->id . '/deactivate') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="submit" value="Deactivate">
        
        </form>
        <h1>{{$company->name}} {{$company->is_active ? '(Active)' : '(Inactive)'}}</h1>
            <p>{{$company->address}}</p>
            <p>{{$company->telephone}}</p>
            <p>{{$company->email}}</p>
        @foreach ($company->products as $product)
            <h2>{{$product->name}}</h2>
            <p>{{$product->french_name}}</p>
            <p>{{$product->description}}</p>
            <p>{{$product->french_description}}</p>
            <p>{{$product->brand}}</p>
            <p>{{$product->gross_weight}}</p>
            <p>{{$product->net_weight}}</p>
            <p>{{$product->weight_unit}}</p>
          
            
        @endforeach
</x-layout>