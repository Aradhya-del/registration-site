// plug year and basic client-side checks
$("#year").text(new Date().getFullYear());

$(function() {
  // simple client-side validation before submit
  $("#regForm").on("submit", function(e) {
    e.preventDefault(); // we'll submit after validation
    $("#form-message").text("");

    // required fields check
    const name = $("#name").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const consent = $("#consent").is(":checked");

    if (!name || !email || !phone) {
      $("#form-message").text("Please fill all required fields (Name, Email, Phone).");
      return;
    }
    if (!consent) {
      $("#form-message").text("Please confirm the information by checking the box.");
      return;
    }

    // basic email format check (HTML will also check)
    const emailOK = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    if (!emailOK) {
      $("#form-message").text("Please enter a valid email address.");
      return;
    }

    // disable submit to prevent double-click
    $("#submitBtn").prop("disabled", true).text("Submitting...");

    // submit the form via normal POST (non-AJAX) so PHP can render response:
    // create a temporary form and submit to ensure server receives POST (keeps action)
    this.submit();
  });

  // reset button
  $("#resetBtn").on("click", function() {
    $("#regForm")[0].reset();
    $("#form-message").text("");
  });
});
