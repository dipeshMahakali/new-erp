<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard - Company Selection</title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- ✅ SweetAlert2 CSS (if using local Vite version) -->
    @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])

    @include('administrator-layout.style')
</head>
<body>
    @include('administrator-layout.navbar')

    @yield('administrator-layout-content')

    <!-- ✅ jQuery (must load before DataTables & Toastr) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- ✅ Bootstrap Bundle JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>


    <!-- ✅ SweetAlert2 JS -->
    @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])

    @yield('administrator-layout-script')

    <!-- ✅ Multi-tab company check -->
    <script>
       document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                const companyId = localStorage.getItem('active_company_id');
                const userUrl = localStorage.getItem('user_url');

                if (!companyId) {
                    location.href = "{{ route('company-selection.index') }}";
                } else if (userUrl) {
                    location.href = userUrl;
                }
            }
        });
    </script>
</body>
</html>
