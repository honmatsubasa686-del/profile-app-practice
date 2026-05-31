<h1>Hello{{ $name }}</h1>
<p>{{ $name }}</p>

<ul>
@foreach ($hobbies as $hobby)
    <li>{{ $hobby }}</li>
@endforeach
</ul>