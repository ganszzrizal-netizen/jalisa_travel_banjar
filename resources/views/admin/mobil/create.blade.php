@extends('layouts.admin')

@section('title', 'Tambah Mobil')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white p-5 shadow-sm">
        @include('admin.mobil._form', [
            'action' => route('admin.mobil.store'),
            'mobil' => null,
        ])
    </div>
@endsection
