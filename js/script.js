document.addEventListener("DOMContentLoaded", function () {
  const darkModeToggle = document.getElementById("darkModeToggle");
  const body = document.getElementById("body");

  function setTheme(isDarkMode) {
    if (isDarkMode) {
      body.classList.add("dark-mode");
      darkModeToggle.checked = true;
      localStorage.setItem("theme", "dark");
    } else {
      body.classList.remove("dark-mode");
      darkModeToggle.checked = false;
      localStorage.setItem("theme", "light");
    }
  }

  const savedTheme = localStorage.getItem("theme");
  if (savedTheme === "dark") {
    setTheme(true);
  } else {
    setTheme(false);
  }

  darkModeToggle.addEventListener("change", function () {
    setTheme(this.checked);
  });
});
