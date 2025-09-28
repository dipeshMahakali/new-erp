@php
$customizerHidden = "customizer-hide";
@endphp

@extends("layouts/layoutMaster")

@section("title", "Select Company")

@section("vendor-style")
@vite([
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
])
@endsection

@section("page-style")

@endsection

@section("vendor-script")
@vite([
//sweetalert2
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
])
@endsection

@section("page-script")
<script>
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
  selectCompany();
  (() => {})();
});
</script>
@endsection