<div wire.init='loadCategories'>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Created At</th>
                <th>Updated At</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->created_at->format('d-m-Y') }}</td>
                <td>{{ $category->updated_at->format('d-m-Y') }}</td>
                <td>
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="40px" height="40px">
                </td>

                <td></td>

            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $categories->links() }}
</div>
