@extends ('layouts.head')   

@secion (main-content)
    <h1>
        @foreach ($restorants as $restorant)
            <div>
                {{ $restorant->name}} {{ $restorant->price}} {{ $restorant ->rating}}
            </div>
        @endforeach
    </h1>
@endsection