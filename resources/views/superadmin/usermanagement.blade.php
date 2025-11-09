@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Add User Form -->
<form action="{{ route('superadmin.usermanagement.add') }}" method="POST" class="user-form">
    @csrf
    <h2>Add New User</h2>
    <div class="form-grid">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="agent">Agent</option>
            <option value="superadmin">Superadmin</option>
        </select>
    </div>
    <button type="submit" class="btn-submit">Add User</button>
</form>

<!-- User Table -->
<div class="user-table-container">
    <h2>User List</h2>
    <table class="user-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td class="user-table-action">
                    <button type="button"
                        class="btn-edit"
                        data-id="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}"
                        data-role="{{ $user->role }}"
                        onclick="openEditModalFromButton(this)">
                        Edit
                    </button>
                    <a href="{{ route('superadmin.usermanagement.delete', $user->id) }}" 
                       class="btn-delete"
                       onclick="return confirm('Delete this user?')">
                        Delete
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal modal-bg" style="display: none;" >
    <div class="modal-box">
        <h2>Edit User</h2>
        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" id="edit_name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="edit_email" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" id="edit_role" required>
                    <option value="agent">Agent</option>
                    <option value="superadmin">Superadmin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password (leave blank to keep)</label>
                <input type="password" name="password" id="edit_password">
            </div>

            <div class="form-actions">
                <button type="button" onclick="closeModal()" class="btn-cancel">Cancel</button>
                <button type="submit" class="btn-submit">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModalFromButton(button) {
    const modal = document.getElementById('editModal');
    modal.style.display = 'flex';

    document.getElementById('edit_name').value = button.getAttribute('data-name');
    document.getElementById('edit_email').value = button.getAttribute('data-email');
    document.getElementById('edit_role').value = button.getAttribute('data-role');
    document.getElementById('edit_password').value = '';

    document.getElementById('editForm').action = `/superadmin/users/${button.getAttribute('data-id')}`;
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Close modal on Escape
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") closeModal();
});
</script>

@endsection
