var escapeHtml = (unsafe) => {
  return unsafe
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
};

document.addEventListener("DOMContentLoaded", () => {
  const filterCategory = document.getElementById("filter-category");
  const filterStatus = document.getElementById("filter-status");
  const equipmentContainer = document.getElementById("equipment-container");
  const clearBtn = document.querySelector(".filter-action .btn-ghost");

  if (!filterCategory || !filterStatus || !equipmentContainer) return;

  const fetchFilteredEquipment = async () => {
    const url = `/api/api_equipment.php?category=${encodeURIComponent(filterCategory.value)}&status=${encodeURIComponent(filterStatus.value)}`;

    try {
      const response = await fetch(url);
      if (!response.ok) throw new Error(`HTTP Error: ${response.status}`);

      const data = await response.json();
      renderEquipmentDOM(data);
    } catch (error) {
      console.error("Ajax Error:", error);
      equipmentContainer.innerHTML =
        '<p class="text-error">Failed to load equipment.</p>';
    }
  };

  [filterCategory, filterStatus].forEach((selectEl) => {
    selectEl.addEventListener("change", fetchFilteredEquipment);
  });

  if (clearBtn) {
    clearBtn.addEventListener("click", () => {
      filterCategory.value = "All Categories";
      filterStatus.value = "Any Status";
      fetchFilteredEquipment();
    });
  }

  document.addEventListener("change", (e) => {
    if (e.target.name === "start_time") {
      const form = e.target.closest("form");
      if (form) {
        const endTimeInput = form.querySelector('[name="end_time"]');
        if (endTimeInput && e.target.value) {
          const start = new Date(e.target.value);
          const maxEnd = new Date(start.getTime() + 45 * 60000);

          const tzOffset = maxEnd.getTimezoneOffset() * 60000;
          const localISOTime = new Date(maxEnd - tzOffset)
            .toISOString()
            .slice(0, 16);

          endTimeInput.min = e.target.value;
          endTimeInput.max = localISOTime;
        }
      }
    }
  });

  function renderEquipmentDOM(equipmentData) {
    equipmentContainer.innerHTML = "";

    if (equipmentData.length === 0) {
      equipmentContainer.innerHTML = `
                <div class="col-span-full flex flex-col items-center justify-center min-h-empty mb-16">
                    <span class="material-symbols-outlined text-muted text-3xl mb-4" aria-hidden="true">search_off</span>
                    <h2 class="text-xl font-bold text-on-surface mb-2">No equipment found</h2>
                    <p class="text-muted text-base">Try adjusting your filters to find what you're looking for.</p>
                </div>
            `;
      return;
    }

    const isProtected = window.location.pathname.includes("profile.php");
    const storedCsrfToken =
      document.getElementById("csrf_token_store")?.value || "";

    const colorMapping = {
      Cardio: "badge-tertiary",
      Back: "badge-secondary",
      Chest: "badge-primary-container",
      Legs: "badge-secondary",
    };

    const now = new Date();
    const tzOffset = now.getTimezoneOffset() * 60000;
    const localNow = new Date(now - tzOffset);
    const minDate = localNow.toISOString().slice(0, 16);

    const maxDateObj = new Date(localNow.getTime() + 7 * 24 * 60 * 60 * 1000);
    const maxDate = maxDateObj.toISOString().slice(0, 16);

    equipmentData.forEach((eq) => {
      const safeIdentifier = escapeHtml(eq.identifier);
      const safeCategory = escapeHtml(eq.category_name);

      const badgeClass =
        colorMapping[safeCategory] || "badge-primary-container";

      let statusBadge = "";
      if (eq.status === "Maintenance") {
        statusBadge = `<span class="badge bg-error text-background">Maintenance</span>`;
      } else if (isProtected && eq.is_currently_in_use) {
        statusBadge = `<span class="badge" style="background-color: var(--in-use); color: var(--on-in-use);">In Use</span>`;
      } else {
        statusBadge = `<span class="badge" style="background-color: var(--available); color: var(--on-available);">Available</span>`;
      }

      let actionsHtml = "";
      if (isProtected) {
        const actionPath = eq.is_reserved
          ? "/actions/action_cancel_equipment.php"
          : "/actions/action_reserve_equipment.php";

        const isMaintenance = eq.status === "Maintenance";
        const disabledAttr =
          isMaintenance && !eq.is_reserved
            ? 'disabled style="opacity: 0.5; cursor: not-allowed;"'
            : "";

        let formContent = "";

        if (eq.is_reserved) {
          let resInfo = "";
          if (eq.reservation_start && eq.reservation_end) {
            const startDt = new Date(eq.reservation_start);
            const endDt = new Date(eq.reservation_end);
            const day =
              String(startDt.getDate()).padStart(2, "0") +
              " / " +
              String(startDt.getMonth() + 1).padStart(2, "0");
            const timeStr =
              String(startDt.getHours()).padStart(2, "0") +
              ":" +
              String(startDt.getMinutes()).padStart(2, "0") +
              " - " +
              String(endDt.getHours()).padStart(2, "0") +
              ":" +
              String(endDt.getMinutes()).padStart(2, "0");

            resInfo = `
                    <div class="flex justify-between items-center mb-4 px-1">
                        <span class="text-xs font-bold text-on-surface uppercase tracking-wide">Reserved: ${day}</span>
                        <span class="text-sm text-tertiary font-bold">${timeStr}</span>
                    </div>
                `;
          }

          formContent = `
                ${resInfo}
                <button type="submit" class="btn btn-tertiary btn-sm hover-to-danger min-w-action w-full">
                    <div class="text-swap">
                        <span class="text-swap-default">Cancel Reservation</span>
                        <span class="text-swap-hover">Confirm</span>
                    </div>
                </button>
            `;
        } else {
          formContent = `
                <div class="flex flex-col gap-2">
                   <div class="flex items-center gap-2">
                       <span class="material-symbols-outlined text-muted text-sm">schedule</span>
                       <input type="datetime-local" name="start_time" class="input-base text-xs w-full" required min="${minDate}" max="${maxDate}" style="padding: 0.5rem;">
                   </div>
                   <div class="flex items-center gap-2">
                       <span class="material-symbols-outlined text-muted text-sm">update</span>
                       <input type="datetime-local" name="end_time" class="input-base text-xs w-full" required style="padding: 0.5rem;">
                   </div>
               </div>
               <button type="submit" class="btn btn-neutral btn-sm min-w-action w-full" ${disabledAttr}>Reserve</button>
            `;
        }

        actionsHtml = `
            <div class="w-full pt-4" style="margin-top: auto; border-top: 1px solid var(--outline-variant);">
                <form method="POST" action="${actionPath}" class="mb-0 flex flex-col gap-4 w-full">
                    <input type="hidden" name="csrf_token" value="${storedCsrfToken}">
                    <input type="hidden" name="equipment_id" value="${eq.id}">
                    ${formContent}
                </form>
            </div>`;
      }

      const article = document.createElement("article");
      article.className = "card shadow hover-zoom-img flex flex-col";
      article.style.height = "100%";
      article.style.minHeight = "24rem";
      article.innerHTML = `
                <div class="card-image-tall" style="flex-shrink: 0;">
                    <img src="/${eq.image_url}" alt="${safeIdentifier}" class="card-img" loading="lazy" />
                    <span class="badge ${badgeClass} card-badge">${safeCategory}</span>
                    <div class="card-gradient" aria-hidden="true"></div>
                </div>
                <div class="card-content flex flex-col flex-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-on-surface mb-1">${safeIdentifier}</h3>
                        </div>
                        <div class="flex flex-col items-end">
                            ${statusBadge}
                        </div>
                    </div>
                    ${actionsHtml}
                </div>
            `;
      equipmentContainer.appendChild(article);
    });
  }
});

