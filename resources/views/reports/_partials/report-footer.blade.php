
<style>
    .footer {
        font-family: "Poppins", sans-serif;
        width: 100%;
        font-size: 1rem;
        font-weight: 500;
        padding: 10px 0;
        border-top: 1px solid #0b3a7e;
        color: #0b3a7e;
    }
  .footer .left {
      text-align: left;
      color: #0b3a7e;
  }

  .footer .right {
      text-align: right;
      text-transform: uppercase;
      font-weight: bold; /* CSS2 equivalent of font-weight: 600 */
  }

  .companyName-footer {
      text-transform: uppercase;
      font-weight: bold; /* CSS2 equivalent of font-weight: 600 */
  }

</style>

<div class="footer" id="footer">
  <div class="left">
    <span class="companyName-footer">{{ $organization->name }}</span> | Prepared by {{ env('COMPANY_BRANDING_NAME') }}
  </div>
  <div class="right">
      Page <span class="pageNumber"></span> 
      {{-- of <span class="totalPages"></span> --}}
  </div>
</div>