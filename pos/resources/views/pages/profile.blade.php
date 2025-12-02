@extends('layouts.dashboard')
@section('title', 'Profile')

@section('content')
<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <h5 class="mb-0">My Profile</h5>
    </div>

    <div class="card p-4">
      <form id="profileForm" enctype="multipart/form-data" method="POST" action="{{ route('profile.update') }}">
        @csrf
        <div class="text-center mb-3">
          <img id="profileImagePreview"
               src="{{ $user->img_url ? asset($user->img_url) : asset('assets/images/user/avatar-2.jpg') }}"
               alt="Profile Image"
               style="width:200px; height:200px;"
               class="rounded-full object-cover mx-auto">

          <input type="file" name="img_url" id="img_url" class="form-control mt-2" style="display:none;">
          
          @if($user->img_url)
            <button type="button" id="deleteImageBtn" class="btn btn-danger btn-sm mt-2" style="display:none;">
              Delete Image
            </button>
          @endif
        </div>

        <div class="mb-3">
          <label>Name</label>
          <input type="text" name="name" value="{{ $user->name }}" class="form-control" readonly>
        </div>
        <div class="mb-3">
          <label>Email</label>
          <input type="email" value="{{ $user->email }}" class="form-control" readonly>
        </div>
        <div class="mb-3">
          <label>Address</label>
          <input type="text" name="address" value="{{ $user->address }}" class="form-control" readonly>
        </div>
        <div class="mb-3">
          <label>Country</label>
          <select name="country" class="form-control" id="countrySelect" disabled>
              <option value="">Select Country</option>
              @foreach($countries as $country)
                  <option value="{{ $country->name }}" {{ $user->country == $country->name ? 'selected' : '' }}>
                      {{ $country->name }}
                  </option>
              @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label>Phone</label>
          <input type="text" name="phone" value="{{ $user->phone }}" class="form-control" readonly>
        </div>

        <div class="text-end">
          <button type="button" id="editBtn" class="btn btn-primary">Edit</button>
          <button type="submit" id="saveBtn" class="btn btn-success" style="display:none;">Save</button>
          <button type="button" id="cancelBtn" class="btn btn-secondary" style="display:none;">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const deleteImageBtn = document.getElementById('deleteImageBtn');
    const fileInput = document.getElementById('img_url');
    const profileForm = document.getElementById('profileForm');
    const profileImagePreview = document.getElementById('profileImagePreview');

    // Include inputs + select for edit mode
    const inputs = document.querySelectorAll('#profileForm input[type="text"], #profileForm input[type="email"], #profileForm select');

    let imageDeleted = false;

    // Enable edit mode
    editBtn.addEventListener('click', () => {
        inputs.forEach(i => i.removeAttribute('readonly'));
        inputs.forEach(i => i.removeAttribute('disabled')); // for select
        if (fileInput) fileInput.style.display = 'block';
        if (deleteImageBtn) deleteImageBtn.style.display = 'inline-block';
        editBtn.style.display = 'none';
        saveBtn.style.display = 'inline-block';
        cancelBtn.style.display = 'inline-block';
    });

    // Cancel edit mode
    cancelBtn.addEventListener('click', () => location.reload());

    // Delete profile image
    if (deleteImageBtn) {
        deleteImageBtn.addEventListener('click', async () => {
            try {
                const res = await fetch("{{ route('profile.delete-image') }}", {
                    method: 'POST',
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
                });
                const data = await res.json();
                if (data.success) {
                    imageDeleted = true;
                    profileImagePreview.src = "{{ asset('assets/images/user/avatar-2.jpg') }}";
                    deleteImageBtn.style.display = 'none';
                    showToast(data.message);
                } else {
                    alert(data.message || 'Could not delete image.');
                }
            } catch {
                alert('Error deleting image.');
            }
        });
    }

    // Prevent new upload if old image not deleted
    fileInput.addEventListener('click', (e) => {
        if (!imageDeleted && profileImagePreview.src.indexOf('avatar-2.jpg') === -1) {
            e.preventDefault();
            alert('Please delete your current image before uploading a new one.');
        }
    });

    // Compress image before sending
    fileInput.addEventListener('change', async () => {
        if (fileInput.files && fileInput.files[0]) {
            const file = fileInput.files[0];
            const compressed = await compressImage(file, 400, 400, 0.7);
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(compressed);
            fileInput.files = dataTransfer.files;
            profileImagePreview.src = URL.createObjectURL(compressed);
        }
    });

    // AJAX submit
    profileForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(profileForm);
        formData.append('image_deleted', imageDeleted ? 1 : 0);

        try {
            const res = await fetch(profileForm.action, { method: 'POST', body: formData });
            const data = await res.json();

            if (data.success) {
                showToast(data.message);
                inputs.forEach(i => i.setAttribute('readonly', true));
                inputs.forEach(i => i.setAttribute('disabled', true));
                if (fileInput) fileInput.style.display = 'none';
                if (deleteImageBtn) deleteImageBtn.style.display = 'none';
                editBtn.style.display = 'inline-block';
                saveBtn.style.display = 'none';
                cancelBtn.style.display = 'none';
                if (data.img_url) profileImagePreview.src = data.img_url;
            } else {
                alert(data.message || 'Something went wrong');
            }
        } catch {
            alert('Error updating profile');
        }
    });

    function compressImage(file, maxWidth, maxHeight, quality) {
        return new Promise(resolve => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = (event) => {
                const img = new Image();
                img.src = event.target.result;
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    let width = img.width;
                    let height = img.height;
                    if (width > maxWidth || height > maxHeight) {
                        const scale = Math.min(maxWidth / width, maxHeight / height);
                        width *= scale;
                        height *= scale;
                    }
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);
                    canvas.toBlob(blob => resolve(new File([blob], file.name, { type: 'image/webp' })), 'image/webp', quality);
                };
            };
        });
    }
});
</script>
@endpush
@endsection
