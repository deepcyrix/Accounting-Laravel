$('.regexInput').on('input', onlyDigits)
function onlyDigits(e) {  
    e = e || window.event;
    var value = $(e.target).val().replace(/[^\d]/g, '');
    $(e.target).val(value);
}