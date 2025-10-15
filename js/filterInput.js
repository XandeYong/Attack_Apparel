// Restricts input for each element in the set of matched elements to the given inputFilter.
(function($) {
  $.fn.inputFilter = function(inputFilter) {
    return this.on("input keydown keyup mousedown mouseup select contextmenu drop", function() {
      if (inputFilter(this.value)) {
        this.oldValue = this.value;
        this.oldSelectionStart = this.selectionStart;
        this.oldSelectionEnd = this.selectionEnd;
      } else if (this.hasOwnProperty("oldValue")) {
        this.value = this.oldValue;
        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
      } else {
        this.value = "";
      }
    });
  };
}(jQuery));


// Install input filters.
$("#intTextBox").inputFilter(function(value) {
  return /^-?\d*$/.test(value); });
$("#uintTextBox").inputFilter(function(value) {
  return /^\d*$/.test(value); });
$("#intLimitTextBox").inputFilter(function(value) {
  return /^\d*$/.test(value) && (value === "" || parseInt(value) <= 500); });
$("#floatTextBox").inputFilter(function(value) {
  return /^-?\d*[.,]?\d*$/.test(value); });
$("#currencyTextBox").inputFilter(function(value) {
  return /^-?\d*[.,]?\d{0,2}$/.test(value); });
$("#latinTextBox").inputFilter(function(value) {
  return /^[a-z]*$/i.test(value); });
$("#hexTextBox").inputFilter(function(value) {
  return /^[0-9a-f]*$/i.test(value); });
$("#currencyTextBox-c-1").inputFilter(function(value) {
  return /^-?\d*[.,]?\d{0,2}$/.test(value) && (value === "" || parseInt(value) <= 100000); });
$("#currencyTextBox-c-2").inputFilter(function(value) {
  return /^-?\d*[.,]?\d{0,2}$/.test(value) && (value === "" || parseInt(value) <= 100000); });
$("#uintTextBox-limit-1000-c-1").inputFilter(function(value) {
  return /^\d*$/.test(value) && (value === "" || parseInt(value) < 1000); });
$("#uintTextBox-limit-1000-c-2").inputFilter(function(value) {
  return /^\d*$/.test(value) && (value === "" || parseInt(value) < 1000); });