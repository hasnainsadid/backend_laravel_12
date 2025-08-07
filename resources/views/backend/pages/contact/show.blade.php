@extends('backend.layouts.app')
@section('title', 'All Contacts')
@section('content')
<div class="card">
    <div class="card-header bg-dark">
        <div class="row">
            <div class="col-md-6">
                <h4 class="card-title text-light">All Contacts</h4>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form action="#">
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" value="{{ $contact->name }}" readonly>
            </div>
            <br>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" value="{{ $contact->email }}" readonly>
            </div>
            <br>
            <div class="form-group">
                <label class="form-label">Subject</label>
                <input type="text" class="form-control" value="{{ $contact->subject }}" readonly>
            </div>
            <br>
            <div class="form-group">
                <label class="form-label">Message</label>
                <textarea class="form-control" rows="5" readonly>{{ $contact->message }}</textarea>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#contacts-table').DataTable();
        });
    </script>
@endpush