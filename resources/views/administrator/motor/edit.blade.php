@extends('layouts.administrator_layout')

@section('title', 'Ubah Motor')

@section('content')
    <x-administrator.page-header title="Ubah Motor" subtitle="{{ $motor->nama }}" />

    <form method="POST" action="{{ route('administrator.motor.update', $motor) }}" enctype="multipart/form-data"
          class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">
        @csrf
        @method('PUT')
        @include('administrator.motor.form')
    </form>
@endsection