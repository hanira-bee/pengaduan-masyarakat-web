@extends('layouts.app')

@section('title')
    Pengaduan Masyarakat
@endsection

@section('content')
<div>
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Pengaduan Masyarakat</h4>
                <a href="{{  route('home.create') }}" class="btn btn-primary">Buat Pengaduan</a>
            </div>
        </div>
    </div>
    
</div>
@endsection
