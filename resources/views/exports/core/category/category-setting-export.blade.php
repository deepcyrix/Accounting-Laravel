<table>
  <thead>
    <tr>
      <th>Category Name</th>
      <th>Code</th>
      <th>Description</th>
      <th>Color</th>
      {{-- <th>Parent</th> --}}
      <th>Path Level Guide</th>
      @for($i = 1; $i < $maxLevels; $i++)
        <th>Group Level {{ $i }}</th>
      @endfor
    </tr>
  </thead>
  <tbody>
    @forelse ($categories as $category)
      <tr>
        <!-- Category Name -->
        <td>
          <div>
            {{ $category->name }}
          </div>
        </td>

        <!-- Code -->
        <td>{{ $category->user_code }}</td>
        
        <!-- Description -->
        <td>{{ $category->description }}</td>

        <!-- Color -->
        <td>{{ $category->color }}</td>

        <!-- Parent -->
        {{-- <td>{{ $category->parent?->user_code }}</td> --}}

        <!-- Path Level Guide -->
        @php
          $path = $category->ancestors->pluck('name')->implode(' > ');
        @endphp
        <td>{{ $path }}</td>
        <!-- Group Level -->
        @for($i = 0; $i < $maxLevels; $i++)
          <td>
            {{ $category->level_columns[$i] ?? '' }}
          </td>
        @endfor
      </tr>
    @empty
      <tr>
        <td colspan="6">
          No Data Found
        </td>
      </tr>
    @endforelse
  </tbody>
</table>