<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Services\UserViewService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserViewController extends Controller
{
    protected $service;

    public function __construct(UserViewService $service)
    {
        $this->service = $service;
    }

    // List all users
    public function index()
    {
        $users = $this->service->getAllUsers();
        return view('users.index', compact('users'));
    }

    // Show create form
    public function create()
    {
        return view('users.create');
    }

    // Store new user
    public function store(StoreUserRequest $request)
    {
        $this->service->createUser($request->validated());
        return redirect()->route('users.view.index')->with('success', 'User created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $user = $this->service->getUserById($id);
        if (!$user) {
            return redirect()->route('users.view.index')->with('error', 'User not found!');
        }
        return view('users.edit', compact('user'));
    }

    // Update user
    public function update(StoreUserRequest $request, $id)
    {
        $user = $this->service->updateUser($id, $request->validated());
        if (!$user) {
            return redirect()->route('users.view.index')->with('error', 'User not found!');
        }
        return redirect()->route('users.view.index')->with('success', 'User updated successfully!');
    }

    
    public function destroy($id)
    {
        try {
            $this->service->deleteUser($id);
            return redirect()->route('users.view.index')->with('success', 'User deleted successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('users.view.index')->with('error', 'User not found.');
        } catch (\Exception $e) {
            return redirect()->route('users.view.index')->with('error', 'Failed to delete user.');
        }
    }

}
