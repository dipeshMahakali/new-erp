@canany($permissions)
<div class="dropdown">
    <button class="btn btn-primary dropdown-toggle btn-sm fw-bold" type="button" id="collectionBtn" data-bs-toggle="dropdown"
        aria-expanded="false">
        <!-- Hardcoded Upload SVG -->
        @include('icons.upload')
        {{ $label }}
    </button>
    <ul class="dropdown-menu" aria-labelledby="collectionBtn">
        @foreach ($actions as $action)
            @can($action['permission'])
                <li>
                    <a class="dropdown-item" href="#" id="{{ $action['id'] }}" data-format="{{ $action['format'] }}">
                        @if($action['label'] === 'Print')
                            <!-- Hardcoded Printer SVG -->
                            @include('icons.print')

                        @elseif($action['label'] === 'Excel')
                            <!-- Hardcoded Excel SVG -->
                            @include('icons.xlsx')

                        @elseif($action['label'] === 'CSV')
                            <!-- Hardcoded CSV SVG -->
                            @include('icons.csv')
                            
                        @endif
                        {{ $action['label'] }}
                    </a>
                </li>
            @endcan
        @endforeach
    </ul>
</div>
@endcanany
