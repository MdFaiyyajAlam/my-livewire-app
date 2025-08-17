<div wire:init='loadCategories'>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <form wire:submit.prevent="submit">



        @session('error')

        <div class="alert alert-danger">{{ $value }}</div>
        @endsession()

        <div class="mb-2">
            <label for="">Category</label>
            <select wire:model="category" class="form-control" wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-2">
            <label for="">Name</label>
            <input type="text" name="name" placeholder="Enter your name" class="form-control" wire:model='name' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'>
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-2">
            <label for="">Price</label>
            <input type="number" name="price" placeholder="Enter price" class="form-control" wire:model='price' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'>
            @error('price')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-2">
            <label for="">Description</label>
            <textarea name="description" placeholder="Enter description" class="form-control" wire:model='description' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'></textarea>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="row">
            <div class="col">
                <div class="mb-3">
                    <label for="">Status:- </label>
                    <label for=""><input type="radio" name="status" id="status" value="active" wire:model='status' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'> Active</label>
                    <label for=""><input type="radio" name="status" id="status" value="inactive" wire:model='status' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'> Inactive</label>
                </div>
            </div>
            <div class="col">
                 <div class="mb-3">
                    <label for="">Vendor:- </label>
                    <label for=""><input type="checkbox" name="vendor" id="vendor" value="vendor_1" wire:model='vendor' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'> Vendor 1</label>
                    <label for=""><input type="checkbox" name="vendor" id="vendor" value="vendor_2" wire:model='vendor' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'> Vendor 2</label>
                </div>
            </div>
        </div>

        <div class="mb-2">
            <label for="featured_product">
                <input type="checkbox" name="isFeatured" id="featured_product" class="form-check" wire:model.live='isFeatured'> Is this Featured Product ?
            </label>
        </div>

        @if ($isFeatured)
            <div class="mb-2" wire:transition.origin.top>
                <label for="">Reason of Featured Product: </label>

                <input type="text" name="reson" id="" class="form-control" wire.model='reson' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'>
                <small>Lorem ipsum dolor sit amet consectetur adipisicing elit. Distinctio dolorum officiis voluptatibus mollitia, incidunt sint aut ut, rem, harum quod ab omnis? Cum, esse nobis ut pariatur ipsam velit inventore!</small>
                @error('reson')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        @endIf
        @if ($isFeatured)
            <div class="mb-2" wire:transition.origin>
                <label for="">Reason of Featured Product: </label
            </div>


        @endif

        <div class="row">
            <div class="col">
                <div class="mb-2">
                    <label for="">Image</label>
                    <input type="file" name="image" class="form-control" wire:model='image' wire:dirty.class='is-invalid' wire:dirty.class.remove='is-valid'>
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="col">
                <div class="mb-2">
                    <label for="">Photo Preview</label>
                    @if ($image)
                        <img src="{{ $image->temporaryUrl() }}" alt="" class="img-fluid " width="400px">
                    @endif
                </div>
            </div>
        </div>

        <div class="mb-2">
            <button class="btn btn-primary " type="submit " wire:loading.attr="disabled">Submit</button>
            <button class="btn btn-danger" type="button" wire:click.prevent="resetForm">Reset</button>
        </div>

        <div wire:loading>
            Product is being created...
        </div>

        <div wire:dirty>Unsave Data</div>

    </form>

    <hr>
    <h3>Products</h3>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Id</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->description }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="" class="img-fluid"
                            width="40px">
                    </td>
                    <td>
                        <button wire:click="download('{{ $product->image }}')" class="btn btn-success btn-sm">
                            Download
                        </button>
                    </td>

                    <script>
                        document.addEventListener('open-url', e => window.open(e.detail.url, '_blank'));
                    </script>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
</div>
