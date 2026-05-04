<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>@yield('title', 'Dokumen')</title>
    <style>
        /* 1. Page Size & Margins */
        @page {
            size: A4;
            margin-top: 0.2in;
            margin-bottom: 1in;
            margin-left: 1in;
            margin-right: 1in;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.15;
            color: #000;
        }

        /* Utilities */
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .text-underline { text-decoration: underline; }
        .text-uppercase { text-transform: uppercase; }

        /* Spacing Rows (empty lines) */
        .spacer {
            height: 12pt;
            display: block;
        }

        /* Font Sizes */
        .fs-16 { font-size: 16pt; }
        .fs-14 { font-size: 14pt; }
        .fs-12 { font-size: 12pt; }
        .fs-10 { font-size: 10pt; }

        /* Header Styles */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4pt;
        }
        
        .header-table td {
            vertical-align: top;
            padding: 0;
        }

        .header-logo-cell {
            width: 1.4in;
        }

        .header-logo-cell img {
            width: 1.30in;
            height: 1.30in;
            object-fit: contain;
        }

        .header-text-cell {
            line-height: 1.15;
            text-align: center;
        }

        .header-text-row {
            display: block;
            height: 16pt;
        }

        .header-divider {
            border-top: 1px solid #000;
            margin: 4pt 0 12pt 0;
        }
        
        @yield('custom_styles')
    </style>
</head>
<body>
    @if(View::hasSection('header'))
        @yield('header')
    @else
        @include('pdf.components.header')
    @endif

    @yield('content')
</body>
</html>