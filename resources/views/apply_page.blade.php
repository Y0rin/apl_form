<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/Applyform.css') }}">
</head>
<body>
<div class="button-container">
    <form action="{{ route('customer-profile-form') }}" method="GET" style="display:inline;">
        <button type="submit" class="btn btn-primary">Apply</button>
    </form>
</div>
</form>

</body>
</html>
