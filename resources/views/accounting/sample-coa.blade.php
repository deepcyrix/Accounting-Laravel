@extends('_layouts.portal')

@section('title', 'Chart of Accounts')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/inflows/forms.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/pages/outflows.css')}}">
@include('_partials.solarform-style')
<style>
  .coa-tree-table {
    border-collapse: separate;
    border-spacing: 0 6px;
    width: 100%;
  }

  .coa-tree-table th {
    background-color: #f8f9fa;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
    font-weight: 600;
  }

  .coa-label {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .coa-indent {
    display: inline-block;
    width: var(--indent, 0px);
  }

  .coa-row {
    background-color: #fff;
    transition: background-color 0.2s ease;
  }

  .coa-row:hover {
    background-color: #f1f3f5;
  }

  .coa-toggle {
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 14px;
  }

  .coa-toggle:focus {
    outline: none;
  }

  .coa-category {
    font-weight: 700;
    background: #eef2ff;
  }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="page-title mb-0">Chart of Accounts</h2>
      <div class="text-muted">Manage all accounts by category</div>
    </div>
    <a href="" class="btn btn-primary">
      <i class="ti ti-plus"></i> New Account
    </a>
  </div>

  <div class="card">
    <div class="card-body">
      <table class="table coa-tree-table align-middle">
        <thead>
          <tr>
            <th width="40%">Account Name</th>
            <th width="15%">Code</th>
            <th width="30%">Description</th>
            <th width="15%" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Example: Root Categories -->
          <tr class="coa-row coa-category">
            <td><div class="coa-label"><i class="ti ti-building-bank"></i> Asset</div></td>
            <td>COA-0001</td>
            <td>Main asset accounts</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary"><i class="ti ti-plus"></i></button>
            </td>
          </tr>

          <!-- Child Example -->
          <tr class="coa-row">
            <td>
              <div class="coa-label">
                <span class="coa-indent" style="--indent: 20px;"></span>
                <button class="coa-toggle" data-bs-toggle="collapse" data-bs-target="#cash-children" aria-expanded="true">
                  <i class="ti ti-chevron-down"></i>
                </button>
                Cash
              </div>
            </td>
            <td>COA-0002</td>
            <td>Liquid asset accounts</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-secondary"><i class="ti ti-edit"></i></button>
            </td>
          </tr>

          <!-- Grandchild Example -->
          <tr class="collapse show" id="cash-children">
            <td>
              <div class="coa-label">
                <span class="coa-indent" style="--indent: 40px;"></span>
                Petty Cash
              </div>
            </td>
            <td>COA-0003</td>
            <td>Small cash fund</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-secondary"><i class="ti ti-edit"></i></button>
            </td>
          </tr>

          <tr class="coa-row coa-category">
            <td><div class="coa-label"><i class="ti ti-briefcase"></i> Liability</div></td>
            <td>COA-0004</td>
            <td>Obligations & payables</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary"><i class="ti ti-plus"></i></button>
            </td>
          </tr>

          <tr class="coa-row coa-category">
            <td><div class="coa-label"><i class="ti ti-scale"></i> Equity</div></td>
            <td>COA-0005</td>
            <td>Owner’s equity accounts</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary"><i class="ti ti-plus"></i></button>
            </td>
          </tr>

          <tr class="coa-row coa-category">
            <td><div class="coa-label"><i class="ti ti-shopping-cart"></i> Sales</div></td>
            <td>COA-0006</td>
            <td>Revenue and income accounts</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary"><i class="ti ti-plus"></i></button>
            </td>
          </tr>

          <tr class="coa-row coa-category">
            <td><div class="coa-label"><i class="ti ti-receipt"></i> Expenses</div></td>
            <td>COA-0007</td>
            <td>Operational costs & expenses</td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary"><i class="ti ti-plus"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
