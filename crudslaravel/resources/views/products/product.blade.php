 @extends('layouts.app')


@section('productTable')


        <h1 class="text-center m-5">products list</h1>
        <!-- Button to Open Modal -->
        <div class="text-end mb-3 me-5">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductModal">
                + Add Product
            </button>
        </div>



<table class="table mt-5">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price (DZD)</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $p)
                <tr>
                    <td>{{ $p?->id }}</td>
                    <td>{{ $p?->name }}</td>
                    <td>{{ number_format($p?->price, 2) }}</td>
                    <td>{{ $p?->description }}</td>
                    <td>

                      <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $p->id }}">
    Edit
</button>

<div class="modal fade" id="editModal{{ $p->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $p->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('products.update', $p->id) }}">
      @csrf
      @method('PATCH')

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel{{ $p->id }}">Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="form-group mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $p->name }}" class="form-control" required>
          </div>
          <div class="form-group mb-3">
            <label>Price</label>
            <input type="number" name="price" value="{{ $p->price }}" class="form-control" required>
          </div>
          <div class="form-group mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $p->description }}</textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

                        <form action="{{route('products.destroy',$p->id)}}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
               @empty
                <tr>
                    <td colspan="5" class="text-center">No products found.</td>
                </tr>
        @endforelse
    </tbody>
</table>




        <!-- Modal -->
<div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <form action="{{route('products.store')}}" method="POST">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title" id="createProductLabel">New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="productName" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" required>
          </div>

          <div class="mb-3">
            <label for="productPrice" class="form-label">Price (DZD)</label>
            <input type="number" step="0.01" class="form-control" name="price" required>
          </div>

          <div class="mb-3">
            <label for="productDescription" class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="3"></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Save Product</button>
        </div>

      </form>

    </div>
  </div>
</div>



<!-- Modal  update-->


@endsection
