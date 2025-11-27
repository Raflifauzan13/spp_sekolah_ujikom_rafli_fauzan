@extends('layouts.main')
@section('content')
<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 w-100 d-flex justify-content-between align-items-center px-3">
            <h6 class="text-white text-capitalize mb-0">Data Users</h6>
            <a href="{{ route('users.create') }}" class="btn btn-light btn-sm font-weight-bold"> <img src="{{ asset('assets/icon/plus-solid-full.svg') }}" alt="" width="20"> Tambah User</a>
        </div>
    </div>
    <div class="card-body px-0 pb-2">
        <div class="table-responsive p-0">
            <table id="datatable" class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Name</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7">User Type</th>
                        <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">Created At</th>
                        <th class="text text-uppercase text-xxs font-weight-bolder opacity-7">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex px-2 py-1 align-items-center">

                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="mb-0 text-sm">{{ $user->name }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $user->email }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $user->usertype }}</p>
                            </td>
                            <td class="align-middle text-center">
                                <span class="text-secondary text-xs font-weight-bold">{{ $user->created_at->format('d/m/Y') }}</span>
                            </td>
                            <td class="align-middle">
                                <a href="/user/{{ $user->id }}/edit" class="btn btn-info btn-sm"><img src="{{ asset('assets/icon/pen-to-square-solid-full.svg') }}" alt="" width="20">edit</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-delete"> <img src="{{ asset('assets/icon/delete-left-solid-full.svg') }}" alt="" width="20">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($users->isEmpty())
                <p class="text-center py-3">No users found.</p>
            @endif
        </div>
    </div>
</div>

@endsection
