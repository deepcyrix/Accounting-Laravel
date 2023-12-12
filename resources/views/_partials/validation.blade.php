<span class="valid-feedback">
  {{ isset($valid)? $valid : 'Looks good!' }}
</span>
<span class="invalid-feedback">
  {{ isset($invalid)? 'Please '. $invalid : 'Missing data!' }}
</span>