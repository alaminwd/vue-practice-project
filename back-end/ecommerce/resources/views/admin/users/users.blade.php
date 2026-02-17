@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>User List</h3>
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
                    </div>

                    <table class="table table-bordered" id="users-table">
                        <thead>
                            <tr class="text-center">
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Photo</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $sl=> $user)
                            <tr class="text-center">
                                <td>{{$sl+1}}</td>
                                <td>{{$user->name}}</td>
                                <td>{{$user->email}}</td>
                                <td>
                                    @if($user->phone)
                                        {{ $user->phone }}
                                    @else
                                        <span class="text-muted">Not Provided</span>
                                    @endif
                                </td>
                                <td>{{$user->image}}</td>
                               <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
                               <td class="btn btn-danger">Delete</td>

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

@section('scripts')
    
@endsection
