@php
$customizerHidden = "customizer-hide";
@endphp

@extends("layouts/layoutMaster")

@section("title", "Select Company")

@section("vendor-style")

@endsection

@section("page-style")

@endsection

@section("vendor-script")
@endsection

@section("page-script")
@vite(['resources/js/select-company.js'])
@endsection

@section("content")
<div class="container-xxl">
  <div id="modalContainer"></div>

</div>
@endsection