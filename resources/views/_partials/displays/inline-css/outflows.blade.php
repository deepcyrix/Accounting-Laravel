<style>
  .doc-title h1,
  #doc-title h1,
  #doc-title #doc-id {
    font-weight: 800;
  }
  #doc-id {
    font-size: 1.2em;
  }
  .sign-title {
    font-weight: 500; 
  }
  .outflow-body #tbl-info td {
    padding: 0.6em 0.8em;
  }
  .outflow-body #tbl-info tr {
    border-top: 1px solid #a7a7a7;
    border-left: 1px solid #a7a7a7;
    border-right: 1px solid #a7a7a7;
  }
  .outflow-body #tbl-info tr:last-child {
    border-bottom: 1px solid #a7a7a7;
  }
  .outflow-body #tbl-info td:first-child {
    border-right: 1px solid #a7a7a7;
  }
  .outflow-body .form-check-input:checked {
    background-color: #6d6d6d !important;
  }
  #tbl-info #tbl-exp-breakdown tr,
  #tbl-info #tbl-exp-breakdown th,
  #tbl-info #tbl-exp-breakdown td {
    /* Override border styles for #tbl-exp-breakdown */
    border: none;
  }
  #tbl-exp-breakdown th {
    background-color: transparent !important;
    border-bottom: 2px solid #d8d9db !important;
    padding: 0px 10px 0px 0px !important;
    color: #000;
    font-size: 0.9em;
    font-weight: 600;
  }
  #tbl-exp-breakdown th:first-child{
    padding: 0px 15px 0px 0px !important;
  }
  #tbl-exp-breakdown td:first-child{
    padding: 0px 15px 0px 0px !important;
  }
  #tbl-exp-breakdown td {
    border-bottom: 1px solid #e6e7e9 !important;
    padding: 2px 10px 2px 0px !important;
    /* word-wrap: break-word;         All browsers since IE 5.5+ */
    overflow-wrap: break-word;
  }
  .total-amt-req {
    border-bottom: 3px double #82858b;
    border-top: 1px solid #82858b;
    font-weight: 600;
    width: auto;
  }
  @media print {
    #form-printable,
    #form-printable .form-label {
      font-size: 0.6rem !important;
    }
    #doc-title h1 {
      font-size: 18px;
    }
  }
</style>