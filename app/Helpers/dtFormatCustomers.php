<?php

function csID($id)
{
    $html =
    '<td>
        <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select invoice" value="' . $id . '">
    </td>';

    return $html;
}

function codeFormat($customer)
{
    $html = '
        <td>
            <a
                data-bs-toggle="offcanvas"
                href="#entity-update"
                role="button"
                aria-controls="customerUpdate"
                
                data-name = "' . $customer->entry . '"
                data-tin = "' . $customer->tin . '"
                data-address = "' . $customer->address . '"
                data-atc_id = "' . $customer->atc_id . '"
                data-vat_type = "' . $customer->vat_type . '"
                data-created_at = "' . $customer->created_at . '"
                id="update_link">' . $customer->code . '
            </a>
        </td>
    ';
    $html2 = '<a href="#">' . $customer->code . '</a>';

    return $html;
}
