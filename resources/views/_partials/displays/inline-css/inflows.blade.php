<style>
  /* Show and Print stylesheets of inflows document forms */

  /*.client-logo {
    max-width: 95% !important;
    /*max-height: 75px;*
    max-height: 45px;
  }
  #company-identity {
    width: 39%;
    float: left;
    height: 74px;
    max-height: 74px;
  }
  #company-name {
    font-weight: 600;
    font-size: 25px;
    transition: font-size 0.2s ease;
  }
  #company-info {
    width:27%;
  }
  #company-address {
    width:34%;
  }*/
  #customer-name {
    color:#3a3a3a;
  }
  #customer-address2 {
    padding-left: 62px
  }
  .form-title {
    font-size: 2.2rem
  }
  .form-title-pbi {
    font-size: 1.6rem !important
  }
  #doc-items .sub-item {
    font-style: italic;
  }
  #doc-notes {
    /*width: 53%;*/
  }
  .doc-preview #total-breakdown {
    /*width: 47% !important;*/
  }
  table#breakdowns tr > td {
    padding: 0.2em 0;
  }
  table#breakdowns tr {
    border: transparent !important;
  }
  table#breakdowns tr td:first-child {
    font-weight: 500;
    padding-left: 0.65em;
  }
  table#breakdowns tr td:nth-child(2) {
    padding-left: 4em;
    padding-right: 0.65em;
  }
  tr#total-1 td {
    border-top: 2px solid rgba(98, 105, 118, 0.16) !important;
    background-color: #f2f3f4;
    font-weight: 700 !important;
    font-size: 1.05em;
  }
  td#less-withholding-title {
    font-size: 0.95em;
  }
  tr#total-2 td {
    border-top: 4px double rgba(98, 105, 118, 0.16) !important;
    font-weight: 600 !important;
    background-color: #f7f7f7;
  }
  section#doc-footer {
    padding-bottom: 2em;
  }
  div.admin-section {
    border-bottom: 2px dashed lightgray;
    text-align: center;
    height: 10px;
    margin: 20em -1.4em 0;
  }
  div.admin-section span {
    background: #fff;
    padding: 0 5px;
    color: darkgray;
    font-weight: 600;
    font-size: 1.1em;
  }
  /*.approvals {
    padding-top: 4em;
  }*/
  /*.signatory-entry {
    padding-top: 4em !important;
  }*/
  /*#edit-signatories,
  #doc-footer{
    display: none;
  }*/
  #btn-print, #btn-download {
    position: relative;
  }
  #button-text {
    visibility: visible;
  }
  .spinner-primary {
    border-color: var(--tblr-primary) !important;
  }
  #btn-spinner {
    width: 1.5em;
    height: 1.5em;
    border-width: 0.15em;
  }
  /*#spinner {
    position: absolute;
    display: none;
  }*/
  #btn-print:disabled #button-text {
    visibility: hidden;
  }
  #btn-print:disabled #spinner {
    display: block;
  }
  .signatory-input {
    border: 1px solid #e6e7e9;
    border-radius: 5px;
    padding: 20px !important;
  }
  .signatories-output .signatory-entry {
    padding-top: 4em !important;
  }
  .signatory-entry input {
    font-size: 0.955em;
    padding: 3px;
    border-top: none;
    border-left: none;
    border-right: none;
    border-radius: 0;
  }
  #signatories-input-settings {
    display: none;
  }
  @media screen and (max-width: 480px) {
    /* CSS rules for extra-small screens */
  }

  @media print {
    #form-printable,
    #doc-items-list tbody td {
      font-size: 0.6rem;
    }
    .subtitle {
      font-size: 0.755rem !important;
    }
    /*#print-logo {
      max-width: 95% !important;
      /*max-height: 50px;*
      max-height: 32px;
    }*/
    /*#company-identity {
      height: 35px;
      max-height: 35px;
      /*height: auto;
      max-height: none;*
    }*/
    /*#company-name {
      font-size: 17px;
    }*/
    #customer-address2 {
      padding-left: 48px
    }
    .form-title {
      font-size: 1.7rem;
    }
    .form-title-pbi {
      font-size: 1.2rem !important;
    }
    table#doc-items-list thead th {
      padding-top: 0.7em;
      padding-bottom: 0.6em;
      font-size: 0.8em;
      color: #41454d !important;
      background-color: #dee1e4;
      border-top: 1px solid #b0b5b8 !important;
      border-bottom: 1px solid #b0b5b8 !important;
    }
    table#doc-items-list tbody td {
      padding-top: 0.5em;
      padding-bottom: 0.5em;
      border-top: 1px solid #b0b5b8 !important;
      border-bottom: 1px solid #b0b5b8 !important;
    }
    tr#total-1 td {
      font-size: 1em;
      background-color: #dee1e4;
      border-top: 2px solid #b0b5b8 !important;
    }
    td#less-withholding-title {
      font-size: 0.9em;
    }
    tr#total-2 td {
      background-color: #eeeff0;
      border-top: 3px double #b0b5b8 !important;
    }
    div.admin-section {
      display: none;
    }
    section#doc-footer {
      position: fixed;
      bottom: 0 !important;
      left: 0;
      right: 0;/*
      display: flex;
      justify-content: space-between;*/
    }

    .col-print-1 {width:8%;  float:left;}
    .col-print-2 {width:16%; float:left;}
    .col-print-3 {width:25%; float:left;}
    .col-print-4 {width:33%; float:left;}
    .col-print-5 {width:42%; float:left;}
    .col-print-6 {width:50%; float:left;}
    .col-print-7 {width:58%; float:left;}
    .col-print-8 {width:66%; float:left;}
    .col-print-9 {width:75%; float:left;}
    .col-print-10{width:83%; float:left;}
    .col-print-11{width:92%; float:left;}
    .col-print-12{width:100%; float:left;}

  }

</style>