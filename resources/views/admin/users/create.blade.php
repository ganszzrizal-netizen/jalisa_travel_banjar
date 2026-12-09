@extends('layouts.admin')

@section('title', 'Tambah User')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white p-5 shadow-sm">
        @include('admin.users._form', [
            'action' => route('admin.users.store'),
            'user' => null,
        ])
    </div>
@endsection
