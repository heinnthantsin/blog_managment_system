@section('title','User Create Page')
@extends('layouts.app')
@section('content')
    <div class="max-w-7xl mx-auto p-4">
        @if(session('success'))
            <x-alert type="green">User Created Successfully!</x-alert>
        @endif

        <h1 class="text-3xl font-bold mb-6">Create New User</h1>

        @php
            $fields = [
                ['name'=>'username','label'=>'Username','type'=>'text','value'=>old('username'),'placeholder'=>'Enter Username','formAttrs'=>['required'=>true]],
                ['name'=>'fullname','label'=>'Fullname','type'=>'text','value'=>old('fullname'),'placeholder'=>'Fullname','formAttrs'=>['required'=>true]],
                ['name'=>'email','label'=>'Email','type'=>'email','value'=>old('email'),'placeholder'=>'email','formAttrs'=>['required'=>true]],
                ['name'=>'password','label'=>'Password','type'=>'password','placeholder'=>'password','formAttrs'=>['required'=>true]],
                ['name'=>'password_confirmation','label'=>'Confirm Password','type'=>'password','placeholder'=>'confirm password','formAttrs'=>['required'=>true]],
                ['name'=>'role','label'=>'Role','type'=>'select','value'=>old('role','user'),'options'=>['user'=>'User','moderator'=>'Moderator','admin'=>'Admin']],
                ['name'=>'status','label'=>'Status','type'=>'select','value'=>old('status','active'),'options'=>['active'=>'Active','inactive'=>'Inactive']],
                ['name'=>'bio','label'=>'Bio','type'=>'textarea','value'=>old('bio'),'rows'=>4],
            ];
        @endphp

        <x-dynamic-form :action="route('user.create')" method="POST" :fields="$fields" submit-label="Create User" />
    </div>
@endsection
