
<style>
    .footer {
        font-family: "Poppins", sans-serif;
        width: 100%;
        font-size: 0.629rem;
        font-weight: 500;
        padding: 10px 0;
        border-top: 1px solid #0b3a7e;
        color: #0b3a7e;
    }
    .footer .left {
        float: left;
        color: #0b3a7e;
    }
    .footer .right {
        float: right;
        text-transform: uppercase;
        font-weight: 600;
        /*color: #636a77;*/
    }
    .companyName-footer {
        text-transform: uppercase;
        font-weight: 600;
    }
</style>

<div class="footer" style="width: 100%; font-size: 14px; margin: 0 40px">
    <div class="left">
        <span class="companyName-footer">{{ $organization->name }}</span> | Powered by {{ env('APP_NAME') }}
    </div>
    <div class="right">Page <span class="pageNumber"></span> of <span class="totalPages"></div>
</div>