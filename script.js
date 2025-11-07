$(document).ready(function () {
  $("#registrationForm").submit(function (e) {
    e.preventDefault();

    let phone = $("#phone").val();
    if (isNaN(phone) || phone.length != 10) {
      alert("Please enter a valid 10-digit phone number!");
      return;
    }

    $.ajax({
      type: "POST",
      url: "submit.php",
      data: $(this).serialize(),
      success: function (response) {
        $("#output").html(response);
        $("#registrationForm")[0].reset();
      },
      error: function () {
        alert("Error submitting form. Try again!");
      }
    });
  });
});
