<div class="card mt-4">
    <div class="card-header bg-info text-white d-flex justify-content-between">
        <h5 class="mb-0">Testimonials</h5>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addTestimonialModal">+ Add Testimonial</button>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Text</th>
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
                        <td>{{ $item->description }}</td>
                        <td>
                            <button class="btn btn-danger btn-sm deleteTestimonial" data-id="{{ $item->id }}">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center">No testimonials added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addTestimonialModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="addTestimonialForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="page_name" value="home">
            <input type="hidden" name="section_key" value="testimonials">

            <div class="modal-header">
                <h5 class="modal-title">Add Testimonial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="testimonialFormError" class="alert alert-danger d-none"></div>
                <div class="form-group mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-group mb-3">
                    <label>Text</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success" id="testimonialSubmitBtn">Add</button>
            </div>
        </form>
    </div>
</div>


@push('js')
<script>
    // Use event delegation to avoid duplicate listeners
    document.addEventListener('click', async function(e) {
        if (!e.target.classList.contains('deleteTestimonial')) return;
        
        const id = e.target.getAttribute('data-id');
        if (!confirm('Delete this testimonial?')) return;
        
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
                throw new Error(result.message || 'Failed to delete testimonial');
            }

            alert('✅ Testimonial deleted successfully!');
            location.reload();
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Error: ' + error.message);
        }
    });

    // Handle add testimonial form with event delegation
    document.addEventListener('submit', async function(e) {
        if (e.target.id !== 'addTestimonialForm') return;
        
        e.preventDefault();
        const form = e.target;
        const errorDiv = document.getElementById('testimonialFormError');
        const submitBtn = document.getElementById('testimonialSubmitBtn');
        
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
                throw new Error(result.message || 'Failed to add testimonial');
            }

            alert('✅ Testimonial added successfully!');
            form.reset();
            bootstrap.Modal.getInstance(document.getElementById('addTestimonialModal')).hide();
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
