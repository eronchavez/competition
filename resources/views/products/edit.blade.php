<x-layout>

    <h1>Create new Product: </h1>


    <form action="{{ url('/products/' . J$product->gtin . '/update') }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <input type="file" name="image">
        </div>
        
        <div>
            <input type="text" name="name" placeholder="NAME">
            @error('name')
                <p style="color: red">{{$message}}</p>
            @enderror
        </div>
    
        <div>
            <input type="text" name="french_name" placeholder="FRENCH NAME">
            @error('french_name')
                <p style="color: red">{{$message}}</p>
            @enderror
        </div>
    
        <div>
            <input type="text" name="gtin" placeholder="GTIN">
            @error('gtin')
                <p style="color: red">{{$message}}</p>
            @enderror
        </div>
    
        <div>
            <input type="text" name="description" placeholder="DESCRIPTION">
            @error('description')
                <p style="color: red">{{$message}}</p>
            @enderror
        </div>
    
        <div>
            <input type="text" name="french_description" placeholder="FRENCH DESCRIPTION">
            @error('french_description')
                <p style="color: red">{{$message}}</p>
            @enderror
        </div>
    
        <div>
            <input type="text" name="brand" placeholder="BRAND">
            @error('brand')
                <p style="color: red">{{$message}}</p>
            @enderror
        </div>

        <div>
            <select name="category_id" id="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{$category->name}}</option>
                @endforeach
            </select>
        </div>

        <div>
            <input type="text" name="country" placeholder="COUNTRY">
            @error('country')
                  <p style="color: red">{{$message}}</p>
            @enderror
        </div>

        <div>
            <input type="number" name="gross_weight" placeholder="GROSS WEIGHT" step="any">
              @error('gross_weight')
                  <p style="color: red">{{$message}}</p>
            @enderror
        </div>
        <div>
            <input type="number" name="net_weight" placeholder="NET WEIGHT" step="any">
              @error('net_weight')
                  <p style="color: red">{{$message}}</p>
            @enderror
        </div>
        <div>
            <input type="number" name="weight_unit" placeholder="WEIGHT UNIT" >
              @error('weight_unit')
                  <p style="color: red">{{$message}}</p>
            @enderror
        </div>
        <div>
             <select name="company_id" id="company_id">
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{$company->name}}</option>
                @endforeach
            </select>
        </div>

        <input type="submit" value="Update Product">
    
    
    </form>
   
</x-layout>