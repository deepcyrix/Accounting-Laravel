
<style type="text/css">
  thead tr { /*border-bottom:2px solid #e8eef7;*//*px solid var(--tblr-primary)*/ }
  th.dtheader { 
    background: transparent/*#f4f7fb*/ /*#fff*/ /*#e8eef7*/ !important;
  }
  tbody > tr > td:first-child { padding-left: 1.6em !important; }
  th.dtheader {color: var(--tblr-primary) !important;}
  .ar-total-amt { font-weight: 500; }
  .last { padding-right: 0.9em !important }
  tfoot.ar-totals-footer { /*border: 2px solid #e8eef7;*//*border-top:2px solid #e3e6e8;*/
    background: #fbfeff/*#f7faff*//*#f4f7fb*/;}
  tfoot.ar-totals-footer td { padding:0.6em !important; }
  tfoot.ar-totals-footer td.ar-total, 
  tbody.ar-totals-footer td.ar-total { 
    border-top: 2px solid #8cb3cc/*#5db5f1*/ ;
    border-bottom: 4px double var(--tblr-primary);
    margin: 20px;
    padding: 20px;
  }
  table#ar-per-cust th, 
  table#ar-per-cust td, 
  table#ar-per-cust tfoot td.ar-total {padding-right: 2em !important}
  th#grand-total { border-left: 2px solid #ededed/*#8cb3cc;*/}
  td#grand-total {
    border-left: 2px solid #ededed/*#f3f2f5*//*#8cb3cc*/;
    background: #fbfdff/*#f7fdff*//*#fafafa*//*#fcfcfc*//*#f9fcff*/;
  }
  table#ar-per-cust td:not(:first-child) {padding:0.6em 2em 0.6em 0.6em!important; }
  .ar-item { border-left: 1px solid #ededed !important }

  .grand-total-line {
    border-top: 2px solid #8cb3cc;
    border-bottom: 4px double var(--tblr-primary) !important;
    margin: 20px;
    padding: 20px;
  }
  .single-rule {
    border-top: 2px solid #8cb3cc;
    border-bottom: 2px solid #8cb3cc;
  }

  .single-rule-bottom {
    border-bottom: 2px solid #8cb3cc;
  }
</style>