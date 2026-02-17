@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            
            <div class="card">
              <div class="card-header bg-primary">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0 text-white">Categories</h4>
                        <div>
                            <strong class="text-white">Total Categories: 
                                <span class="badge text-white">
                                    {{ $categories->count() }}
                                </span>
                            </strong>
                        </div>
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
                            <input type="text" id="search" class="form-control" placeholder="Search name or email">
                        </div>
                        <div class="col-md-5 ms-auto ">
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                data-target="#category">New Category
                            </button>
                            <!-- Modal -->
                            <div class="modal fade" id="category" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Add Category</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="categoryForm" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="category_name" class="col-form-label">Category
                                                        Name</label>
                                                    <input type="text" name="category_name" id="category_name"
                                                        class="form-control" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="category_image" class="col-form-label">Category
                                                        Image</label>
                                                    <input type="file" name="category_image" id="category_image"
                                                        class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="responseMessage"></div>
                    <table class="table table-bordered">     
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Category Image</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $key => $category)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>

                                <td class="text-center">{{ $category->category_name }}</td>
                                <td class="text-center">
                                    @if($category->category_image)
                                    <img class=" rounded-0 img-fluid"
                                        src="{{ asset('uploads/categories/' . $category->category_image) }}" width="60">
                                    @else
                                    No Image
                                    @endif
                                </td>
                                <td>
                                    {{ $category->created_at->timezone('Asia/Dhaka')->format('d-m-Y h:i:s A') }}

                                </td>
                                {{-- <td>
                                   {{ $category->updated_at->timezone('Asia/Dhaka')->format('d-m-Y h:i:s A') }}
                                </td> --}}

                                <td>
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-primary btn-icon editBtn"
                                        data-id="{{ $category->id }}" data-name="{{ $category->category_name }}"
                                        data-image="{{ $category->category_image }}" data-toggle="modal"
                                        data-target="#categoryEdit">
                                        <i data-feather="check-square"></i>
                                    </button>


                                    <!-- Modal -->
                                    <div class="modal fade" id="categoryEdit" tabindex="-1">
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
                                    </div>

                                    <button type="button" class="btn btn-danger btn-icon">
                                        <i data-feather="box"></i>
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

    
    $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

    $(document).on('click', '.editBtn', function () {
        let id    = $(this).data('id');
        let name  = $(this).data('name');
        let image = $(this).data('image');

        $('#category_id').val(id);
        $('#name_update').val(name);

        if (image) {
            $('#blah').attr('src', "{{ asset('uploads/categories') }}/" + image);
        } else {
            $('#blah').attr('src', "{{ asset('uploads/categories/default.png') }}");
        }

        $('#image_update').val('');
    });


 $(document).on('submit', '#categoryEditForm', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('admin.category.update') }}",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function (res) {
            if (res.status === 'success') {
                $('#categoryEdit').modal('hide');
                $('#categoryEditForm')[0].reset()
                location.reload(); 
                 let notify = document.getElementById('responseMessage');
                notify.innerHTML = 'Category updated successfully';
            }
        },

        error: function(xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let errorHtml = '<div class="alert alert-danger"><ul>';
                $.each(errors, function(key, value) {
                    errorHtml += `<li>${value[0]}</li>`;
                });
                errorHtml += '</ul></div>';
                $('#responseMessage').html(errorHtml);
            } else {
                $('#responseMessage').html(
                    '<div class="alert alert-danger">Something went wrong</div>'
                );
            }
        }
    });
});

$(document).on('submit', '#categoryForm', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('category.store') }}",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function (res) {
            if (res.status === 'success') {
                $('#categoryEdit').modal('hide');
                location.reload();
                let notify = document.getElementById('responseMessage');
                notify.innerHTML = 'Category created successfully';


            }
        },

         error: function(xhr) {
            if (xhr.status === 422) {
                // validation errors
                let errors = xhr.responseJSON.errors;
                let errorHtml = '<div class="alert alert-danger"><ul>';

                $.each(errors, function(key, value) {
                    errorHtml += `<li>${value[0]}</li>`;
                });

                errorHtml += '</ul></div>';

                $('#responseMessage').html(errorHtml); // show in your div
            } else {
                $('#responseMessage').html(
                    '<div class="alert alert-danger">Something went wrong</div>'
                );
            }
        }
    });
});





</script>
@endsection