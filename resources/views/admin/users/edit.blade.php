@extends('layouts.admin')
@section('content')
<form action="{{ route('admin.users.update', $user) }}" method="POST">
    @csrf @method('PUT')
    <!-- Edit form fields -->
    <button type="submit" class="btn btn-warning">Update User</button>
</form>
@endsection
