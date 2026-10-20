<tr @if($moved ?? false) class="moved-row" @endif>
  <td class="sticky-check">
    <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row"
           value="{{ $item['type_key'] }}:{{ $item['id'] }}">
  </td>
  <td class="text-primary sticky-code">
    <a href="{{ route('portal.' . $item['type_key'] . '.show', encrypt($item['code'])) }}" target="_blank" rel="noopener">{{ $item['code'] }}</a>
  </td>
  <td>{{ $item['payee'] }}</td>
  <td>{{ $item['type'] }}</td>
  <td>{{ $item['atc'] }}</td>
  <td>{{ date('M j, Y', strtotime($item['invoice_date'] ?? $item['date'])) }}</td>
  <td class="text-end">
    <a class="modal-trigger-particular"
       type="button"
       data-bs-toggle="modal"
       data-bs-target="#particularModal"
       data-item_id="{{ $item['id'] }}"
       data-type_key="{{ $item['type_key'] }}">
      {{ monefy($item['total_amt']) }}
    </a>
  </td>
</tr>
