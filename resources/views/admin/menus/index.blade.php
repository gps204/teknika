

@extends('admin.layouts.admin')

@section('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@endsection

@section('content')
<div class="card mt-4">
    <div class="card-header card-header-bg text-white">
        <h6 class="d-flex align-items-center mb-0 dt-heading">All Menus</h6>
    </div>
    <div class="card-body">
       
        <a href="{{ route('admin.menus.create') }}" class="btn btn-success float-end mb-3">Add New</a>

        <table id="menus-table" class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Delete Menu Modal -->
<div class="modal fade" id="deleteMenuModal" tabindex="-1" aria-labelledby="deleteMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteMenuModalLabel">Are you sure?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">You won't be able to revert this!</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteMenu">Yes, delete it!</button>
            </div>
        </div>
    </div>
</div>
<!-- End Delete Menu Modal -->

@endsection

@section('js')


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@if (session('success'))
<script>
    toastr.success("{{ session('success') }}", "Success", {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 5000
    });
</script>
@endif
<script>
  
$(document).ready(function() {
        $('#menus-table').DataTable({
            processing: true,
            serverSide: false, // Changed to false
            ajax: {
                url: "{{ route('admin.menus.data') }}",
                type: 'POST',
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'title', name: 'title' },
                { 
                    data: 'action', 
                    name: 'action',
                    orderable: false, 
                    searchable: false
                }
            ],
            pageLength: 10
        });
    });

    let menuToDeleteId = null;

    // Use event delegation for delete buttons
    $('#menus-table').on('click', '.delete-btn', function() {
        menuToDeleteId = $(this).data('id');
        $('#deleteMenuModal').modal('show');
    });

    $('#confirmDeleteMenu').off('click').on('click', function() {
        if (menuToDeleteId !== null) {
            // Dynamically create the URL
            let url = '{{ route("admin.menus.destroy", ":id") }}';
            url = url.replace(':id', menuToDeleteId);

            $.ajax({
                url: url,
                method: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}",
                },
                success: function(response) {
                    if (response.success) {
                        // Reload the DataTable
                        $('#menus-table').DataTable().ajax.reload(); 
                        
                        toastr.success(response.message, "Success", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });

                        // Close the modal
                        $('#deleteMenuModal').modal('hide');
                    } else {
                        toastr.error(response.message, "Error", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });
                    }
                },
                error: function(xhr) {
                    toastr.error("Error deleting menu! Please try again.", "Error", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                    });
                    $('#deleteMenuModal').modal('hide');
                }
            });
        }
    });


</script>
@endsection