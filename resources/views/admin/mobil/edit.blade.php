@extends('layouts.admin')

@section('title', 'Edit Mobil')

@section('content')
    <div class="max-w-3xl rounded-xl bg-white p-5 shadow-sm">
        @include('admin.mobil._form', [
            'action' => route('admin.mobil.update', $mobil),
            'mobil' => $mobil,
        ])
    </div>
@endsection
