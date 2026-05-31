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

  if (document.body.innerHTML.includes("Machines in Use")) {
    
    const fetchLiveMachineStatus = async () => {
      try {
        const response = await fetch("/api/machine_status.php");
        if (!response.ok) return;
        
        const data = await response.json();

        const listItems = document.querySelectorAll(".list-item-split");
        listItems.forEach(item => {
          const labelEl = item.querySelector(".text-muted");
          const countEl = item.querySelector("strong.text-tertiary");
          
          if (labelEl && countEl) {
            const type = labelEl.textContent.trim().toLowerCase(); 
            
            if (data[type]) {
              countEl.textContent = data[type];
            }
          }
        });
      } catch (error) {
        console.error("Erro na atualização ao vivo:", error);
      }
    };

    setInterval(fetchLiveMachineStatus, 5000);
  }
});