@props([
    'row',
    'buttons' => []
])

<div class="d-flex align-items-center justify-content-center gap-1">
    @foreach($buttons as $button)
        @php
            $canShow = auth()->user()->can($button['permission']);
            if(isset($button['show_if_deleted'])) {
                $canShow = $canShow && ($row->deleted_at ? $button['show_if_deleted'] : !$button['show_if_deleted']);
            } elseif(isset($button['show_if_deleted']) === false) {
                $canShow = $canShow && !$row->deleted_at;
            }
        @endphp

        @if($canShow)
            <span data-uuid="{{ $row->uuid }}"
                  class="erp-btn-icon btn {{ $button['class'] }} btn-icon waves-effect {{ $button['type'] }}-record"
                  data-bs-toggle="tooltip"
                  data-bs-placement="top"
                  title="{{ $button['title'] }}">
                <i class="icon-base text-{{ explode('-', $button['class'])[1] ?? 'primary' }} {{ $button['icon'] }}"></i>
            </span>
        @endif
    @endforeach
</div>

{{-- Initialize tooltips for this row --}}
<script>
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el)
    });
</script>
