<x-layout>

    <h1>EDIT CATEGORY : </h1>

    <form action="{{ url('/categories/' . $category->id . '/update') }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name">
        @error('name')
            <p style="color: red">{{$message}}</p>
        @enderror
        <input type="submit" value="ADD CATEGORY">
    
    
    </form>

</x-layout>