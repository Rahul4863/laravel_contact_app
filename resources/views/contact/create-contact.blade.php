@extends('layout.master')

@section('section')
    <div class="row gx-3">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Add Contacts Details</h5>
                </div>
                <div class="card-body">
                    <!-- Row starts -->
                    <form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row gx-3">
                            <div class="col-sm-12">
                                <div class="bg-light rounded-2 px-3 py-2 mb-3">
                                    <h6 class="m-0">Contacts Details</h6>
                                </div>
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Enter First Name">
                                </div>
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="Enter Email">
                                </div>
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="mobile">Mobile Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="mobile" name="mobile"
                                        placeholder="Enter Mobile Number">
                                </div>
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="city">City <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Enter City">
                                </div>
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="state">State <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="state" name="state"
                                        placeholder="Enter State">
                                </div>
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="postal_code">Postal Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code"
                                        placeholder="Enter Postal Code">
                                </div>
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <label for="photo" class="form-label">Photo</label>
                                <input class="form-control" type="file" id="photo" name="photo">
                            </div>

                            <div class="col-xxl-3 col-lg-4 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="address">Address <span
                                            class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" name="address" placeholder="Enter Address"
                                        rows="2"></textarea>
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('contact') }}" class="btn btn-outline-secondary">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        Add Contact Member
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Row ends -->

                </div>
            </div>
        </div>
    </div>
@endsection