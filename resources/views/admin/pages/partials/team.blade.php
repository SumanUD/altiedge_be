<div class="card mt-4">
    <div class="card-header bg-info text-white d-flex justify-content-between">
        <h5 class="mb-0">Team Members</h5>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addTeamModal">+ Add Member</button>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" width="80">
                            @endif
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->designation }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->description, 100) }}</td>
                        <td>
                            <button class="btn btn-danger btn-sm deleteTeamMember" data-id="{{ $item->id }}">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No team members yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addTeamModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="addTeamForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="page_name" value="about">
            <input type="hidden" name="section_key" value="team_members">

            <div class="modal-header">
                <h5 class="modal-title">Add Team Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="teamFormError" class="alert alert-danger d-none"></div>
                <div class="form-group mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-group mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Designation</label>
                    <input type="text" name="designation" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success" id="teamSubmitBtn">Add</button>
            </div>
        </form>
    </div>
</div>


@push('js')
<script>
    // Use event delegation to avoid duplicate listeners
    document.addEventListener('click', async function(e) {
        if (!e.target.classList.contains('deleteTeamMember')) return;
        
        const id = e.target.getAttribute('data-id');
        if (!confirm('Delete this team member?')) return;
        
        try {
            const response = await fetch(`/api/pages/repeat/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Failed to delete team member');
            }

            alert('✅ Team member deleted successfully!');
            location.reload();
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Error: ' + error.message);
        }
    });

    // Handle add team form with event delegation
    document.addEventListener('submit', async function(e) {
        if (e.target.id !== 'addTeamForm') return;
        
        e.preventDefault();
        const form = e.target;
        const errorDiv = document.getElementById('teamFormError');
        const submitBtn = document.getElementById('teamSubmitBtn');
        
        try {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Adding...';
            
            const formData = new FormData(form);
            const response = await fetch('/api/pages/repeat/store', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Failed to add team member');
            }

            alert('✅ Team member added successfully!');
            form.reset();
            bootstrap.Modal.getInstance(document.getElementById('addTeamModal')).hide();
            location.reload();
        } catch (error) {
            console.error('Error:', error);
            errorDiv.textContent = '❌ Error: ' + error.message;
            errorDiv.classList.remove('d-none');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Add';
        }
    });
</script>
@endpush
