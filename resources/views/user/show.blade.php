@section('title','User List Page')
@extends('layouts.app')
@section('content')
    <div class="max-w-7xl mx-auto p-4">
       @section('PageTitle',"User List")
       @livewire('user-list')
    </div>
@endsection
