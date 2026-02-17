@extends('layouts.dashboard')
@section('content')
    <div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            
            <div class="card">
              <div class="card-header bg-primary">
                    {{-- <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="mb-0 text-white">Categories</h4>
                        <div>
                            <strong class="text-white">Total Categories: 
                                <span class="badge text-white">
                                    {{ $categories->count() }}
                                </span>
                            </strong>
                        </div>
                    </div> --}}
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        
                        <div class="col-md-5 ms-auto ">
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                data-target="#color">+Add Color</button>
                            <!-- Modal -->
                            <div class="modal fade" id="color" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Add Category</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="colorStore">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label class="col-form-label">Color Name</label>
                                                    <input type="text" name="color_name" id="color_name" class="form-control" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-form-label">Color Code</label>
                                                    <input type="text" name="color_code" id="color_code"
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
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                data-target="#size">+Add Size</button>
                            <!-- Modal -->
                            <div class="modal fade" id="size" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Size Form</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="sizeStore">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label class="col-form-label">Size Name</label>
                                                    <input type="text" name="size_name" id="size_name" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
    </div>
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card inventory-card">
                <div class="card-header">
                    🎨 Color Inventory
                </div>
                <div class="card-body p-0">
                    <table class="table table-modern mb-0 text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Color</th>
                                <th>Code</th>
                                <th>Preview</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($colors as $key => $color)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <span class="badge-soft">
                                            {{ $color->color_name }}
                                        </span>
                                    </td>
                                    <td>{{ $color->color_code ?? 'N/A' }}</td>
                                    <td>
                                        @if($color->color_code)
                                            <span class="color-preview"
                                                style="background: {{ $color->color_code }}"></span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary action-btn">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger action-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No colors found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
    <div class="card inventory-card">
        <div class="card-header"
             style="background: linear-gradient(135deg,#1cc88a,#0f9d58)">
            📏 Size Inventory
        </div>
        <div class="card-body p-0">
            <table class="table table-modern mb-0 text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Size Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sizes as $key => $size)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <span class="badge-soft"
                                      style="background:#e6fff3;color:#0f9d58">
                                    {{ $size->size_name }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-success action-btn">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger action-btn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">No sizes found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

    </div>
</div>
@endsection
    
@section('script')
    <script>
    $(document).on('submit', '#colorStore', function(e){
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('color.store') }}",
            type: "POST",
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

                    $('#color').modal('hide');
                    $('#colorStore')[0].reset();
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

    $(document).on('submit', '#sizeStore', function(e){
        e.preventDefault();
        let formData = new FormData(this);
         $.ajax({
            url: "{{ route('size.store') }}",
            type: "POST",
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

                    $('#size').modal('hide');
                    $('#sizeStore')[0].reset();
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

    })

    </script>
@endsection
@section('style')
    <style>
    .inventory-card {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .inventory-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 45px rgba(0,0,0,0.12);
    }

    .inventory-card .card-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: #fff;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .table-modern thead {
        background: #f8f9fc;
        font-size: 13px;
        text-transform: uppercase;
    }

    .table-modern tbody tr {
        transition: background 0.25s ease;
    }

    .table-modern tbody tr:hover {
        background: #f1f4ff;
    }

    .color-preview {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 1px solid #ddd;
        display: inline-block;
    }

    .badge-soft {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        background: #eef2ff;
        color: #4e73df;
        font-weight: 600;
    }

    .action-btn {
        border-radius: 50%;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .action-btn:hover {
        transform: scale(1.1);
    }
</style>

@endsection