document.addEventListener("submit", async (e) => {
  const form = e.target;
  const action = form.getAttribute("action");

  if (
    action === "/actions/action_cancel_equipment.php" ||
    action === "/actions/action_reserve_equipment.php"
  ) {
    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');

    btn.style.opacity = "0.5";
    btn.disabled = true;

    try {
      const formData = new FormData(form);
      formData.append("ajax", "1");

      const response = await fetch(action, {
        method: "POST",
        body: formData,
      });

      if (!response.ok) throw new Error("Request failed");

      const isCancel = action === "/actions/action_cancel_equipment.php";
      const isMyBookings =
        window.location.pathname.includes("profile.php") &&
        window.location.search.includes("tab=my_bookings");
      const card = form.closest("article.card");

      if (isCancel && isMyBookings && card) {
        card.classList.add("item-exit-active");
        setTimeout(() => card.remove(), 300);
        return;
      }

      const formContainer = form.parentElement;
      const equipmentId = form.querySelector(
        'input[name="equipment_id"]',
      ).value;
      const csrfToken = form.querySelector('input[name="csrf_token"]').value;

      let timeStr = "";

      if (!isCancel) {
        const data = await response.json();
        if (data.start_time && data.end_time) {
          const startDt = new Date(data.start_time);
          const endDt = new Date(data.end_time);
          const day =
            String(startDt.getDate()).padStart(2, "0") +
            " / " +
            String(startDt.getMonth() + 1).padStart(2, "0");
          const hours =
            String(startDt.getHours()).padStart(2, "0") +
            ":" +
            String(startDt.getMinutes()).padStart(2, "0") +
            " - " +
            String(endDt.getHours()).padStart(2, "0") +
            ":" +
            String(endDt.getMinutes()).padStart(2, "0");
          timeStr = `<div class="flex justify-between items-center mb-4 px-1"><span class="text-xs font-bold text-on-surface uppercase tracking-wide">Reserved: ${day}</span><span class="text-sm text-tertiary font-bold">${hours}</span></div>`;
        }
      }

      formContainer.style.transition = "opacity 0.2s ease";
      formContainer.style.opacity = "0";

      setTimeout(() => {
        if (isCancel) {
          const now = new Date();
          const tzOffset = now.getTimezoneOffset() * 60000;
          const localNow = new Date(now - tzOffset);
          const minDate = localNow.toISOString().slice(0, 16);
          const maxDate = new Date(localNow.getTime() + 7 * 24 * 60 * 60 * 1000)
            .toISOString()
            .slice(0, 16);

          formContainer.innerHTML = `
              <form method="POST" action="/actions/action_reserve_equipment.php" class="mb-0 flex flex-col gap-4 w-full">
                <input type="hidden" name="csrf_token" value="${csrfToken}">
                <input type="hidden" name="equipment_id" value="${equipmentId}">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-muted text-sm">schedule</span>
                        <input type="datetime-local" name="start_time" class="input-base text-xs w-full" required min="${minDate}" max="${maxDate}" style="padding: 0.5rem;">
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-muted text-sm">update</span>
                        <input type="datetime-local" name="end_time" class="input-base text-xs w-full" required style="padding: 0.5rem;">
                    </div>
                </div>
                <button type="submit" class="btn btn-neutral btn-sm min-w-action w-full">Reserve</button>
              </form>
            `;
        } else {
          formContainer.innerHTML = `
              <form method="POST" action="/actions/action_cancel_equipment.php" class="mb-0 w-full">
                <input type="hidden" name="csrf_token" value="${csrfToken}">
                <input type="hidden" name="equipment_id" value="${equipmentId}">
                ${timeStr}
                <button type="submit" class="btn btn-tertiary btn-sm hover-to-danger min-w-action w-full">
                    <div class="text-swap">
                        <span class="text-swap-default">Cancel Reservation</span>
                        <span class="text-swap-hover">Confirm</span>
                    </div>
                </button>
              </form>
            `;
        }

        formContainer.style.opacity = "1";
      }, 200);
    } catch (error) {
      console.error("Async Error:", error);
      btn.style.opacity = "1";
      btn.disabled = false;
    }
  }
});
