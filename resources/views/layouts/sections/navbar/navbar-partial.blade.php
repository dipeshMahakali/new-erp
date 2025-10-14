@php
		use Illuminate\Support\Facades\Auth;
		use Illuminate\Support\Facades\Route;
@endphp

<!--  Brand demo (display only for navbar-full and hide on below xl) -->
@if (isset($navbarFull))
		<div class="navbar-brand app-brand demo d-none d-xl-flex me-4 ms-0 py-0">
				<a href="{{ url("/") }}" class="app-brand-link">
						<span class="app-brand-logo demo">@include("_partials.macros")</span>
						<span class="app-brand-text demo menu-text fw-bold">{{ config("variables.templateName") }}</span>
				</a>

				<!-- Display menu close icon only for horizontal-menu with navbar-full -->
				@if (isset($menuHorizontal))
						<a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large d-xl-none ms-auto">
								<i class="icon-base ti tabler-x icon-sm d-flex align-items-center justify-content-center"></i>
						</a>
				@endif
		</div>
@endif

<!-- ! Not required for layout-without-menu -->
@if (!isset($navbarHideToggle))
		<div
				class="layout-menu-toggle navbar-nav align-items-xl-center me-xl-0{{ isset($menuHorizontal) ? " d-xl-none " : "" }} {{ isset($contentNavbar) ? " d-xl-none " : "" }} me-4">
				<a class="nav-item nav-link me-xl-6 px-0" href="javascript:void(0)">
						<i class="icon-base ti tabler-menu-2 icon-md"></i>
				</a>
		</div>
@endif
<div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
<div class="d-flex align-items-center px-3 py-2 rounded bg-primary bg-opacity-10 cursor-pointer select-company" id="company_id_section"
	data-bs-toggle="tooltip" data-bs-placement="right" title="Exit Org. [CTRL + M]" data-company-id="{{ session('selected_company_uuid') }}">
	<span class="fw-semibold text-primary-emphasis me-2">
		@if(session()->has('company_name') && session()->has('financial_year_id'))
			{{ session('company_name') }} [{{session('financial_year_name') }}]
		@endif
	</span>
	{{-- <i class="icon-base ti tabler-switch-vertical text-primary-emphasis" data-bs-toggle="tooltip"
		data-bs-placement="right" title="Switch Organization"></i> --}}
