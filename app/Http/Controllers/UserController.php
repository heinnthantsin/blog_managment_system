<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{

    public function show(){
        $users = User::all();
        return view('user.show',compact('users'));
    }

    public function index()
    {
        //  $fields = [
        //     ['name' => 'username', 'label' => 'Username', 'type' => 'text', 'placeholder' => 'Enter username'],
        //     ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
        //     ['name' => 'password', 'label' => 'Password', 'type' => 'password'],
        //     ['name' => 'password_confirmation', 'label' => 'Confirm Password', 'type' => 'password'],
        //     ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['user' => 'User', 'admin' => 'Admin']],
        //     ['name' => 'bio', 'label' => 'Bio', 'type' => 'textarea'],
        // ];
        return view('user.index');
    }

    
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin,moderator',
            'status' => 'required|in:active,inactive,suspended',
            'bio' => 'nullable|string',
        ]);
        User::create([
            'username' => $validatedData['username'],
            'fullname' => $validatedData['fullname'],
            'email' => $validatedData['email'],
            'password' => \Hash::make($validatedData['password']),
            'role' => $validatedData['role'],
            'status' => $validatedData['status'],
            'bio' => $validatedData['bio'] ?? null,
        ]);

        $users = User::all();
        dd($users);
        return redirect()->route('user.list',[$users=>$users])->with('success', 'User created successfully!');
    }

    public function edit($id)
    {
        $user = $this->findUserById($id);
        $fields = [
            ['name' => 'username', 'label' => 'Username', 'type' => 'text', 'value' => $user->username],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email],
            ['name' => 'password', 'label' => 'Password', 'type' => 'password'],
            ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['user' => 'User', 'admin' => 'Admin'], 'value' => $user->role],
            ['name' => 'bio', 'label' => 'Bio', 'type' => 'textarea',  'value' => $user->bio],
        ];
        return view('user.edit', compact('fields', 'user'));
    }

    public function update(Request $request, $id)
    {
        $user = $this->findUserById($id);
        if($user) {
            $validatedData = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' .$user->id,
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' .$user->id,
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin,moderator',
            'status' => 'required|in:active,inactive,suspended',
            'bio' => 'nullable|string',
        ]);
        $user->update([
            'username' => $validatedData['username'],
            'fullname' => $validatedData['fullname'],
            'email' => $validatedData['email'],
            'password' => \Hash::make($validatedData['password']),
            'role' => $validatedData['role'],
            'status' => $validatedData['status'],
            'bio' => $validatedData['bio'] ?? null,
        ]);
            return redirect()->route('user.edit-form', ['id' => $id])->with('success', 'User updated successfully!');
        }
    }

    public function destroy($id)
    {
        $user = $this->findUserById($id);
        if ($user) {
            $user->delete();
            return redirect()->route('user.list')->with('success', 'User deleted successfully!');
        }
        return redirect()->route('user.list')->with('error', 'User not found.');
    }

    private function findUserById($id)
    {
        return User::findOrFail($id);
    }
}
