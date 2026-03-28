<x-layout>

    <h1>Update Company: </h1>

   <form action="{{ url('/companies/' . $company->id '/update') }}" method="POST">
    @csrf
    @method('PUT')

         <div>
        <input type="text" name="name" placeholder="COMPANY NAME">
        @error('name')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="text" name="address" placeholder="COMPANY ADDRESS">
        @error('address')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="tel" name="telephone" placeholder="COMPANY TELEPHONE">
        @error('telephone')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="email" name="email" placeholder="COMPANY EMAIL">
        @error('email')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="text" name="owner_name" placeholder="OWNER NAME">
        @error('owner_name')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="text" name="owner_mobile" placeholder="OWNER MOBILE">
        @error('owner_mobile')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="text" name="owner_email" placeholder="OWNER EMAIL">
        @error('owner_email')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="text" name="contact_name" placeholder="CONTACT NAME">
        @error('contact_name')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
    <div>
        <input type="text" name="contact_mobile" placeholder="CONTACT MOBILE">
        @error('contact_mobile')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>
      <div>
        <input type="text" name="contact_email" placeholder="CONTACT EMAIL">
        @error('contact_email')
            <p style="color: red">{{$message}}</p>
        @enderror
    </div>

    <div>
        <input type="submit" value="Update Company">
    </div>

   </form>
</x-layout>