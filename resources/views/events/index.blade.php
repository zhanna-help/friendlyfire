<!DOCTYPE html>
<html>
<head>
    <title>Events List</title>
</head>
<body>
    <h1>List of events</h1>

    @if (count($events) > 0)
        <ul>
            @foreach ($events as $event)
                <li>{{ $event->title }}</li>
            @endforeach
        </ul>
    @else
        <p>No events yet</p>
    @endif

</body>
</html>