</div>

		@if (!isset($menuHorizontal))
				<!-- Search -->
				<div class="navbar-nav align-items-center">
						<div class="nav-item navbar-search-wrapper px-md-0 mb-0 px-2">
								<a class="nav-item nav-link search-toggler d-flex align-items-center px-0" href="javascript:void(0);">
										<span class="d-inline-block text-body-secondary fw-normal" id="autocomplete"></span>
								</a>
						</div>
				</div>
				<!-- /Search -->
		@endif

		<ul class="navbar-nav align-items-center ms-md-auto flex-row">
				@if (isset($menuHorizontal))
						<!-- Search -->
						<li class="nav-item navbar-search-wrapper btn btn-text-secondary btn-icon rounded-pill">
								<a class="nav-item nav-link search-toggler px-0" href="javascript:void(0);">
										<span class="d-inline-block text-body-secondary fw-normal" id="autocomplete"></span>
								</a>
						</li>
						<!-- /Search -->
				@endif

				<!-- Language -->
				{{--  <li class="nav-item dropdown-language dropdown">
						<a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
								href="javascript:void(0);" data-bs-toggle="dropdown">
								<i class="icon-base ti tabler-language icon-22px text-heading"></i>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
								<li>
										<a class="dropdown-item {{ app()->getLocale() === "en" ? "active" : "" }}" href="{{ url("lang/en") }}"
												data-language="en" data-text-direction="ltr">
												<span>English</span>
										</a>
								</li>
								<li>
										<a class="dropdown-item {{ app()->getLocale() === "fr" ? "active" : "" }}" href="{{ url("lang/fr") }}"
												data-language="fr" data-text-direction="ltr">
												<span>French</span>
										</a>
								</li>
								<li>
										<a class="dropdown-item {{ app()->getLocale() === "ar" ? "active" : "" }}" href="{{ url("lang/ar") }}"
												data-language="ar" data-text-direction="rtl">
												<span>Arabic</span>
										</a>
								</li>
								<li>
										<a class="dropdown-item {{ app()->getLocale() === "de" ? "active" : "" }}" href="{{ url("lang/de") }}"
												data-language="de" data-text-direction="ltr">
												<span>German</span>
										</a>
								</li>
						</ul>
				</li>  --}}
				<!--/ Language -->

				{{--  @if ($configData["hasCustomizer"] == true)
						<!-- Style Switcher -->
						<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill" id="nav-theme"
										href="javascript:void(0);" data-bs-toggle="dropdown">
										<i class="icon-base ti tabler-sun icon-22px theme-icon-active text-heading"></i>
										<span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
								</a>
								<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
										<li>
												<button type="button" class="dropdown-item align-items-center active" data-bs-theme-value="light"
														aria-pressed="false">
														<span><i class="icon-base ti tabler-sun icon-22px me-3" data-icon="sun"></i>Light</span>
												</button>
										</li>
										<li>
												<button type="button" class="dropdown-item align-items-center" data-bs-theme-value="dark"
														aria-pressed="true">
														<span><i class="icon-base ti tabler-moon-stars icon-22px me-3" data-icon="moon-stars"></i>Dark</span>
												</button>
										</li>
										<li>
												<button type="button" class="dropdown-item align-items-center" data-bs-theme-value="system"
														aria-pressed="false">
														<span><i class="icon-base ti tabler-device-desktop-analytics icon-22px me-3"
																		data-icon="device-desktop-analytics"></i>System</span>
												</button>
										</li>
								</ul>
						</li>
						<!-- / Style Switcher-->
				@endif  --}}

				<!-- Quick links  -->
				<li class="nav-item dropdown-shortcuts navbar-dropdown dropdown">
						<a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
								href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
								<i class="icon-base ti tabler-layout-grid-add icon-22px text-heading"></i>
						</a>
						<div class="dropdown-menu dropdown-menu-end p-0">
								<div class="dropdown-menu-header border-bottom">
										<div class="dropdown-header d-flex align-items-center py-3">
												<h6 class="mb-0 me-auto">Shortcuts</h6>
												<a href="javascript:void(0)"
														class="dropdown-shortcuts-add btn btn-text-secondary rounded-pill btn-icon py-2" data-bs-toggle="tooltip"
														data-bs-placement="top" title="Add shortcuts"><i
																class="icon-base ti tabler-plus icon-20px text-heading"></i></a>
										</div>
								</div>
								<div class="dropdown-shortcuts-list scrollable-container">
										<div class="row row-bordered g-0 overflow-visible">
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-calendar icon-26px text-heading"></i>
														</span>
														<a href="{{ url("app/calendar") }}" class="stretched-link">Calendar</a>
														<small>Appointments</small>
												</div>
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-file-dollar icon-26px text-heading"></i>
														</span>
														<a href="{{ url("app/invoice/list") }}" class="stretched-link">Invoice App</a>
														<small>Manage Accounts</small>
												</div>
										</div>
										<div class="row row-bordered g-0 overflow-visible">
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-user icon-26px text-heading"></i>
														</span>
														<a href="{{ url("app/user/list") }}" class="stretched-link">User App</a>
														<small>Manage Users</small>
												</div>
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-users icon-26px text-heading"></i>
														</span>
														<a href="{{ url("app/access-roles") }}" class="stretched-link">Role Management</a>
														<small>Permission</small>
												</div>
										</div>
										<div class="row row-bordered g-0 overflow-visible">
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-device-desktop-analytics icon-26px text-heading"></i>
														</span>
														<a href="{{ url("/") }}" class="stretched-link">Dashboard</a>
														<small>User Dashboard</small>
												</div>
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-settings icon-26px text-heading"></i>
														</span>
														<a href="{{ url("pages/account-settings-account") }}" class="stretched-link">Setting</a>
														<small>Account Settings</small>
												</div>
										</div>
										<div class="row row-bordered g-0 overflow-visible">
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-help-circle icon-26px text-heading"></i>
														</span>
														<a href="{{ url("pages/faq") }}" class="stretched-link">FAQs</a>
														<small>FAQs & Articles</small>
												</div>
												<div class="dropdown-shortcuts-item col">
														<span class="dropdown-shortcuts-icon rounded-circle mb-3">
																<i class="icon-base ti tabler-square icon-26px text-heading"></i>
														</span>
														<a href="{{ url("modal-examples") }}" class="stretched-link">Modals</a>
														<small>Useful Popups</small>
												</div>
										</div>
								</div>
						</div>
				</li>
				<!-- Quick links -->

				<!-- Notification -->
				{{--  <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-xl-2 me-3">
						<a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
								href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
								<span class="position-relative">
										<i class="icon-base ti tabler-bell icon-22px text-heading"></i>
										<span class="badge rounded-pill bg-danger badge-dot badge-notifications border"></span>
								</span>
						</a>
						<ul class="dropdown-menu dropdown-menu-end p-0">
								<li class="dropdown-menu-header border-bottom">
										<div class="dropdown-header d-flex align-items-center py-3">
												<h6 class="mb-0 me-auto">Notification</h6>
												<div class="d-flex align-items-center h6 mb-0">
														<span class="badge bg-label-primary me-2">8 New</span>
														<a href="javascript:void(0)" class="dropdown-notifications-all btn btn-icon p-2"
																data-bs-toggle="tooltip" data-bs-placement="top" title="Mark all as read"><i
																		class="icon-base ti tabler-mail-opened text-heading"></i></a>
												</div>
										</div>
								</li>
								<li class="dropdown-notifications-list scrollable-container">
										<ul class="list-group list-group-flush">
												<li class="list-group-item list-group-item-action dropdown-notifications-item">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<img src="{{ asset("assets/img/avatars/1.png") }}" alt class="rounded-circle" />
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">Congratulation Lettie 🎉</h6>
																		<small class="d-block text-body mb-1">Won the monthly best seller gold badge</small>
																		<small class="text-body-secondary">1h ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<span class="avatar-initial rounded-circle bg-label-danger">CF</span>
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">Charles Franklin</h6>
																		<small class="d-block text-body mb-1">Accepted your connection</small>
																		<small class="text-body-secondary">12hr ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<img src="{{ asset("assets/img/avatars/2.png") }}" alt class="rounded-circle" />
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">New Message ✉️</h6>
																		<small class="d-block text-body mb-1">You have new message from Natalie</small>
																		<small class="text-body-secondary">1h ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<span class="avatar-initial rounded-circle bg-label-success"><i
																								class="icon-base ti tabler-shopping-cart"></i></span>
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">Whoo! You have new order 🛒</h6>
																		<small class="d-block text-body mb-1">ACME Inc. made new order $1,154</small>
																		<small class="text-body-secondary">1 day ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<img src="{{ asset("assets/img/avatars/9.png") }}" alt class="rounded-circle" />
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">Application has been approved 🚀</h6>
																		<small class="d-block text-body mb-1">Your ABC project application has been approved.</small>
																		<small class="text-body-secondary">2 days ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<span class="avatar-initial rounded-circle bg-label-success"><i
																								class="icon-base ti tabler-chart-pie"></i></span>
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">Monthly report is generated</h6>
																		<small class="d-block text-body mb-1">July monthly financial report is generated </small>
																		<small class="text-body-secondary">3 days ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<img src="{{ asset("assets/img/avatars/5.png") }}" alt class="rounded-circle" />
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">Send connection request</h6>
																		<small class="d-block text-body mb-1">Peter sent you connection request</small>
																		<small class="text-body-secondary">4 days ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<img src="{{ asset("assets/img/avatars/6.png") }}" alt class="rounded-circle" />
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">New message from Jane</h6>
																		<small class="d-block text-body mb-1">Your have new message from Jane</small>
																		<small class="text-body-secondary">5 days ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
												<li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
														<div class="d-flex">
																<div class="me-3 flex-shrink-0">
																		<div class="avatar">
																				<span class="avatar-initial rounded-circle bg-label-warning"><i
																								class="icon-base ti tabler-alert-triangle"></i></span>
																		</div>
																</div>
																<div class="flex-grow-1">
																		<h6 class="small mb-1">CPU is running high</h6>
																		<small class="d-block text-body mb-1">CPU Utilization Percent is currently at 88.63%,</small>
																		<small class="text-body-secondary">5 days ago</small>
																</div>
																<div class="dropdown-notifications-actions flex-shrink-0">
																		<a href="javascript:void(0)" class="dropdown-notifications-read"><span
																						class="badge badge-dot"></span></a>
																		<a href="javascript:void(0)" class="dropdown-notifications-archive"><span
																						class="icon-base ti tabler-x"></span></a>
																</div>
														</div>
												</li>
										</ul>
								</li>
								<li class="border-top">
										<div class="d-grid p-4">
												<a class="btn btn-primary btn-sm d-flex" href="javascript:void(0);">
														<small class="align-middle">View all notifications</small>
												</a>
										</div>
								</li>
						</ul>
				</li>  --}}
				<!--/ Notification -->
				<!-- User -->
				<li class="nav-item navbar-dropdown dropdown-user dropdown">
						<a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
								<div class="avatar avatar-online">
										<img
												src="{{ Auth::user() && isset(Auth::user()->profile_photo_url) ? Auth::user()->profile_photo_url : asset("assets/img/avatars/1.png") }}"
												alt class="rounded-circle user-profile-img" />
								</div>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
								<li>
										<a class="dropdown-item mt-0"
												href="{{ Route::has("profile.show") ? route("profile.show") : url("pages/profile-user") }}">
												<div class="d-flex align-items-center">
														<div class="me-2 flex-shrink-0">
																<div class="avatar avatar-online">
																		<img
																				src="{{ Auth::user() && isset(Auth::user()->profile_photo_url) ? Auth::user()->profile_photo_url : asset("assets/img/avatars/1.png") }}"
																				alt class="rounded-circle user-profile-img" />
																</div>
														</div>
														<div class="flex-grow-1">
																<h6 class="mb-0 user-name">
																		@if (Auth::check())
																				{{ Auth::user()->name }}
																		@else
																				User
																		@endif
																</h6>
																<small class="text-body-secondary">Admin</small>
														</div>
												</div>
										</a>
								</li>
								<li>
										<div class="dropdown-divider mx-n2 my-1"></div>
								</li>
								<li>
										<a class="dropdown-item"
												href="{{ Route::has("profile.show") ? route("profile.show") : url("pages/profile-user") }}">
												<i class="icon-base ti tabler-user icon-md me-3"></i><span class="align-middle">My Profile</span> </a>
								</li>
								{{-- @if (Auth::check() && Laravel\Jetstream\Jetstream::hasApiFeatures())
										<li>
												<a class="dropdown-item" href="{{ route("api-tokens.index") }}">
														<i class="icon-base ti tabler-settings icon-md me-3"></i><span class="align-middle">API Tokens</span>
												</a>
										</li>
								@endif --}}
								{{-- <li>
										<a class="dropdown-item" href="{{ url("pages/account-settings-billing") }}">
												<span class="d-flex align-items-center align-middle">
														<i class="icon-base ti tabler-file-dollar icon-md me-3 flex-shrink-0"></i><span
																class="flex-grow-1 align-middle">Billing</span>
														<span class="badge bg-danger d-flex align-items-center justify-content-center flex-shrink-0">4</span>
												</span>
										</a>
								</li> --}}
								{{-- @if (Auth::User() && Laravel\Jetstream\Jetstream::hasTeamFeatures())
										<li>
												<div class="dropdown-divider mx-n2 my-1"></div>
										</li>
										<li>
												<h6 class="dropdown-header">Manage Team</h6>
										</li>
										<li>
												<div class="dropdown-divider my-1"></div>
										</li>
										<li>
												<a class="dropdown-item"
														href="{{ Auth::user() ? route("teams.show", Auth::user()->currentTeam->id) : "javascript:void(0)" }}">
														<i class="icon-base bx bx-cog icon-md me-3"></i><span>Team Settings</span>
												</a>
										</li> --}}
								{{-- @can("create", Laravel\Jetstream\Jetstream::newTeamModel())
												<li>
														<a class="dropdown-item" href="{{ route("teams.create") }}">
																<i class="icon-base bx bx-user icon-md me-3"></i><span>Create New Team</span>
														</a>
												</li>
										@endcan --}}
								{{-- @if (Auth::user()->allTeams()->count() > 1)
												<li>
														<div class="dropdown-divider my-1"></div>
												</li>
												<li>
														<h6 class="dropdown-header">Switch Teams</h6>
												</li>
												<li>
														<div class="dropdown-divider my-1"></div>
												</li>
										@endif --}}
								{{-- @if (Auth::user())
												@foreach (Auth::user()->allTeams() as $team) --}}
								{{-- Below commented code read by artisan command while installing jetstream. !! Do not remove if you want to use jetstream. --}}

								{{-- <x-switchable-team :team="$team" /> --}}
								{{-- @endforeach
										@endif --}}
								{{-- @endif --}}
								<li>
										<div class="dropdown-divider mx-n2 my-1"></div>
								</li>
								@if (Auth::check())
										<li>
												<a class="btn btn-sm btn-danger d-flex" id="logout_btn" href="{{ route("logout") }}"
														onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
														<small class="align-middle">Logout</small>
														<i class="icon-base ti tabler-login icon-14px ms-2"></i>
														{{-- <i class="icon-base bx bx-power-off icon-md me-3"></i><span>Logout</span> --}}
												</a>
										</li>
										<form method="POST" id="logout-form" action="{{ route("logout") }}">
												@csrf
										</form>
										{{-- @else
										<li>
												<div class="d-grid px-2 pb-1 pt-2">
														<a class="btn btn-sm btn-danger d-flex"
																href="{{ Route::has("login") ? route("login") : url("auth/login-basic") }}" target="_blank">
																<small class="align-middle">Logout</small>
																<i class="icon-base ti tabler-login icon-14px ms-2"></i>
														</a>
												</div>
										</li> --}}
								@endif
						</ul>
				</li>
				<!--/ User -->
		</ul>
</div>

<script>
  const elements = document.querySelectorAll('.bg-primary');
  const mediaQuery = window.matchMedia('(max-width: 800px)');

  function handleTabletChange(e) {
    // Check if the media query is true (less than 800px)
    if (e.matches) {
      elements.forEach(element => {
      element.classList.remove('bg-primary');
      });
    } else {
      // Re-add the class if the screen is larger than 800px
      elements.forEach(element => {
      element.classList.add('bg-primary');
      });
    }
  }
  // Attach listener function on state changes
  mediaQuery.addEventListener('change', handleTabletChange);
  // Initial check to run on page load
  handleTabletChange(mediaQuery);
</script>