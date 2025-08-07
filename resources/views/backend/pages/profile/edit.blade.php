@extends('backend.layouts.app')
@push('styles')
    <link href="{{ asset('backend') }}/plugins/summernote/summernote-lite.min.css" rel="stylesheet">
@endpush
@section('title', 'Profile Edit')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark">
                    <div class="row ">
                        <div class="col-md-6">
                            <h4 class="card-title text-light">Edit Profile 
                                @if ($profile->profile_for == 'chairman')
                                Of the Chairman
                                @elseif($profile->profile_for == 'ceo')
                                Of the CEO
                            @endif
                        </h4>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form class="row g-3 needs-validation" method="POST" action="{{ route('profiles.update', $profile->id) }}" novalidate id="submitForm">
                        @csrf
                        @method('PUT')
                        <div class="p-4 border rounded">
                            <div class="row">
                                <h4 class="card-title mb-3">Basic Information</h4>
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-bold">Name
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ $profile->name }}" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="profile_for" class="form-label fw-bold">Profile For
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="profile_for" id="profile_for" class="form-select" required>
                                        <option value="chairman" {{ $profile->profile_for == 'chairman'?'selected' : '' }}>Chairman</option>
                                        <option value="ceo" {{ $profile->profile_for == 'ceo'?'selected' : '' }}>Managing Director & CEO</option>
                                    </select>
                                </div>
                                <div class="col-md-10 mt-3">
                                    <label for="image" class="form-label fw-bold">Image
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(event)" required>
                                </div>
                                <div class="col-md-2 mt-3">
                                    <label for="preview" class="form-label fw-bold">
                                        Preview Image
                                    </label>
                                    <img id="preview" src="{{ imageShow($profile->image) }}" alt="Image Preview" style="width: 100px; height: 100px; border-radius: 50%;">
                                </div>
                                <div class="col-md-12">
                                    <label for="description" class="form-label fw-bold mt-3">description
                                        <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control summernote" id="description" name="description" required>{{ $profile->description }}</textarea>
                                </div>
                                <div class="col-12 text-center my-4">
                                    <button class="btn btn-primary" type="submit">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script src="{{ asset('backend') }}/plugins/summernote/summernote-lite.min.js"></script>
    <script>
        $(".summernote").summernote({
        height: 300,
    });
    </script>
@endpush
