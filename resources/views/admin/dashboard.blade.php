@extends('layouts.app')

@section('title', 'Dashboard')

@section('style')
    <style>
        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection

@section('content')

   
    <div class="container mt-4">
        <h1>Admin Dashboard</h1>
    </div>

@endsection

@section('script')
    <script>
        console.log("Dashboard loaded");
    </script>
@endsection
