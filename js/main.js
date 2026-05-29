// Mobile Sidebar Toggle Logic
document.addEventListener("DOMContentLoaded", () => {
  const menuToggle = document.getElementById("menu-toggle");
  const sidebar = document.querySelector(".sidebar");

  if (menuToggle && sidebar) {
    menuToggle.addEventListener("click", (e) => {
      e.stopPropagation();
      sidebar.classList.toggle("sidebar-open");
    });

    document.addEventListener("click", (e) => {
      if (
        sidebar.classList.contains("sidebar-open") &&
        !sidebar.contains(e.target) &&
        !menuToggle.contains(e.target)
      ) {
        sidebar.classList.remove("sidebar-open");
      }
    });
  }
});
