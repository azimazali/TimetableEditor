<style>
    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }
        .main-header,
        .main-sidebar,
        .main-footer,
        .control-sidebar,
        .preloader,
        .breadcrumb,
        .no-print,
        .slot-add-link,
        .class-card-actions {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
            background: #fff !important;
        }
        .container,
        .container-fluid {
            max-width: 100% !important;
            padding: 0 !important;
        }
        .timetable-grid-wrapper {
            box-shadow: none !important;
            overflow: visible !important;
        }
        .timetable-grid,
        .class-card {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
