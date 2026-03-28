<x-layout>

    <h1>Categories List: </h1>

    @if (session('success'))
        <p style="color: green">{{session('success')}}</p>
    @endif

    @if (session('error'))
        <p style="color: green">{{session('error')}}</p>
    @endif

    <a href="{{ url('/categories/new') }}">Add new category</a>
    @foreach ($categories as $category) 
     <h1>{{$category->name}}</h1>
     <a href="{{ url('/categories/' . $category->id . '/edit') }}">Edit Category</a>
     <form action="{{ url('/categories/' . $category->id . '/destroy') }}" method="POST">
        @csrf
        @method('DELETE')

        <input type="submit" value="DELETE CATEGORY">
    </form>
    
    @endforeach

</x-layout>