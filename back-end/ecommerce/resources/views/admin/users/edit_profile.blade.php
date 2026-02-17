@extends('layouts.dashboard')

@section('style')
   <style>
        .passdiv{
            position: relative;
        }
        #changesIcon {
            position: absolute;
            top: 75%;
            right: 15px;
            transform: translateY(-50%);
        }
   </style>
@endsection

@section('content')
    <div class="container-fluid">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Forms</a></li>
                <li class="breadcrumb-item active" aria-current="page">Advanced Elements</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-4">
                <div class="card rounded">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="card-title mb-0">About</h6>
                           
                        </div>
                         <div class="mt-3">
                            <label class="tx-11 font-weight-bold mb-0 text-uppercase">Name:</label>
                            <p class="text-muted">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="mt-3">
                            <label class="tx-11 font-weight-bold mb-0 text-uppercase">Email:</label>
                            <p class="text-muted">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="mt-3">
                            <label class="tx-11 font-weight-bold mb-0 text-uppercase">Phone:</label>
                            <p class="text-muted">0{{ Auth::user()->phone }}</p>
                        </div>
                        <div class="mt-3">
                            <label class="tx-11 font-weight-bold mb-0 text-uppercase">Joined:</label>
                            <p class="text-muted">{{ \Carbon\Carbon::parse(Auth::user()->created_at)->format('d M Y') }}</p>
                        </div>
                        <div class="mt-3">
                            <label class="tx-11 font-weight-bold mb-0 text-uppercase">Profile:</label>

                            <img
                                src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('default-avatar.png') }}"
                                width="120"
                                alt="Profile Image"
                            >
                        </div>


                       
                    </div>
                </div>
            </div>
            <div class="col-lg-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">update your profile</h4>
                         <div id="responseMessage"></div>
                        <form id="editProfileForm" class="cmxform" method="POST" enctype="multipart/form-data">
                            @csrf
                            <fieldset>
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input id="name" class="form-control" name="name" type="text" value="{{ Auth::user()->name }}">
                                </div>

                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input id="email" class="form-control" name="email" type="email" value="{{Auth::user()->email }}">
                                </div>

                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input id="phone" class="form-control" name="phone" type="text" value="0{{ Auth::user()->phone }}">
                                </div>

                                <div class="form-group passdiv">
                                    <label for="password">Password</label>
                                    <input id="password" class="form-control" name="password" type="password">
                                    <i id="changesIcon" class="far fa-eye-slash"></i>
                                </div>

                                <div class="form-group">
                                    <label for="confirm_password">Confirm Password</label>
                                    <input id="confirm_password" class="form-control" name="confirm_password" type="password">
                                </div>

                                <div class="form-group">
                                    <label>Photo</label>
                                    <input id="photo" class="form-control" name="photo" type="file">
                                </div>

                                <button class="btn btn-primary" type="submit">Save</button>
                            </fieldset>
                        </form>

                       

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

    let icon = document.getElementById("changesIcon");
    let password = document.getElementById("password");

    icon.onclick = function(){
        if(password.type == 'password'){
            password.type = "text";
            icon.setAttribute('class', "far fa-eye")
        }
        else{
            password.type = 'password'
            icon.setAttribute('class', "far fa-eye-slash")
        }
    }

    $(document).on('submit', '#editProfileForm', function(e){
    e.preventDefault();

    let form = $(this);
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{ route('admin.profile.update') }}",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response){
            $('#responseMessage').html(
                `<div class="alert alert-success">${response.message}</div>`
            );
            form.find('#password, #confirm_password').val('');
        },
        error: function(xhr){
            let message = 'Something went wrong';
            if(xhr.responseJSON && xhr.responseJSON.errors){
                message = Object.values(xhr.responseJSON.errors).map(err => err[0]).join('<br>');
            } else if(xhr.responseJSON && xhr.responseJSON.message){
                message = xhr.responseJSON.message;
            }

            $('#responseMessage').html(
                `<div class="alert alert-danger">${message}</div>`
            );
        }
    });
});


</script>
@endsection
