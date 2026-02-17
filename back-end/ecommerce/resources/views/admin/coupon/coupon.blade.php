@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">

    <!-- Add Coupon Button -->
    <div class="row mb-4">
        <div class="col-lg-12 d-flex justify-content-end">
            <button type="button" class="btn btn-primary shadow-sm" data-toggle="modal" data-target="#couponModal">
                + Add Coupon
            </button>
        </div>
    </div>

    <!-- Modal (Bootstrap 4 style) -->
    <div class="modal fade" id="couponModal" tabindex="-1" role="dialog" aria-labelledby="couponModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="couponModalLabel">Add Coupon</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="couponStore">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="coupon_name">Coupon Name</label>
                            <input type="text" name="coupon_name" id="coupon_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="discount">Discount</label>
                            <input type="number" name="discount" id="discount" class="form-control" placeholder="Enter discount value">
                        </div>
                        <div class="form-group">
                            <label for="coupon_type">Coupon Type</label>
                            <select name="coupon_type" id="coupon_type" class="form-control">
                                <option value="percent">Percent (%)</option>
                                <option value="fixed">Fixed Amount</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="expire_date">Expire Date</label>
                            <input type="date" name="expire_date" id="expire_date" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary shadow-sm">Save Coupon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Coupon Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    🎨 Coupons
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover text-center mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Coupon Name</th>
                                <th>Discount</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Expire Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($get_coupon as $sl => $coupon)
                            <tr>
                                <td>{{ $sl + 1 }}</td>
                                <td>{{ $coupon->code }}</td>
                                <td>{{ $coupon->type == 'percent' ? $coupon->discount.'%' : 'Tk '.$coupon->discount }}</td>
                                <td>{{ ucfirst($coupon->type) }}</td>
                                <td>
                                    <span class="badge {{ $coupon->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $coupon->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $coupon->expire_date ? \Carbon\Carbon::parse($coupon->expire_date)->format('d M, Y') : '-' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-toggle-status {{ $coupon->status ? 'btn-success' : 'btn-secondary' }}" data-id="{{ $coupon->id }}">
                                        {{ $coupon->status ? 'Deactivate' : 'Activate' }}
                                    </button>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($get_coupon->isEmpty())
                        <div class="p-3 text-center text-muted">No coupons available.</div>
                    @endif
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
    $(document).on('submit', '#couponStore', function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('coupon.store') }}",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function(res) {
            if (res.status === 'success') {
                // Hide the modal
                $('#couponModal').modal('hide');
                
                // Reset the form
                $('#couponStore')[0].reset();

                // Show SweetAlert notification
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: res.message || 'Coupon added successfully!',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });

                // Optionally reload table or page after a delay
                setTimeout(() => {
                    location.reload();
                }, 1500);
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
                $('#responseMessage').html('<div class="alert alert-danger">Something went wrong</div>');
            }
        }
    });
});
 </script>
    
@endsection

@section('style')
<style>
    .btn-toggle-status {
        min-width: 100px;
        font-weight: 500;
        transition: 0.3s;
    }
    .btn-toggle-status:hover {
        opacity: 0.8;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .modal-header {
        border-bottom: none;
    }
    .modal-footer {
        border-top: none;
    }
</style>
@endsection
