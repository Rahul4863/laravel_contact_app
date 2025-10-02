@extends('layout.master')

@section('section')
    <div class="row gx-3">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Change Password</h5>
                </div>
                @if(session('passwordchange'))
                    <div class="alert alert-success">{{ session('passwordchange') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card-body">

                    <!-- Row starts -->
                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        <div class="row gx-3">
                            <div class="col-xxl-3 col-lg-12 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="old_password">Old Password<span
                                            class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="old_password" name="old_password"
                                        placeholder="Enter old password" required>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-lg-12 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="new_password">New Password<span
                                            class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="new_password" name="new_password"
                                        placeholder="Enter new password" required>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-lg-12 col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label" for="confirm_password">Confirm Password<span
                                            class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="new_password_confirmation"
                                        name="new_password_confirmation" placeholder="Confirm new password" required>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('contact') }}" class="btn btn-outline-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Change Password</button>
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