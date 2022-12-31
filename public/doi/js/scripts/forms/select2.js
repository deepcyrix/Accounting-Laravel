// Select2 Basics
$('.basic').select2({
  dropdownAutoWidth: true,
  width: '100%'
});

// Select2 with Flag
$(".flag").select2({
  templateResult: formatState,
  templateSelection: formatState,
  dropdownAutoWidth: true,
  width: '100%'
  });
  function formatState (state) {
  if (!state.id) {
      return state.text;
  }
  var baseUrl = state.element.value.toLowerCase()
  var $state = $(`<span class="d-flex align-items-center"><span class="flag flag-country-`+baseUrl+` me-1"></span>`+state.text+` </span>`);
  return $state;
};

// Select2 with Avatar
$(".avatarselect").select2({
  templateResult: formatResult,
  templateSelection: formatSelect,
  dropdownAutoWidth: true,
  width: '100%'
});
function formatSelect (avatar) {
  if (!avatar.id) {
    return avatar.text;
  }
  var baseUrl = avatar.element.value.toLowerCase()
  var $avatar = $(`<span class="d-flex align-items-center"><img src="/static/avatars/`+baseUrl+`.jpg" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
  return $avatar;
};
function formatResult (avatar) {
  if (!avatar.id) {
    return avatar.text;
  }
  var baseUrl = avatar.element.value.toLowerCase()
  var $avatar = $(`<span class="d-flex align-items-center"><img src="/static/avatars/`+baseUrl+`.jpg" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
  return $avatar;
};

// Select2 with Label
$(".label").select2({
  templateSelection: formatSelect1,
  templateResult: formatResult1,
  dropdownAutoWidth: true,
  width: '100%'
});
function formatSelect1 (label) {
  if (!label.id) {
    return label.text;
  }
  var labell = label.element.value.toLowerCase()
  var $label = $(`<span><span class="badge bg-blue-lt">`+labell+`</span> `+label.text+`</span>`);
  return $label;
};
function formatResult1 (label) {
  if (!label.id) {
    return label.text;
  }
  var labell = label.element.value.toLowerCase()
  var $label = $(`<span><span class="badge bg-blue-lt">`+labell+`</span> `+label.text+`</span>`);
  return $label;
};