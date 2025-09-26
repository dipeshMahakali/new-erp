@php
		$containerNav = $configData["contentLayout"] === "compact" ? "container-xxl" : "container-fluid";
		$navbarDetached = $navbarDetached ?? "";
@endphp

<!-- Navbar -->
@if (isset($navbarDetached) && $navbarDetached == "navbar-detached")
		<nav
				class="layout-navbar {{ $containerNav }} {{ $navbarDetached }} navbar navbar-expand-xl align-items-center bg-navbar-theme"
				id="layout-navbar">
				@include("layouts/sections/navbar/navbar-partial")
		</nav>
@else
	<div class="head-wrapper">
      <nav class="layout-navbar navbar navbar-expand-xl align-items-center align-top" id="layout-navbar">
      <div class="{{ $containerNav }}">@include("layouts/sections/navbar/navbar-partial")</div>
      </nav>
      <div class="d-flex align-items-center justify-content-center mt-2 mb-1" id="navbar-collapse">
        <div class="d-flex align-items-center px-3 py-1 rounded bg-primary bg-opacity-10 cursor-pointer select-company"
          data-bs-toggle="tooltip" id='companyName' data-bs-placement="right" title="Change Org. [CTRL + M]">
          <span class="fw-semibold text-primary-emphasis me-2">
            @if(session()->has('company_name') && session()->has('financial_year_id'))
            {{ session('company_name') }}
            @endif
          </span>
          {{-- <i class="icon-base ti tabler-switch-vertical text-primary-emphasis" data-bs-toggle="tooltip"
            data-bs-placement="right" title="Switch Organization"></i> --}}
        </div>
      </div>
    </div>
@endif
<!-- / Navbar -->
