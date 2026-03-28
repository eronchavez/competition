<x-layout>

    <h1>Add new Category: </h1>

    <form action="{{ url('/categories/store') }}" method="POST">
        @csrf
        

        <input type="text" name="name">
         @error('name')
            <p style="color: red">{{$message}}</p>
        @enderror
        <input type="submit" value="ADD CATEGORY">
    
    
    </form>

</x-layout>