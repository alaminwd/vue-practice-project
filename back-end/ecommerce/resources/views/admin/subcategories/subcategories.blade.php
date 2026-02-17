@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <!-- Counters -->
                        <div class="d-flex gap-4">
                            <strong class="text-white fs-5">
                                Total Categories:
                                <span class="badge bg-white text-dark px-3 py-2 ms-2">
                                    {{ $categories->count() }}
                                </span>
                            </strong>

                            <strong class="text-white fs-5">
                                Total Subcategories:
                                <span class="badge bg-white text-dark px-3 py-2 ms-1">
                                {{ $categories->sum(fn($cat) => $cat->subcategories->count()) }}
                            </span>

                            </strong>
                        </div>

                        <!-- Response Message -->
                        <div id="responseMessage"></div>

                        <!-- Button -->
                        <button class="btn btn-light fw-semibold" data-toggle="modal" data-target="#subcategory">
                            + Add Subcategory
                        </button>
                         <div class="modal fade" id="subcategory" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Add Subcategory</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="subcategoryForm" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="category_id" class="col-form-label">Select Category</label>
                                                    <select name="category_id" id="">
                                                        <option value="">select category</option>
                                                        @foreach ($categories as $category )
                                                             <option value="{{ $category->id }}" >{{ $category->category_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="subcategory_name" class="col-form-label">Subcategory
                                                        Name</label>
                                                    <input type="text" name="subcategory_name" id="subcategory_name"
                                                        class="form-control" required>
                                                </div>
                                                <div class="form-group">
                                                    <label for="category_image" class="col-form-label">Subcategory Image</label>
                                                    <input type="file" name="subcategory_image" id="subcategory_image"
                                                        class="form-control">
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

             
            </div>
        </div>
    </div>
    <div class="row mt-3">
    @foreach ($categories as $category)
        <div class="col-lg-4 mb-3" id="subcategoryWrapper">
            <div class="card shadow-sm h-auto">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $category->category_name }}</h5>
                </div>

                <div class="card-body p-0">
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr class="text-center">
                                <th>SL</th>
                                <th>Subcategory</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           @forelse ($category->subcategories as $sl => $subcategory)
                            <tr class="text-center">
                                <td>{{ $sl + 1 }}</td>
                                <td>{{ $subcategory->subcategory }}</td>
                                <td>
                                    @if ($subcategory->subcategory_image)
                                        <img src="{{ asset('uploads/subcategories/'.$subcategory->subcategory_image) }}" width="40">
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Button trigger modal -->
                                    <button type="button" class="btn btn-primary editBtn" data-toggle="modal" data-target="#editmodal"
                                        data-id="{{$subcategory->id }}"
                                        data-category="{{$subcategory->category_id }}"
                                        data-subcategory="{{ $subcategory->subcategory }}"
                                        data-image="{{ $subcategory->subcategory_image }}"
                                    >
                                    Edit
                                    </button>
                                    <!-- Modal -->
                                    <div class="modal fade" id="editmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="card-body w-100 text-left">
                                                   <form id="editForm" enctype="multipart/form-data">
                                                        @csrf

                                                        <input type="hidden" name="subcategory_id" id="subcategory_id">

                                                        <div class="form-group">
                                                            <label>Select Category</label>
                                                            <select name="category_id" id="edit_category_id" class="form-control">
                                                                @foreach($categories as $category)
                                                                    <option value="{{ $category->id }}">
                                                                        {{ $category->category_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Subcategory</label>
                                                            <input type="text" class="form-control" name="subcategory_name" id="editsubcategory">
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Subcategory Image</label>
                                                            <input type="file" class="form-control" name="subcategory_image" id="editsubcategoryimage">
                                                            <img id="blah" width="80" class="mt-2">
                                                        </div>

                                                        <div class="form-group text-end">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                        </div>
                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No subcategory found</td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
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
    
$(document).on('submit', '#subcategoryForm', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('subcategory.store') }}",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function (res) {
            if (res.status === 'success') {
                alert(res.message);
                $('#subcategoryForm')[0].reset();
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

$(document).on('click', '.editBtn', function () {

    let id = $(this).data('id');
    let category_id = $(this).data('category');
    let subcategory = $(this).data('subcategory');
    let subcategory_image = $(this).data('image');

    $('#subcategory_id').val(id);
    $('#editsubcategory').val(subcategory);
    $('#edit_category_id').val(category_id);


    if (subcategory_image) {
        $('#blah').attr(
            'src',
            "{{ asset('uploads/subcategories') }}/" + subcategory_image
        );
    } else {
        $('#blah').attr(
            'src',
            "{{ asset('uploads/subcategories/default.png') }}"
        );
    }

    $('#editsubcategoryimage').val('');
});

$(document).on('submit', '#editForm', function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('subcategory.update') }}",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function (res) {
            if (res.status === 'success') {
                // alert(res.message);
            
                Swal.fire({
                    icon: 'success',
                    title: res.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });

                $('#editForm')[0].reset();
                $('#editmodal').modal('hide');
               $('#subcategoryWrapper').load(location.href + ' #subcategoryWrapper > *');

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



</script>
@endsection