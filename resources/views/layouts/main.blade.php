{{-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gudang PT PUAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; }
        .main-content { padding-top: 2rem; padding-bottom: 2rem; }
    </style>
</head>
<body>
    <main>
        
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html> --}}
<!doctype html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gudang PT PUAS</title>
    <link href="{{ asset('dist/css/admin.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://rsms.me/inter/inter.css');
        
        /* Ensure Bootstrap Icons are properly loaded */
        .bi::before,
        [class^="bi-"]::before,
        [class*=" bi-"]::before {
            display: inline-block !important;
            font-family: "bootstrap-icons" !important;
            font-style: normal !important;
            font-weight: normal !important;
            font-variant: normal !important;
            text-transform: none !important;
            line-height: 1 !important;
            -webkit-font-smoothing: antialiased !important;
            -moz-osx-font-smoothing: grayscale !important;
        }
        
        /* Force Bootstrap Icons to show */
        i[class*="bi-"] {
            font-family: "bootstrap-icons" !important;
            font-style: normal !important;
            font-weight: normal !important;
        }
        
        /* Bootstrap Icons fallback - Force content */
        .bi::before {
            display: inline-block !important;
            font-family: "bootstrap-icons" !important;
            font-style: normal !important;
            font-weight: normal !important;
            font-variant: normal !important;
            text-transform: none !important;
            line-height: 1 !important;
            -webkit-font-smoothing: antialiased !important;
            -moz-osx-font-smoothing: grayscale !important;
        }
        
        /* NUCLEAR OPTION: Force all Bootstrap Icons with maximum specificity */
        *[class*="bi-"]::before,
        i[class*="bi-"]::before,
        .bi::before,
        i.bi::before {
            content: attr(data-icon) !important;
            font-family: "bootstrap-icons" !important;
            font-style: normal !important;
            font-weight: normal !important;
            font-variant: normal !important;
            text-transform: none !important;
            line-height: 1 !important;
            -webkit-font-smoothing: antialiased !important;
            -moz-osx-font-smoothing: grayscale !important;
            display: inline-block !important;
        }
        
        /* Fallback for icons without data-icon */
        .bi-box::before { content: "\F1C0" !important; }
        .bi-stack::before { content: "\F1C1" !important; }
        .bi-exclamation-triangle::before { content: "\F33A" !important; }
        .bi-x-circle::before { content: "\F62A" !important; }
        
        /* Specific icon mappings */
        .bi-box::before { content: "\F1C0" !important; }
        .bi-stack::before { content: "\F1C1" !important; }
        .bi-exclamation-triangle::before { content: "\F33A" !important; }
        .bi-x-circle::before { content: "\F62A" !important; }
        .bi-funnel::before { content: "\F2E4" !important; }
        .bi-search::before { content: "\F52A" !important; }
        .bi-building::before { content: "\F1AD" !important; }
        .bi-tags::before { content: "\F5B2" !important; }
        .bi-tag::before { content: "\F5B1" !important; }
        .bi-check-circle::before { content: "\F26A" !important; }
        .bi-exclamation-circle::before { content: "\F282" !important; }
        .bi-question-circle::before { content: "\F29C" !important; }
        .bi-file-earmark-excel::before { content: "\F1C8" !important; }
        .bi-printer::before { content: "\F4A5" !important; }
        .bi-eye::before { content: "\F341" !important; }
        .bi-plus-circle::before { content: "\F4FE" !important; }
        .bi-inbox::before { content: "\F34C" !important; }
    </style>
</head>

<body>
    <div class="page">
        @include('components1.sidebar')
        @include('components1.navbar')
        <div class="page-wrapper">
            @yield('content')
        </div>
    </div>
    <script src="{{ asset('dist/js/tabler.min.js') }}" defer></script>
</body>

</html>
