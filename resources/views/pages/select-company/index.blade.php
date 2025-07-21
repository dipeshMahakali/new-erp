@php
$customizerHidden = "customizer-hide";
@endphp

@extends("layouts/layoutMaster")

@section("title", "Select Company")

@section("vendor-style")
{{-- @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
@vite(["resources/assets/vendor/libs/@form-validation/form-validation.scss"])
@vite(['resources/assets/vendor/libs/spinkit/spinkit.scss']) --}}
@endsection

@section("page-style")
@vite(["resources/assets/vendor/scss/pages/page-auth.scss"])
@endsection

@section("vendor-script")
{{-- @vite(["resources/assets/vendor/libs/@form-validation/popular.js",
"resources/assets/vendor/libs/@form-validation/bootstrap5.js",
"resources/assets/vendor/libs/@form-validation/auto-focus.js",
"resources/assets/vendor/libs/sweetalert2/sweetalert2.js",]) --}}
@endsection

@section("page-script")
@vite(['resources/js/select-company.js'])
@endsection

@section("content")
<div class="container-xxl">
  <div id="modalContainer"></div>

</div>
@endsection