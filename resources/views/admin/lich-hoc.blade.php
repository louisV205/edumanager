@extends('layouts.admin-preview',['screen'=>'lich-hoc'])
@section('title', 'Quản lý lịch học')
@push('styles')
  <link rel="stylesheet" href="{{ asset('css/lich-hoc.css') }}">
@endpush
@section('content')
  @include('lich-hoc.bang-lich')
@endsection
