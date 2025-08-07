@extends('backend.layouts.app')
@section('title', 'All Contacts')
@section('content')
<div class="card">
    <div class="card-header bg-dark">
        <div class="row">
            <div class="col-md-6">
                <h4 class="card-title text-light">All Contacts</h4>
            </div>
            <div class="col-md-6 text-end">
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="contacts-table" class="table table-striped table-bordered text-center">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($contacts as $key => $contact)
                        <tr style="vertical-align: middle;">
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->subject }}</td>
                            <td>{{ Str::substr($contact->message, 0, 30) . '...' }}</td>
                            </td>
                            <td>
                                <a href="{{ route('contacts.show', $contact->id) }}" class="btn btn-primary btn-sm"
                                    title="Edit">
                                    <i class="bx bx-show"></i>
                                </a>
                                <button onclick="deleteData({{ $contact->id }})" type="button"
                                    class="btn btn-danger btn-sm">
                                    <i class="bx bx-trash"></i>
                                </button>
                                <form id="delete-form-{{ $contact->id }}"
                                    action="{{ route('contacts.destroy', $contact->id) }}" method="post"
                                    class="d-inline-block">
                                    @csrf
                                    @method('delete')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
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