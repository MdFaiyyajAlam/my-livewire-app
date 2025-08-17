<div wire:init='loadUsers' wire:poll.10s='loadUsers'>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    <div class="mb-2">
        <input type="text" name="search" id="search" class="form-control" placeholder="Search" wire:model='"search' wire:keyup="set('search', $event.target.value)">
    </div>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Delete</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <button wire:click="delete({{ $user->id }})" wire:confirm="Are you sure want to remove this user?" class="btn btn-danger btn-sm">X</button>
                    </td>
                    <th>
                        @if ($user->status == 'active')
                        <button wire:click="changeStatus({{ $user->id }})" class="btn btn-success btn-sm">Active</button>
                        @else
                        <button wire:click="changeStatus({{ $user->id }})" class="btn btn-danger btn-sm">Inactive</button>
                        @endif
                    </th>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->links() }}
</div>
