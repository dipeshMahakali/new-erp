<div class="modal fade" id="{{ $id }}" tabindex="-1" data-bs-backdrop="{{ $backdrop }}" data-bs-keyboard="{{ $keyboard ? 'true' : 'false' }}">
    <div class="modal-dialog {{ $size }}">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header border border-1 bg-secondary-subtle p-2">
                <h5 class="text-primary-emphasis fw-bold font-monospace mb-0 ps-3">
                    {{ $title }}
                </h5>
                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
            </div>

            {{-- Body --}}
            <div class="modal-body border border-1 bg-light-subtle p-2 ps-4 pe-4">
                {{-- Use slot for modal content --}}
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @if(!empty($footerButtons))
                <div class="modal-footer bg-secondary-subtle p-2">
                    @foreach($footerButtons as $button)
                        <x-button 
                            :label="$button['label'] ?? null"
                            :type="$button['type'] ?? 'button'"
                            :form="$button['form'] ?? null"
                            :icon="$button['icon'] ?? null"
                            :id="$button['id'] ?? null"
                            :class="$button['class'] ?? 'btn btn-sm btn-primary'"
                            :spinner="$button['spinner'] ?? true"
                            :form-mode="$button['formMode'] ?? null"
                            data-bs-dismiss="{{ $button['dismiss'] ?? null }}"
                        />
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>
