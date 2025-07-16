@php
		$containerFooter =
		    isset($configData["contentLayout"]) && $configData["contentLayout"] === "compact"
		        ? "container-xxl"
		        : "container-fluid";
@endphp

<!-- Footer-->
<footer class="content-footer footer bg-footer-theme">
		<div class="{{ $containerFooter }}">
				<div class="footer-container d-flex align-items-center justify-content-between flex-md-row flex-column py-4">
						<div class="text-body">
								&#169;
@php
$yearDisplay = date('Y');
@endphp
{{ $yearDisplay }}<a href="{{ config(" variables.appUrl") ? config("variables.appUrl") : "#" }}" target="_blank"
	class="footer-link fw-bolder">{{ config("variables.appName") ? config("variables.appName") : "" }}</a>
{{ !empty(config("variables.copyrightText")) ? config("variables.copyrightText") : "" }}
								, Copyright <a href="{{ !empty(config("variables.creatorUrl")) ? config("variables.creatorUrl") : "" }}"
										target="_blank"
										class="footer-link">{{ !empty(config("variables.creatorName")) ? config("variables.creatorName") : "" }}</a>
						</div>
						<div class="d-none d-lg-inline-block">
								<a href="{{ config("variables.support") ? config("variables.support") : "#" }}" target="_blank"
										class="footer-link">Support</a>
						</div>
				</div>
		</div>
</footer>
<!-- / Footer -->
