
@extends('layouts.layoutMaster')
@section('title', __('Dairy Analysis | Analysis'))

@section('vendor-style')
    @vite([
        //select2
        'resources/assets/vendor/libs/select2/select2.scss',
        //sweetalert2
        'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
        //datatables
        'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
        'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
        //form validation
        'resources/assets/vendor/libs/@form-validation/form-validation.scss',
    ])
  
    <style>
           /* --- Base Voucher Theme --- */
        body.voucher {
            font-family: "Inter", "Segoe UI", sans-serif;
            font-size: 0.9rem;
            background-color: #f8faf9;
        }

        /* --- Purchase Voucher Theme --- */
        body.purchase-voucher {
            --primary-color: #5d30af;;
            --primary-light: #eae8f5ff;
            --text-dark: #1B5E20;
        }

        /* --- Toolbar --- */
        .voucher-toolbar {
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 8px;
        }

        .voucher-body {
            background-color: var(--primary-light);
            color: var(--primary-light);
            border : 1px solid  var(--primary-color) !important;
        }

        table thead tr th {
            background-color: #ffffff85 !important;
            padding: 5px !important;
            font-size: 14px !important;
            border: 1px solid #BFBFBF !important;
            font-weight: 600 !important;
            padding-left: 3px !important;
            padding-right: 3px !important;
            text-transform: capitalize !important;

        }
        table{
            min-height: 17rem;
        }
        table tbody tr td {
            padding: 0px !important;
            /* font-size: 13px !important; */
            border: 1px solid #BFBFBF !important;
            /* line-height: 1.2rem !important; */

        }

        .x-small {
            font-size: 0.7825rem !important;
        }

        input {
            padding-left: 3px !important;
            padding-right: 3px !important;
            padding-top: 3px !important;
            padding-bottom: 3px !important;
        }

        /* Select2 single selection box */
        .select2-container .select2-selection--single {
            height: 37px !important;
            border-radius: 10rem !important;
            font-family: Arial, Helvetica, sans-serif !important;
            font-weight: 600 !important;
            padding: 7px 50px !important;
            background-color: #fff !important;
            border: 2px solid #ccc !important;
            color: #7367f0b3 !important;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Text inside select box */
        .select2-container .select2-selection--single .select2-selection__rendered {
            padding: 0 !important;
            margin: 0 !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            line-height: normal !important;
            color: #05468c !important;
            padding-left: 35px !important;
            /* avoid mismatch */
        }

        .overlap-resolve{
            overflow: hidden;
            text-overflow: ellipsis;
        }
 
        .net-amount-details{
            line-height: 1.4;
            max-height: 32px;
            width: 13rem;
            font-size: x-small;
        }
        @media screen and (max-width: 1200px) {
            .net-amount-details{
                font-size: xx-small;
            }
        }
        /* Arrow on the left */
        .select2-selection__arrow {
            left: 5px !important;
            /* distance from left edge */
            right: auto !important;
            /* disable right positioning */
            height: 100%;
            /* full height of select box */
            top: 0;
        }


        /* Dropdown options */
        .select2-results__option {
            padding: 4px 6px !important;
            font-size: 0.9600rem !important;
        }

        .select2-results__option--highlighted {
            background: #f0f0f0 !important;
            color: #000 !important;
        }

        .select2-selection--single {
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--single {
            background-color: #ffffffff !important;
            color: #000000ff !important;
            border-color: #666 !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--single .select2-selection__arrow {
            color: #000000ff !important;
        }

        .select2-container--default.select2-container--focus .select2-selection__rendered {
            color: #000000ff !important;
        }

        .xxl-small {
            font-size: 0.880rem !important;
        }

    </style>

@endsection

<!-- Vendor Script -->
@section('vendor-script')
    @vite([
        //select2
        'resources/assets/vendor/libs/select2/select2.js',
        //datatables
        'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
        //form validation
        'resources/assets/vendor/libs/@form-validation/popular.js',
        'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
        'resources/assets/vendor/libs/@form-validation/auto-focus.js',
        //sweetalert2
        'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
        //Date
        'resources/assets/vendor/libs/cleave-zen/cleave-zen.js',
        'resources/assets/vendor/libs/moment/moment.js',
    ])
@endsection

@section('page-script')
    @vite(['resources/js/analysis/dairy-analysis.js'])
@endsection
@section('content')

    <body class="voucher purchase-voucher">
        <div class="voucher-container container">
            <!-- Toolbar -->
            <div class="voucher-toolbar d-flex justify-content-between align-items-center px-3 py-2 shadow-sm rounded-3 position-relative">
                <div>
                    <a href="" class="btn btn-sm btn-light"> 
                        <i class="ti tabler-edit me-2"></i>
                         Edit </a>
                </div>

                <!-- Center: Page Title -->
                <h6 class="fw-bold m-0 text-center flex-grow-1 text-white">
                    Dairy Analysis
                </h6>

                <!-- Right: Shortcut Dropdown -->
                <div class="dropdown">
                    <button id="shortcutDropdownBtn" class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ti tabler-keyboard-filled text-secondary me-1"></i>Shortcuts
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="max-height: 400px; overflow-y: auto;">
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>S</kbd> → Save</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>O</kbd> → P.O.</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>G</kbd> → GRN</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>L</kbd> → Ledger</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>U</kbd> → P.O List</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>R</kbd> → GRN List</span></li>
                        <li><span class="dropdown-item"><kbd>Alt</kbd> + <kbd>P</kbd> → Invoice List</span></li>
                    </ul>
                </div>
            </div>
            <!-- Voucher Card -->
            <div class="card voucher-card border-0 shadow-sm mt-3 rounded-4 voucher-body">
                <div class="card-body px-4 py-2">
                    <x-form id="dairy_analysis_form">
                        <x-input type="hidden" name="uuid" id="uuid"
                            value="{{ \Illuminate\Support\Str::uuid() }}" />
                        <x-input type="hidden" name="form_mode" id="form_mode"
                            value="create" />

                        <!-- Row 1 -->
                        <div class="row g-3">
                            <div class="col-lg-12 mt-0">
                                <!-- Sales Details -->
                                <div class="container-fluid py-2 bg-[#f9f9f7] min-h-screen">
                                    <!-- Search Area -->
                                    <div class="card shadow-sm rounded-4 p-2 mb-2 mt-1 bg-white border-0">
                                        <div class="row align-items-center">
                                            <div class="col-lg-3 col-md-3 d-flex justify-content-start align-items-center gap-4">
                                                <div>
                                                    <select class="form-select rounded-pill findArea" placeholder="Search sales bill no..." style="max-width: 150px;">
                                                        <option>Bill No</option>
                                                        <option value="2365">2365</option>
                                                        <option value="4561">4561</option>
                                                        <option value="4181">4181</option>
                                                        <option value="4364">4364</option>
                                                    </select>
                                                    <!-- <input type="text" class="form-control rounded-end-pill border-start-0 findArea" > -->
                                                </div>
                                                <div>
                                                    <button type="button" id='findDetails' class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                                                        <i class="ti tabler-search me-1"></i> Find
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-lg-9 col-md-9 d-flex justify-content-end align-items-center">
                                                <div class="d-flex gap-4">
                                                    <button type='button' id='printPdf' class="btn btn-white d-none text-warning shadow-sm px-2 rounded-pill">
                                                        <i class="ti tabler-pdf me-1"></i> <span>Print</span>
                                                    </button>
                                                    <button type='button' id='sendEmail' class="btn btn-white d-none text-success shadow-sm px-2 rounded-pill">
                                                        <i class="ti tabler-mail-share me-1"></i> <span>Send Email</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sales & Purchase Summary -->
                                    <div class="row g-2">
                                        <div class="col-lg-5">
                                        <div class="card border-0 shadow-sm rounded-4">
                                            <div class="card-header bg-primary bg-opacity-10 text-primary fw-bold rounded-top-4 mb-2" style="padding:0.6rem;">
                                                <i class="menu-icon icon-base ti tabler-chart-histogram me-1"></i>
                                                Sales Summary
                                            </div>
                                            <div class="card-body" style="height:9rem">
                                            <div class="row gy-2">
                                                <div class="col-12"><strong>Name:</strong> <span id="sale_name" class="fw-bold">—</span></div>
                                                <div class="col-6 text-nowrap"><strong>Bill No:</strong> <span id="sale_bill_no">—</span></div>
                                                <div class="col-6 text-nowrap"><strong>Date:</strong> <span id="sale_date">—</span></div>
                                                <div class="col-6 text-nowrap"><strong>GRN No:</strong> <span id="sale_grn_no">—</span></div>
                                                <div class="col-6 text-nowrap overlap-resolve"><strong>Vehicle No.:</strong> <span id="sale_vehicle_no">—</span></div>
                                                <div class="col-6 text-nowrap"><strong>City:</strong> <span id="sale_city">—</span></div>
                                                <div class="col-6 text-nowrap"><strong>Gross Qty:</strong> <span id="sale_gross_qnt">—</span></div>
                                                <div class="col-6 text-nowrap"><strong>Incl Tax Rate:</strong> <span id="sale_tax_rate">—</span></div>
                                                <div class="col-6 text-nowrap"><strong>Amount:</strong> <span id="sale_amount">—</span></div>
                                            </div>
                                            </div>
                                        </div>
                                        </div>

                                        <div class="col-lg-7">
                                            <div class="card border-0 shadow-sm rounded-4">
                                                <div class="card-header bg-primary bg-opacity-10 text-primary fw-bold rounded-top-4 mb-2" style="padding:0.6rem;">
                                                    <i class="menu-icon icon-base ti tabler-shopping-cart me-1"></i>
                                                    Purchase Summary
                                                </div>
                                                <div class="card-body" style="height:9rem">
                                                    <div class="row gy-2">
                                                        <div class="col-12 text-nowrap"><strong>Name:</strong> <span id="purchase_name" class="fw-bold">—</span></div>
                                                        <div class="col-4 text-nowrap"><strong>Bill No:</strong> <span id="purchase_bill_no">—</span></div>
                                                        <div class="col-4 text-nowrap"><strong>Date:</strong> <span id="purchase_date">—</span></div>
                                                        <div class="col-4 text-nowrap"><strong>GRN No:</strong> <span id="purchase_grn_no">—</span></div>
                                                        <div class="col-4 text-nowrap overlap-resolve"><strong>City:</strong> <span id="purchase_city">—</span></div>
                                                        <div class="col-4 text-nowrap overlap-resolve"><strong>Destination:</strong> <span id="purchase_destination">—</span></div>
                                                        <div class="col-4 text-nowrap overlap-resolve"><strong>Vehicle No.:</strong> <span id="purchase_vehicle_no">—</span></div>
                                                        <div class="col-4 text-nowrap"><strong>Gross Qty:</strong> <span id="purchase_gross_qty">—</span></div>
                                                        <div class="col-4 text-nowrap overlap-resolve"><strong>Condition:</strong> <span id="purchase_condition">—</span></div>
                                                        <div class="col-4 text-nowrap"><strong>Product:</strong> <span id="purchase_product">—</span></div>
                                                        <div class="col-4 text-nowrap"><strong>Incl Tax Rate:</strong> <span id="purchase_tax_rate">—</span></div>
                                                        <div class="col-8 d-flex text-nowrap gap-1"><strong>Incl Amt:</strong> 
                                                            <span class="text-nowrap" id="purchase_net_amount">—</span>
                                                            <span class="detail-span d-none flex-grow-1 bg-primary bg-opacity-10 border rounded px-0 py-0 small text-muted text-nowrap fw-bold shadow-sm net-amount-details"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bill Details Table -->
                                    <div class="card mt-2 border-0 shadow-sm rounded-4">
                                        <div class="card-header bg-white fw-semibold rounded-top-4 d-flex justify-content-between align-items-center" style="padding: 0.7rem; padding-bottom: 0rem;">
                                            <span>Parameter Details</span>
                                        </div>
                                        <div class="table-responsive p-3">
                                            <table class="table table-hover align-middle text-center mb-0">
                                                <thead class="table-light bg-primary bg-opacity-25 text-nowrap">
                                                <tr>
                                                    <th>Element</th>
                                                    <th>Guarantee</th>
                                                    <th style="width:10rem" class="px-4">Actual</th>
                                                    <th>Difference%</th>
                                                    <th>Sales Rebate</th>
                                                    <th>Sales Premium</th>
                                                    <th>Purch. Rebate</th>
                                                    <th>Purch. Premium</th>
                                                </tr>
                                                </thead>
                                                <tbody id="parameterTable">
                                                    <tr>
                                                        <td colspan="8" class="text-muted">No data available.</td>
                                                    </tr>
                                                </tbody>
                                                <tfoot id="paraTotal">

                                                </tfoot>
                                            </table>
                                            <div class="d-flex justify-content-center align-items-center mt-2 gap-4">
                                                <button type='submit' id='saveBtn' class="btn btn-white text-primary shadow-sm px-2 rounded-pill">
                                                    <i class="ti tabler-device-floppy me-1"></i> <span>Save</span>
                                                </button>
                                                <button type='reset' id='cancelBtn' class="btn btn-white text-danger shadow-sm px-2 rounded-pill">
                                                    <i class="ti tabler-cancel me-1"></i> <span>Cancel</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-form>
                </div>
            </div>
        </div>
    </body>

@endsection
