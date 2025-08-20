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
<script>
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
  selectCompany();
  (() => {})();
});
</script>
@endsection

@section("content")
  <div id="selectCompanyModalSection"></div>
@endsection