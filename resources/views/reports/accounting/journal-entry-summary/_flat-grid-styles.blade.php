{{--
    Styles for the flat journal-entry grid.

    Included from the pages' @section('page-styles') block, because the
    portal layout renders that section and never @stack('page-styles').
--}}
@include('_partials.tables.styles.header-dark')
<style>
  /*
   * reports/aging-report/ar-layout.blade.php (included earlier in page-styles)
   * sets `th.dtheader { background: transparent !important; }`, which beats the
   * plain `.dtheader` white rule on specificity. Reclaim it for this grid only.
   */
  .je-flat-table thead th.dtheader { background: #fff !important; }
</style>
<style>
  .je-flat-container { min-width: 0; max-width: 100%; }
  .je-flat-wrapper {
    background: #fff;
    max-height: calc(100vh - 150px);
    overflow: auto;
    -webkit-overflow-scrolling: touch;
  }
  .je-flat-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
  }
  .je-flat-table .merged { background: #ffffff; vertical-align: top; }

  /*
   * Edit-mode controls size to their content instead of being clipped by the
   * column width. `field-sizing` is supported by current Chromium/Safari;
   * width/min-width act as the fallback.
   */
  .je-flat-table .form-control:not(textarea),
  .je-flat-table .form-select {
    field-sizing: content;
    width: auto;
    min-width: 10ch;
    max-width: 22rem;
  }

  /* Text areas keep a readable width and grow vertically with their content. */
  .je-flat-table textarea.form-control {
    field-sizing: content;
    min-height: 3.5rem;
  }

  /* Custom task-select triggers need a floor so long names stay readable. */
  .je-flat-table .ts-trigger { min-width: 12rem; }
  /*
   * Double rule above every journal entry. Each JE is its own <tbody>, so
   * `group-start` marks the first line row of that entry. `double` draws two
   * 1px lines with a 1px gap at 3px.
   */
  .je-flat-table .group-start td { border-top: 3px double rgba(0, 0, 0, 0.35); }
  .je-flat-table td { vertical-align: middle; background: #fff; }

  /*
   * `reports/aging-report/ar-layout.blade.php` (included earlier in
   * page-styles) forces `tbody > tr > td:first-child` to 1.6em with
   * !important. On line rows after the first, the account cell is the first
   * cell (the merged columns only appear on the first row), which indents
   * those rows. Match the normal 0.5rem cell padding so every line aligns.
   */
  .je-flat-table.card-table tbody > tr > td:first-child,
  .je-flat-table.card-table thead > tr > th:first-child {
    padding-left: 0.5rem !important;
  }
  .je-flat-table .text-truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

  /* Sticky header inside the scrollable wrapper. */
  .je-flat-table thead th {
    position: sticky;
    top: 0;
    z-index: 5;
    background: #fff;
  }
  .je-flat-table thead th.dtheader { white-space: nowrap; }

  /* Header cells of the pinned columns stay pinned horizontally too. */
  .je-flat-table thead th.je-sticky-1,
  .je-flat-table thead th.je-sticky-2,
  .je-flat-table thead th.je-sticky-23 {
    z-index: 7;
  }

  /* Sticky Select / Code columns (left edge). */
  .je-flat-table .je-sticky-1 {
    position: sticky;
    left: 0;
    z-index: 3;
    width: 48px;
    min-width: 48px;
    max-width: 48px;
    background: #ffffff;
    text-align: center;
  }
  .je-flat-table .je-sticky-2 {
    position: sticky;
    left: 48px;
    z-index: 3;
    width: 200px;
    min-width: 200px;
    max-width: 200px;
    background: #ffffff;
    overflow: hidden;
    text-overflow: ellipsis;
    box-shadow: 2px 0 4px -2px rgba(0,0,0,.18);
  }

  /* Voucher / Status badges shown as a small note beneath the code. */
  .je-flat-table .je-flat-code-meta .badge {
    font-weight: 400;
    line-height: 1.25;
  }

  /* Sticky Actions column (right edge). */
  .je-flat-table .je-sticky-23 {
    position: sticky;
    right: 0;
    z-index: 3;
    width: 110px;
    min-width: 110px;
    max-width: 110px;
    background: #ffffff;
    box-shadow: -2px 0 4px -2px rgba(0,0,0,.18);
  }




</style>
