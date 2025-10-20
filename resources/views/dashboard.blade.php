@section('title','Dashboard')

@extends('layouts.app')

@section('content')
    <h1>This is dashboard page</h1>
    <p>Welcome to the dashboard!</p>
    <h3>NAME : {{$name}}</h3>
    <b>AGE : {{ $age }}</b>
    @foreach ($hobbies as $hobby)
        <li>{{ $hobby }}</li>
    @endforeach

    <div class="flex bg-amber-200 justify-between w-1/2 p-4 mt-4 mx-auto">
        <div><livewire:counter /></div>
        <div class="bg-amber-900">@livewire('counter')</div>
    </div>
    <div class="w-3/4 mx-auto">
        @livewire('search-box')
    </div>
@endsection