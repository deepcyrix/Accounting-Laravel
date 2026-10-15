@forelse ($items as $item)
  @include('bir-forms._partials.form-2307-row', ['item' => $item, 'moved' => $moved ?? false])
@empty
  <tr class="empty-row">
    <td colspan="7" class="text-center text-muted py-4">No data available</td>
  </tr>
@endforelse
