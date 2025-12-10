@extends('layouts.app')

@section('content')
<div class="container mt-3">
    <h2 class="mb-3">Settings</h2>
    @if(session('success'))
        <p class="alert alert-success" id="success-alert">{{ session('success') }}</p>
    @endif
    <div class="cardd p-4">
        <form action="{{ url('/storeSettings') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label for="name" class="form-label">Company Name</label>
                <input type="text" name="company_name" id="name" class="form-control" value="{{ $settings->company_name ?? '' }}" required>
            </div>

            <div style="border: 2px dashed #dee2e6; padding: 30px; text-align: center; margin: 10px 0; color: grey;">
                <label for="logo" style="display: block; cursor: pointer;">
                    <img src="{{ asset('images/upload.png') }}" alt="Upload Icon" style="width: 40px;">
                    <p>
                        @if($settings && $settings->logo_path)
                            <img src="{{ asset($settings->logo_path) }}" alt="Current Logo" style="max-height: 100px; display:block; margin: 10px auto;">
                            <span>Current logo shown above. You can upload a new one below.</span>
                        @else
                            Choose a file or drag it here to upload your logo.
                        @endif
                    </p>
                </label>
                <input type="file" name="logo_path" id="logo" accept="image/*" style="display: none;" onchange="showFileName(this)">
                <div id="file-name" style="margin-top: 10px; font-weight: bold;"></div>
                <small>You can upload JPEG, GIF, PNG. Max file size: 1MB and 1600x1200px.</small>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
<script>
    function showFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('file-name').textContent = input.files[0].name;
        }
    }
</script>
@endsection
