<p>
  Hello Mr/Mrs. _____
</p>

<p>
  Click the button below to view your _____.
</p>

<a class="btn btn-primary" href="{{ route("portal.{$path}.document", encrypt($module?->code)) }}" target="_blank">
  View {{ $model }}
</a>