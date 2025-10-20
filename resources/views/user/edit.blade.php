@section('title','User Update Page')
@extends('layouts.app')
@section('content')
    <div class="max-w-7xl mx-auto p-4">
        @if(session('success'))
            <x-alert type="green">User Updated Successfully!</x-alert>
        @endif

        <h1 class="text-3xl font-bold mb-6">Update New User</h1>

        @php
            $fields = [
                ['name'=>'username','label'=>'Username','type'=>'text','value'=>$user['username'],'placeholder'=>'Enter Username','formAttrs'=>['required'=>true]],
                ['name'=>'fullname','label'=>'Fullname','type'=>'text','value'=>$user['fullname'],'placeholder'=>'Fullname','formAttrs'=>['required'=>true]],
                ['name'=>'email','label'=>'Email','type'=>'email','value'=>$user['email'],'placeholder'=>'Email','formAttrs'=>['required'=>true]],
                ['name'=>'password','label'=>'Password','type'=>'password','placeholder'=>'Password','formAttrs'=>['required'=>true]],
                ['name'=>'password_confirmation','label'=>'Confirm Password','type'=>'password','placeholder'=>'Confirm Password','formAttrs'=>['required'=>true]],
                ['name'=>'role','label'=>'Role','type'=>'select','value'=>old('role','user'),'options'=>['user'=>'User','moderator'=>'Moderator','admin'=>'Admin']],
                ['name'=>'status','label'=>'Status','type'=>'select','value'=>old('status','active'),'options'=>['active'=>'Active','inactive'=>'Inactive']],
                ['name'=>'bio','label'=>'Bio','type'=>'textarea','value'=>$user['bio'],'rows'=>4],
            ];
        @endphp

        <x-dynamic-form :action="route('user.update',$user->id)" method="POST" :fields="$fields" submit-label="Update User" />
    </div>
@endsection
