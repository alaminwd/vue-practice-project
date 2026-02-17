@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mt-3 ms-auto">
        <!-- Extra large modal -->
        <div class="col-lg-4">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target=".addproduct">+Add Product</button>
            <div class="modal fade addproduct" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Form Grid</h6>
                                    <form id="productStore" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label class="control-label">Select Category</label>
                                                    <select name="category_id" class="form-control category_id" id="category_id">
                                                        <option value="">Select category</option>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label class="control-label">Select Subcategory</label>
                                                    <select name="subcategory_id" id="subcategory" class="form-control">
                                                        <option value="">select subcategory</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Product Name</label>
                                                    <input type="text" class="form-control" name="product_name" placeholder="Enter product name">
                                                </div>
                                            </div>

                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label class="control-label">Tags</label>
                                                    <select class="form-control js-example-basic-multiple" name="tag_id[]" multiple>
                                                        @foreach ($tags as $tag)
                                                            <option value="{{ $tag->id }}">{{ $tag->tag_name }}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>

                                            <div class="col-sm-5">
                                                <div class="form-group">
                                                    <label class="control-label">Short Description</label>
                                                    <input type="text" class="form-control" name="short_desp" placeholder="Short description">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="control-label">Long Description</label>
                                                    <textarea name="long_desp" id="summernote" class="form-control"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label">Preview Image</label>
                                                    <input type="file" name="preview" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label">Gallery Images</label>
                                                    <input type="file" name="gallery[]" class="form-control" multiple>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6 m-auto">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-primary mt-5 w-100">
                                                        Submit Form
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addTag">+Add Tag</button>
                <!-- Modal -->
                <div class="modal fade" id="addTag" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Tag</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                            <form action="" id="tagForm">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Tag Name</label>
                                        <input type="text" name="tag_name" id="tag_name" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
        </div>
       <div class="col-lg-8">
            <div class="row">

                <div class="col-md-4 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon bg-category">
                            <i class="fas fa-folder"></i>
                        </div>
                        <div class="stats-number">
                            {{ $categories->count() }}
                        </div>
                        <div class="stats-title">
                            Categories
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon bg-subcategory">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <div class="stats-number">
                            {{ $subcategories->count() }}
                        </div>
                        <div class="stats-title">
                            Subcategories
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon bg-product">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stats-number">
                            {{ $products->count() }}
                        </div>
                        <div class="stats-title">
                            Products
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="row">
          <div class="col-lg-12">
            
            <div class="card">
              <div class="card-header bg-primary">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0 text-white">Products List</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select id="perPage" class="form-control">
                                <option value="20">20</option>
                                <option value="30">30</option>
                                <option value="50">50</option>
                            </select>
                        </div>

                        <div class="col-md-4 ms-auto">
                            <input type="text" id="search" class="form-control" placeholder="Search product name or Product SKU">
                        </div>
                        
                    </div>
                    <div id="responseMessage"></div>
                    <table class="table table-bordered">     
                        <thead>
                            <tr class="text-center">
                                <th>#sl</th>
                                <th>Preview Image</th>
                                <th>Product Name</th>
                                <th>Product SKU</th>
                                <th>Category Name</th>
                                <th>Subcategory</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $key => $product)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td class="text-center">
                                    @if($product->preview)
                                        <img class="rounded-0 img-fluid"
                                            src="{{ asset($product->preview) }}" width="60" alt="{{ $product->product_name }}">
                                    @else
                                        No Image
                                    @endif
                                </td>

                                <td class="text-center">{{ $product->product_name  }}</td>
                                <td class="text-center">{{ $product->sku   }}</td>
                                <td class="text-center">{{ $product->category->category_name  }}</td>
                                <td class="text-center">{{ $product->subcategory->subcategory  }}</td>
                                
                                <td>
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-primary btn-icon editBtn"
                                        data-id="{{ $product->id }}" data-name="{{ $product->product_name }}"
                                        data-image="{{ $product->preview }}" data-toggle="modal"
                                        data-target="#categoryEdit">
                                        <i data-feather="check-square"></i>
                                    </button>

                                    <!-- Modal -->
                                    {{-- <div class="modal fade" id="categoryEdit" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Category Edit</h5>
                                                    <button type="button" class="close"
                                                        data-dismiss="modal">&times;</button>
                                                </div>

                                                <form id="categoryEditForm" enctype="multipart/form-data">
                                                    @csrf
                                                    <input type="hidden" name="id" id="category_id">

                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label class="text-start-important">Category Name</label>
                                                            <input type="text" name="name" id="name_update"
                                                                class="form-control" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Category Image</label>
                                                            <input type="file" name="image" id="image_update"
                                                                class="form-control"
                                                                onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">
                                                            <img id="blah" class="img-fluid w-30 h-30 rounded-0"
                                                                src="{{ asset('uploads/categories/' . $category->category_image) }}">


                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save
                                                            changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div> --}}
                                
                                    <a href="{{ route("product.inventory", $product->id) }}" class="btn btn-danger btn-icon">
                                      <i class="fas fa-boxes" title="inventory"></i>
                                    </a>
                                  
                                    <button type="button" class="btn btn-danger btn-icon">
                                       <i data-feather="trash-2"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div id="pagination-links"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')

