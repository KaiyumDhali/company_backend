@extends('layouts.app')
@section('title', 'products-edit')

@section('content')

<main>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid d-flex justify-content-center align-items-center" style="min-height: 100vh;">
                <div class="col-md-8">
                    <div class="card border-0 shadow-lg rounded-4">
                        <div class="card-body p-5">
                            <h2 class="mb-4 text-center fw-bold text-primary">
                                <i class="bx bx-box"></i> Update Product
                            </h2>

                            <!-- Success Message -->
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <!-- Error Messages -->
                            @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <!-- Update Product Form -->
                            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                                @csrf
                                @method('PUT')

                                <div class="row g-4">

                                    {{-- Existing Images --}}
                                    <div class="col-12 text-center">
                                        @if($product->images)
                                            @foreach(explode(',', $product->images) as $img)
                                                <img src="{{ asset('storage/' . $img) }}" alt="Product Image" class="img-thumbnail mb-2" style="height:150px;">
                                            @endforeach
                                        @endif
                                    </div>

                                    {{-- Upload New Images --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            <i class="bx bx-upload"></i> Product Images <span class="text-muted">(optional, multiple)</span>
                                        </label>
                                        <input type="file" class="form-control shadow-sm" name="images[]" multiple>
                                    </div>

                                    {{-- Product Name --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            <i class="bx bx-text"></i> Product Name
                                        </label>
                                        <input type="text" class="form-control shadow-sm" name="name" value="{{ $product->name }}" placeholder="Enter product name">
                                    </div>

                                    {{-- Category Select --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            <i class="bx bx-category"></i> Product Category
                                        </label>
                                        <select class="form-control shadow-sm" name="category_id">
                                            <option value="">-- Select Category --</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Or add new category below</small>
                                        <input type="text" name="new_category" class="form-control mt-1 shadow-sm" placeholder="Enter new category">
                                    </div>
<!-- Product Status -->
<div class="col-md-6">
    <label class="form-label fw-semibold d-block mb-2">
        <i class="bx bx-check-circle"></i> Product Status
    </label>

    <div class="form-check form-check-inline">
        <input
            class="form-check-input"
            type="radio"
            name="status"
            id="statusActive"
            value="1"
            {{ $product->status == 1 ? 'checked' : '' }}
        >
        <label class="form-check-label" for="statusActive">Show in Home Page</label>
    </div>

    <div class="form-check form-check-inline">
        <input
            class="form-check-input"
            type="radio"
            name="status"
            id="statusInactive"
            value="0"
            {{ $product->status == 0 ? 'checked' : '' }}
        >
        <label class="form-check-label" for="statusInactive">Do Not Show</label>
    </div>
</div>



                                    {{-- Product Description --}}
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">
                                            <i class="bx bx-detail"></i> Product Description
                                        </label>
                                        <textarea class="form-control shadow-sm" rows="3" name="description" placeholder="Write a short description...">{{ $product->description }}</textarea>
                                    </div>

                                    {{-- Product Features --}}
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">
                                            <i class="bx bx-list-check"></i> Product Features
                                        </label>
                                        <div id="features-wrapper">
                                            @foreach($product->features as $feature)
                                                <div class="input-group mb-2">
                                                    <input type="text" class="form-control" name="features[]" value="{{ $feature->feature }}" placeholder="Enter feature">
                                                    <button class="btn btn-danger remove-feature" type="button">Remove</button>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-secondary mt-2" id="add-feature">Add Feature</button>
                                    </div>

                                </div>

                                <div class="row pt-4">
                                    <div class="col-12 d-flex justify-content-end gap-2">
                                        <a href="{{ route('products.list') }}" class="btn btn-secondary w-md">Back</a>
                                        <button type="submit" class="btn btn-primary w-md">
                                            <i class="bx bx-save"></i> Update Product
                                        </button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- Feature Add/Remove Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function(){
        let wrapper = document.getElementById('features-wrapper');
        document.getElementById('add-feature').addEventListener('click', function(){
            let div = document.createElement('div');
            div.classList.add('input-group', 'mb-2');
            div.innerHTML = `<input type="text" class="form-control" name="features[]" placeholder="Enter feature">
                             <button class="btn btn-danger remove-feature" type="button">Remove</button>`;
            wrapper.appendChild(div);
        });

        wrapper.addEventListener('click', function(e){
            if(e.target.classList.contains('remove-feature')){
                e.target.parentElement.remove();
            }
        });
    });
</script>

@endsection
