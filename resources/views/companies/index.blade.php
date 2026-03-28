<x-layout>

    <h1>Companies List: </h1>
    @if (session('success'))
        <p style="color: green">{{session('success')}}</p>
    @endif
    <a href="{{ url('/companies/new') }}">Add new company</a>
    <h2>Active: </h2>
    @foreach ($companies as $company)
        @if ($company->is_active)
            <h2><a href="{{ url('/companies/' . $company->id ) }}">{{$company->name}}</a></h2>
            <p>{{$company->address}}</p>
            <p>{{$company->telephone}}</p>
            <p>{{$company->email}}</p>
        @endif
    @endforeach


    <h2>Inactive:</h2>
      @foreach ($companies as $company)
        @if (!$company->is_active)
            <h2><a href="{{ url('/companies/' . $company->id . '/show') }}">{{$company->name}}</a></h2>
            <p>{{$company->address}}</p>
            <p>{{$company->telephone}}</p>
            <p>{{$company->email}}</p>
        @endif
    @endforeach


</x-layout>