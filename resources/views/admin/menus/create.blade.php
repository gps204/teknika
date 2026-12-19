
@extends('admin.layouts.admin')

@section('content')
<div class="container">

    <!-- Card-like Heading for "Create Menu" -->
    <div class="card mt-4">
        <div class="card-header  card-header-bg text-white">
            <h6>Create Menu</h6>
        </div>
    </div>

    <!-- Menu Form -->
    <div class="card mt-4">
        <div class="card-body">
            @if(session('error'))
                <div id="errorBar" class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif

            <!-- Form for creating Menu -->
            <form action="{{ route('admin.menus.store') }}" method="POST">
                @csrf

                <!-- Menu Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Menu Title</label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               class="form-control @error('title') is-invalid @enderror" 
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-success">Create</button>
            </form>
        </div>
    </div>

</div>
@endsection