<script>

    $(document).on('submit', '#productStore', function(e){
        e.preventDefault();

        let formData =  new FormData(this);
        $.ajax({
            url: "{{ route('product.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,

             success: function (res) {
            if (res.status === 'success') {
                 Swal.fire({
                    icon: 'success',
                    title: res.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
                $('#addproduct').modal('hide');
                 $('#productStore')[0].reset();
            
            }
        },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $('#responseMessage').html(
                        `<div class="alert alert-danger">${xhr.responseJSON.message}</div>`
                    );
                }
            }
        });
    });
   
$(document).ready(function() {
    $('.js-example-basic-multiple').select2({
        placeholder: "select tags",
        allowClear: true,
        width: '100%'
    });
});
    
    $('#summernote').summernote();
   

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
   
    
$(document).on('submit', '#tagForm', function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('add.tag') }}",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function (res) {
            if (res.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: res.message,
                    timer: 2000,
                    showConfirmButton: false
                });

                $('#addTag').modal('hide');
                $('#tagForm')[0].reset();
            }
        },

        error: function(xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let errorText = '';

                $.each(errors, function(key, value) {
                    errorText += value[0] + '\n';
                });

                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: errorText
                });

            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Something went wrong. Please try again.'
                });
            }
        }
    });
});

$(document).ready(function() {
    // Initialize Select2
    $('.js-example-basic-multiple').select2({
        placeholder: "Select tags",
        allowClear: true,
        width: '100%'
    });

    // Dynamic Subcategory
    $(document).on('change', '.category_id', function() {
        var category_id = $(this).val();
        if(category_id == '') {
            $('#subcategory').html('<option value="">Select subcategory</option>');
            return;
        }

        $.ajax({
            url: '/getSubcategory',
            type: 'POST',
            data: {
                category_id: category_id,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {
                $('#subcategory').html(data);
            }
        });
    });

});




</script>
@endsection
@section('style')
    <style>
        .panel-heading{
            background: lightyellow !important;
        }
    </style>
    <style>
    .stats-card {
        background: linear-gradient(135deg, #ffffff, #f8f9fa);
        border-radius: 14px;
        padding: 14px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.35s ease;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    }

    .stats-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin: 0 auto 12px;
        color: #fff;
    }

    .bg-category { background: linear-gradient(135deg, #4e73df, #224abe); }
    .bg-subcategory { background: linear-gradient(135deg, #1cc88a, #0f9d58); }
    .bg-product { background: linear-gradient(135deg, #f6c23e, #dda20a); }

    .stats-number {
        font-size: 26px;
        font-weight: 700;
        margin: 0px 0;
        animation: countUp 1.5s ease-out;
    }

    .stats-title {
        font-size: 13px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #6c757d;
    }

    @keyframes countUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stats-card::after {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        background: rgba(0,0,0,0.03);
        border-radius: 50%;
        top: -40px;
        right: -40px;
    }
</style>
@endsection
