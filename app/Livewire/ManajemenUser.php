<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class ManajemenUser extends Component
{
    public $users;
    public $roles;
    public $userId;
    public $name;
    public $email;
    public $password;
    public $role;
    public $showModal = false;
    public $isEdit = false;

    public function mount()
    {
        $this->loadUsers();
        $this->roles = Role::whereNotIn('name', ['owner'])->get();
    }

    public function loadUsers()
    {
        $this->users = User::with('roles')
            ->whereDoesntHave('roles', fn($q) => $q->where('name', 'owner'))
            ->get();
    }

    public function openModal()
    {
        $this->reset(['userId', 'name', 'email', 'password', 'role']);
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->roles->first()?->name;
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email' . ($this->isEdit ? ',' . $this->userId : ''),
            'role' => 'required|string|exists:roles,name',
        ];

        if (!$this->isEdit) {
            $rules['password'] = 'required|min:6';
        }

        $this->validate($rules);

        if ($this->isEdit) {
            $user = User::findOrFail($this->userId);
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);
            if ($this->password) {
                $user->update(['password' => Hash::make($this->password)]);
            }
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);
        }

        $user->syncRoles([$this->role]);
        $this->showModal = false;
        $this->loadUsers();
    }

    public function delete($id)
    {
        User::findOrFail($id)->delete();
        $this->loadUsers();
    }

    public function render()
    {
        return view('livewire.manajemen-user');
    }
}