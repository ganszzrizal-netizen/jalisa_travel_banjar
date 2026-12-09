@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white p-5 shadow-sm">
        @include('admin.users._form', [
            'action' => route('admin.users.update', $user),
            'user' => $user,
        ])
    </div>
@endsection
