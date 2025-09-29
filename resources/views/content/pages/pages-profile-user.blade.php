@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
@endphp
@extends('layouts/layoutMaster')

@section('title', 'User Profile - Profile')

<!-- Vendor Styles -->
@section('vendor-style')
@vite(['resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
//select2
'resources/assets/vendor/libs/select2/select2.scss',
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
//form validation
'resources/assets/vendor/libs/@form-validation/form-validation.scss',
//spinner
'resources/assets/vendor/libs/spinkit/spinkit.scss', 'resources/assets/vendor/libs/notiflix/notiflix.scss'])
@endsection

<!-- Page Styles -->
@section('page-style')
@vite(['resources/assets/vendor/scss/pages/page-profile.scss'])
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
@vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
//select2
'resources/assets/vendor/libs/select2/select2.js',
//form validation
'resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/auto-focus.js',
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
//spinner
'resources/assets/vendor/libs/notiflix/notiflix.js'])
@endsection

<!-- Page Scripts -->
@section('page-script')
@vite(['resources/assets/js/app-user-view-account.js'])
@vite(['resources/js/master/user-profile.js'])
@endsection

@section('content')
<!-- Header -->
<div class="row">
  <div class="col-12">
    <div class="card mb-2">
      <div class="user-profile-header-banner">
        <img src="{{ asset('assets/img/pages/profile-banner.png') }}" alt="Banner image" class="rounded-top "
          style="height: 10rem;" />
      </div>
      <div class="user-profile-header d-flex flex-column flex-lg-row text-sm-start text-center mb-5">
        <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
          <img src="{{ asset("assets/img/avatars/1.png") }}" alt="user image"
            class="d-block h-auto ms-0 ms-sm-6 rounded user-profile-img" />
        </div>
        <div class="flex-grow-1 mt-3 mt-lg-5">
          <div
            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-4">
            <div class="user-profile-info">
              <h4 class="mb-2 mt-lg-6 userProfileName">
                @if (Auth::check())
                {{ Auth::user()->name }}
                @else
                User
                @endif
              </h4>

              <ul
                class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4 my-2">
                <li class="list-inline-item d-flex gap-2 align-items-center"><i
                    class="icon-base ti tabler-palette icon-lg"></i><span class="fw-medium job-role">UX Designer</span>
                </li>
                <li class="list-inline-item d-flex gap-2 align-items-center"><i
                    class="icon-base ti tabler-map-pin  icon-lg"></i><span class="fw-medium address">Vatican City
                  </span></li>
                <li class="list-inline-item d-flex gap-2 align-items-center"><i
                    class="icon-base ti tabler-calendar  icon-lg"></i>Joined<span class="fw-medium joinDate">
                    {{Auth::user()->created_at->format('d-m-Y')}}</span></li>
              </ul>
            </div>
            <div>
              @if ($errors->any())
              <div class="alert alert-danger">
                <ul>
                  @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
              @endif
              <!-- Add Profile button -->
              {{-- <button class="btn btn-primary mb-1 me-2" id='addProfile'><i
                  class='icon-base ti tabler-user-check icon-xs me-2'></i>Add Profile Details</button> --}}
              <button class="btn btn-primary mb-1" value="{{Auth::user()->uuid}}" id="editProfile"> <i
                  class="icon-base ti tabler-user-check icon-xs me-2"></i>Edit Profile </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--/ Header -->

<!-- Navbar pills -->
<div class="row">
  <div class="col-md-12">
    <div class="nav-align-top">
      <ul class="nav nav-pills flex-column flex-sm-row mb-2 gap-sm-0 gap-2">
        <li class="nav-item">
          <a class="nav-link active" href="javascript:void(0);"><i
              class="icon-base ti tabler-user-check icon-sm me-1_5"></i> Profile</a>
        </li>
        {{-- <li class="nav-item">
          <a class="nav-link" href="{{ url('pages/profile-teams') }}"><i
              class="icon-base ti tabler-users icon-sm me-1_5"></i> Teams</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('pages/profile-projects') }}"><i
              class="icon-base ti tabler-layout-grid icon-sm me-1_5"></i> Projects</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('pages/profile-connections') }}"><i
              class="icon-base ti tabler-link icon-sm me-1_5"></i> Connections</a>
        </li> --}}
      </ul>
    </div>
  </div>
</div>
<!--/ Navbar pills -->

<!-- User Profile Content -->
<div class="row d-flex justify-content-center align-items-center">
  <div class="col-xl-12 col-lg-5 col-md-5">
    <!-- About User -->
    <div class="card mb-6">
      <div class="card-body">
        <p class="card-text text-uppercase text-body-secondary small mb-0">About</p>
        <ul class="list-unstyled my-3 py-1">
          <li class="d-flex align-items-center mb-4"><i class="icon-base ti tabler-user icon-lg"></i><span
              class="fw-medium mx-2">Full Name:</span> <span class="userProfileName">{{Auth::user()->name}}</span></li>
          <li class="d-flex align-items-center mb-4"><i class="icon-base ti tabler-check icon-lg"></i><span
              class="fw-medium mx-2">Status:</span> <span class='status'>{{Auth::user()->is_active===1 ? 'Active':'In
              Active'}}</span></li>
          <li class="d-flex align-items-center mb-4"><i class="icon-base ti tabler-crown icon-lg"></i><span
              class="fw-medium mx-2">Role:</span> <span class="job-role">Developer</span></li>
          <li class="d-flex align-items-center mb-4"><i class="icon-base ti tabler-globe icon-lg"></i><span
              class="fw-medium mx-2">Address:</span> <span class="address">USA</span></li>
          <li class="d-flex align-items-center mb-4"><i class="icon-base ti tabler-gender-intergender icon-lg"></i><span
              class="fw-medium mx-2">Gender:</span> <span class="gender">Male</span></li>
          <li class="d-flex align-items-center mb-2"><i class="icon-base ti tabler-language icon-lg"></i><span
              class="fw-medium mx-2">Languages:</span> <span class="language">English</span></li>
        </ul>
        <p class="card-text text-uppercase text-body-secondary small mb-0">Contacts</p>
        <ul class="list-unstyled my-3 py-1">
          <li class="d-flex align-items-center mb-4">
            <i class="icon-base ti tabler-phone-call icon-lg"></i><span class="fw-medium mx-2">Contact:</span>
            <span class="phoneNumber">(123) 456-7890</span>
          </li>
          {{-- <li class="d-flex align-items-center mb-4"><i class="icon-base ti tabler-messages icon-lg"></i><span
              class="fw-medium mx-2">Skype:</span> <span>john.doe</span></li> --}}
          <li class="d-flex align-items-center mb-4">
            <i class="icon-base ti tabler-mail icon-lg"></i><span class="fw-medium mx-2">Email:</span>
            <span class="email">
              @if (Auth::check())
              {{ Auth::user()->email }}
              @else
              User@gmail.com
              @endif
            </span>
          </li>
          {{-- <li class="d-flex align-items-center mb-2"><i class="icon-base ti tabler-clock icon-lg"></i><span
              class="fw-medium mx-2">Login Time:</span> <span> {{ session('login_time', 'Not available')->format('d-m-Y H:i:s') }}</span></li> --}}
        </ul>
      </div>
    </div>
  </div>
</div>
<!--/ User Profile Content -->

{{-- Modal Section --}}
<div id="user_profile_modal_section"></div>
@endsection