@extends('layouts.admin')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold">
        Dashboard Manager / GM
    </h1>

    <p class="mt-2 text-gray-600">
        Selamat datang, {{ auth()->user()->name }}.
    </p>

</div>

@endsection
