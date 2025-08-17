<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;
    public $search = '';
    #[Url]

    protected $paginationTheme = 'bootstrap';
    public function render()
    {
        return view('livewire.users',[
            'users' => User::where('name', "LIKE", "%{$this->search}%")->paginate(10)
        ]);
    }

    public function loadUsers(){
        $this->users = User::where('name', "LIKE", "%{$this->search}%")->paginate(10);
    }

    public function changeStatus($id){
        $user = User::find($id);
        $user->status = $user->status == 'active' ? 'inactive' : 'active';
        $user->save();

    }

    public function delete($id)
    {
        User::find($id)->delete();

    }
}
