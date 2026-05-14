@props(['title' => 'FormValidation'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{$title}}</title>
</head>
<body>

<div class="p-6 text-gray-900">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

<header>
    <a href="{{route('create')}}">Create</a>
    <a href="{{route('retrieve')}}">Retrieve</a>
</header>
<br><br>
<div>
{{$slot}}
</div>
</body>
</html>
