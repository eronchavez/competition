<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Management System</title>
</head>
<body>

 <header>
    
        <h2>Company filter</h2>
        <form action="{{ url('/') }}" method="GET">
            @csrf
            <select name="company_id" id="company_id">
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{$company->name}}</option>
                @endforeach
                <input type="submit" value="Filter">
            </select>

        </form>
        <h2>Category filter</h2>
        <form action="{{ url('/') }}" method="GET">
            @csrf
            <select name="category_id" id="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{$category->name}}</option>
                @endforeach
                <input type="submit" value="Filter">
            </select>

        </form>
 </header>

       <main>


        <table border="1">
            <tr>
                <th>Company</th>
                <th>GTIN</th>
                <th>Products</th>
                <th>Categories</th>
            </tr>
             @foreach ($products as $product)
            <tr>
               
                    <td>{{$product->company?->name}}</td>
                    <td>{{$product->gtin}}</td>
                    <td><a href="{{ url('01/' . $product->gtin) }}">{{$product->name}}</a></td>
                    <td>{{$product->category?->name}}</td>
              
            </tr>
              @endforeach
        </table>
    </main>
        
</body>
</html>