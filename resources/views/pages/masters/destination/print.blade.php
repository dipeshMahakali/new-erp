<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Destinations — Print</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/assets/vendor/scss/core.scss', 'resources/assets/vendor/js/bootstrap.js'])
    <style>
        body {
            font-family: 'Public Sans', sans-serif;
            margin: 0 !important;
            padding: 0 !important;
            /* background: #f9f9f9; */
            color: #333;
        }

        /* ============================
            Accounting Report Standards
            ============================ */

        /* Company Name */
        .report-company {
            font-size: 21px;
            /* ~16pt */
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.2;
            /* margin-bottom: 1px; */
        }

        /* Report Title */
        .report-title {
            font-size: 17px;
            /* ~13pt */
            font-weight: bold;
            text-align: center;
            line-height: 1.2;
            /* margin-bottom: 5px; */
        }

        /* Table Header */
        .report-table thead th {
            font-size: 14px;
            /* ~11pt */
            font-weight: 600;
            border-left: 0;
            border-right: 0;
            border-top: 1px solid #444;
            border-bottom: 1px solid #444;
            /* background-color: #f8f9fa; */
            /* light gray like Bootstrap */

            padding: 6px;
        }

        /* Table Body */
        .report-table tbody td {
            font-size: 13px;
            /* ~10pt */
            font-weight: normal;
            border: 0;
            padding: 2px;
        }

        .report-table tbody {
            border-bottom: 1px solid #444;
        }

        /* Report Footer */
        .report-footer {
            font-size: 12px;
            /* ~9pt */
            font-style: italic;
            color: #6c757d;
            /* Bootstrap muted */
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .report-subtitle {
            font-size: 12px;
            /* ~9.5pt */
            font-weight: normal;
            text-align: center;
            line-height: 1.2;
            /* margin-bottom: 2px; */
        }

        .conditional-page-break {
            page-break-after: always;
        }

        /* ============================
             PRINT STYLES
        ============================ */
        @media print {
            body {
                color: #000;
                /* Ensure black text */
                background: #fff !important;
                /* Remove background colors */
            }

            /* Keep font sizes the same */
            .report-company,
            .report-title,
            .report-subtitle,
            .report-table th,
            .report-table td,
            .report-footer {
                -webkit-print-color-adjust: exact;
                /* Chrome/Safari */
                print-color-adjust: exact;
                /* Firefox */
            }

            /* .report-company,
            .report-subtitle,
            .report-title {
                margin: 0 !important; 
                padding: 0 !important;
                line-height: 1.1 !important; 
            } */

            /* Avoid page breaks inside table rows */
            .report-table tr {
                page-break-inside: avoid;
            }

            /* Conditional page breaks */
            .conditional-page-break {
                page-break-after: always;
            }

            /* Optional: hide elements not needed in print */
            .no-print,
            header,
            footer,
            nav {
                display: none !important;
            }

            /* Force tables to fit page */
            .report-table {
                width: 100%;
                border-collapse: collapse;
            }
            .report-company,
            .report-subtitle,
            .report-title {
                margin: 0 !important;
                /* kill default margins in print */
                padding: 0 !important;
                line-height: 1.1 !important;
                /* tighter line spacing */
            }
        }

        @page {
            margin: 10mm;
            /* Or any value */
        }
    </style>
</head>
@php
$reportTitle = "Destination Report";
$page = 1;
$rowCountOnPage = 0;
$firstPageRows = 35;
$otherPageRows = 38
@endphp

<body>
    <!-- Header -->
    <div class="mb-1">
        <h3 class="report-company p-0 m-0">{{ strtoupper($company->name) }}</h3>
        <h6 class="text-center p-0 m-0 report-subtitle">
            GSTIN : {{ $company->gst_number ?? "" }}
        </h6>
        <h5 class="report-title p-0 m-0" style="letter-spacing: 2px;">
            {{ $reportTitle }}
        </h5>
    </div>

    <div class="mt-2">
        <table class="w-100 report-table">
            <thead>
                <tr>
                    @foreach ($table['head'] as $heading)
                        <th class="{{ $heading['class'] ?? '' }}">
                            {{ $heading['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @forelse($table['body'] as $row)
                    @php
    $rowCountOnPage++;
    $currentPageLimit = $page === 1 ? $firstPageRows : $otherPageRows;
                    @endphp

                    <tr>
                        @foreach ($row as $cell)
                            <td class="{{ $cell['class'] ?? '' }}" style="{{ $cell['style'] ?? '' }}">
                                {{ $cell['value'] }}
                            </td>
                        @endforeach
                    </tr>

                    {{-- Page break --}}
                    @if ($rowCountOnPage >= $currentPageLimit && !$loop->last)
                                @php
        $page++;
        $rowCountOnPage = 0; // reset counter for new page
                                @endphp

                            </tbody>
                        </table>

                        <h6 class="p-0 m-0 text-end" style="font-size: 14px;">cont. on page {{ $page }}...</h6>
                        <div class="conditional-page-break" style="page-break-after: always;"></div>

                        <div>
                            <p class="p-0 m-0" style="font-size: 13px; font-family: 'Courier New', Courier, monospace">
                                {{ strtoupper($company->name) }}
                            </p>
                            <p class="p-0 m-0" style="font-size: 13px; font-family: 'Courier New', Courier, monospace">Page {{ $page }};
                                <span style="letter-spacing: 2px">{{ $reportTitle }}</span>
                            </p>
                        </div>

                        <table class="w-100 report-table">
                            <thead>
                                <tr>
                                    @foreach ($table['head'] as $heading)
                                        <th class="{{ $heading['class'] ?? '' }}">
                                            {{ $heading['label'] }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                    @endif

                @empty
                    <tr>
                        <td colspan="{{ count($table['head']) }}" class="text-center">
                            No records found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <div class="report-footer">
        <span>Prepared By: <strong>{{ auth()->user()->name }}</strong></span>
        <span>Prepared On: <strong>{{ now()->format('d-m-Y H:i:s') }}</strong></span>
    </div>
</body>


<script>
    addEventListener("afterprint", (event) => {
        window.close();
    });
</script>
</body>

</html>