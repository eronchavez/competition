<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product Management System</title>
</head>
<body>

    <h1>
        Product Management System
    </h1>

    <main>
        <h2>Verify: </h2>
        <form action="{{ url('/verifyGTINs') }}" method="POST">
            @csrf
            <textarea name="gtins" id="" cols="30" rows="10">

            </textarea>
            <input type="submit" name="Verify GTINS">

        </form>
    </main>
    
</body>
</html>