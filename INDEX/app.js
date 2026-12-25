document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-confirm]").forEach((button) => {
    button.addEventListener("click", (event) => {
      if (!confirm(button.dataset.confirm || "Are you sure?"))
        event.preventDefault();
    });
  });
  document.querySelectorAll(".date-change").forEach((input) => {
    input.addEventListener("change", () => {
      const form = input.closest("form");
      if (form && form.dataset.autoSubmit === "true") form.submit();
    });
  });
});
