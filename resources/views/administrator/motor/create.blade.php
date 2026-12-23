@extends('layouts.administrator_layout')

@section('title', 'Tambah Motor')

@section('content')
    <x-administrator.page-header title="Tambah Motor" subtitle="Status awal otomatis “tersedia”." />

    <form method="POST" action="{{ route('administrator.motor.store') }}" enctype="multipart/form-data"
          class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">
        @csrf
        @include('administrator.motor.form', ['motor' => null])
    </form>
@endsection