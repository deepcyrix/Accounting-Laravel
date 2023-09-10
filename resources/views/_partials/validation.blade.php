<div class="valid-feedback">
  {{ isset($valid)? $valid : 'Looks good!' }}
</div>
<div class="invalid-feedback">
  {{ isset($invalid)? 'Please '. $invalid : 'Missing data!' }}
</div>