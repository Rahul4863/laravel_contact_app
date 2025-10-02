@extends('layout.master')
@section('section')
  <div class="row gx-3">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title">Contact</h5>
          <a href="{{ route('create-contact') }}" class="btn btn-primary ms-auto">Add Contacts</a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table id="basicExample" class="table truncate m-0 align-middle">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Mobile</th>
                  <th>Address</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($contacts as $key => $contact)
                  <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                      <img src="{{ asset('uploads/contacts/'.$contact->photo) }}" 
                           class="img-shadow img-2x rounded-5 me-1" alt="Contact">
                      {{ $contact->name }}
                    </td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->mobile }}</td>
                    <td>{{ $contact->address }}</td>
                    <td>
                      <div class="d-inline-flex gap-1">
                        <!-- Delete button -->
                        <form action="{{ route('delete-contact', $contact->id) }}" 
                              method="POST" 
                              class="delete-form">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="ri-delete-bin-line"></i>
                          </button>
                        </form>

                        <!-- Edit button -->
                        <a href="{{ route('edit-contact', $contact->id) }}" 
                           class="btn btn-outline-success btn-sm" 
                           data-bs-toggle="tooltip" 
                           data-bs-placement="top" 
                           data-bs-title="Edit Contact">
                          <i class="ri-edit-box-line"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center">No contacts found</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const deleteForms = document.querySelectorAll(".delete-form");
    deleteForms.forEach(form => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            Swal.fire({
                title: "Are you sure?",
                text: "This contact will be permanently deleted!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@if (session('contact_deleted'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Deleted!',
    text: "{{ session('contact_deleted') }}",
    showConfirmButton: false,
    timer: 2000
});
</script>
@endif
@endsection
