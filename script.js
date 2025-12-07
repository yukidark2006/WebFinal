document.addEventListener("DOMContentLoaded", function() {
  const forms = document.querySelectorAll("form");

  forms.forEach(form => {
    form.addEventListener("submit", function(event) {
      const inputs = form.querySelectorAll("input[required], textarea[required]");
      let valid = true;

      inputs.forEach(input => {
        if (!input.value.trim()) {
          alert("Please fill out the " + input.name + " field before submitting.");
          valid = false;
        }
      });

      if (!valid) event.preventDefault();
    });
  });
});
