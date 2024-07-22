function obfuscate(code) {
  return btoa(code);
}

function deobfuscate(cipher) {
  return atob(cipher);
}

function calculateDueDate(dynamicDays, invDateFieldId, dueDateFieldId) {
    dynamicDays = parseInt(dynamicDays) || 7;
    var invDate = $('#' + invDateFieldId).val(); // date in YYYY-MM-DD
    var currentDate;
    if (invDate) {
        currentDate = new Date(invDate);
    } else {
        currentDate = new Date();
    }
    
    if (!isNaN(currentDate.getTime())) { // Check if the date is valid
        currentDate.setDate(currentDate.getDate() + dynamicDays);

        var year = currentDate.getFullYear();
        var month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
        var day = currentDate.getDate().toString().padStart(2, '0');

        var formattedDate = year + '-' + month + '-' + day;
        $('#' + dueDateFieldId).val(formattedDate);
    } else {
        console.error("Invalid date provided in the invoice date field.");
    }
}

window.obfuscate = obfuscate;
window.deobfuscate = deobfuscate;
window.calculateDueDate = calculateDueDate;