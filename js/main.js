// Filters

// Filters for Class
document.addEventListener("DOMContentLoaded", () => {
  const filterActivity = document.getElementById("filter-activity");
  const filterInstructor = document.getElementById("filter-instructor");
  const filterDay = document.getElementById("filter-day");
  const classesContainer = document.querySelector(".classes-grid");
  const clearBtn = document.querySelector(".filter-action .btn-ghost");

  // only run filter logic if elements exist
  if (filterActivity && filterInstructor && filterDay && classesContainer) {
    const fetchFilteredClasses = async () => {
      const url = `../api/api_classes.php?activity=${encodeURIComponent(filterActivity.value)}&instructor=${encodeURIComponent(filterInstructor.value)}&day=${encodeURIComponent(filterDay.value)}`;

      try {
        const response = await fetch(url);
        if (!response.ok) throw new Error(`HTTP Error: ${response.status}`);

        const data = await response.json();
        renderClassesDOM(data);
      } catch (error) {
        console.error("Falha no AJAX:", error);
        classesContainer.innerHTML =
          '<p class="text-error">Erro a carregar as aulas.</p>';
      }
    };

    [filterActivity, filterInstructor, filterDay].forEach((selectEl) => {
      selectEl.addEventListener("change", fetchFilteredClasses);
    });

    if (clearBtn) {
      clearBtn.addEventListener("click", () => {
        filterActivity.value = "All Classes";
        filterInstructor.value = "Any Instructor";
        filterDay.value = "Any Day";
        fetchFilteredClasses();
      });
    }

    function renderClassesDOM(classesData) {
      classesContainer.innerHTML = "";

      if (classesData.length === 0) {
        classesContainer.innerHTML = `
                <div class="col-span-full flex flex-col items-center justify-center min-h-empty mb-16">
                    <span class="material-symbols-outlined text-muted text-3xl mb-4" aria-hidden="true">search_off</span>
                    <h2 class="text-xl font-bold text-on-surface mb-2">No classes found</h2>
                    <p class="text-muted text-base">Try adjusting your filters to find what you're looking for.</p>
                </div>
            `;
        return;
      }

      const colorMapping = {
        "Mind & Body": "badge-primary",
        Cardio: "badge-tertiary",
        Strength: "badge-primary-container",
        Intensity: "badge-secondary",
      };

      const isProtected = window.location.pathname.includes("profile.php");

      classesData.forEach((c) => {
        const badgeClass = colorMapping[c.category] || "badge-primary";

        let actionsHtml = "";
        if (isProtected) {
          const actionPath = c.is_enrolled
            ? "/actions/action_cancel_class.php"
            : "/actions/action_book_class.php";
          const btnContent = c.is_enrolled
            ? `<button type="submit" class="btn btn-tertiary btn-sm hover-to-danger min-w-action">
                           <div class="text-swap">
                               <span class="text-swap-default">Enrolled</span>
                               <span class="text-swap-hover">Cancel</span>
                           </div>
                       </button>`
            : `<button type="submit" class="btn btn-neutral btn-sm min-w-action">Enroll</button>`;

          actionsHtml = `
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-xs text-muted font-semibold flex items-center gap-1">
                            <span class="material-symbols-outlined" style="font-size: 16px;">groups</span>
                            ${c.current_enrolled} / ${c.capacity} Spots
                        </span>
                        <form method="POST" action="${actionPath}" class="mb-0">
                            <input type="hidden" name="class_schedule_id" value="${c.id}">
                            ${btnContent}
                        </form>
                    </div>`;
        }

        const article = document.createElement("article");
        article.className = "card shadow hover-zoom-img";
        article.innerHTML = `
                <div class="card-image-wrapper">
                    <img src="/${c.image_url}" alt="${c.name}" class="card-img" loading="lazy" />
                    <span class="badge ${badgeClass} card-badge">${c.category}</span>
                    <div class="card-gradient" aria-hidden="true"></div>
                </div>
                <div class="card-content">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-on-surface mb-1">${c.name}</h3>
                            <p class="text-xs font-semibold text-primary uppercase tracking-wider">${c.day}</p>
                        </div>
                        <div class="flex flex-col items-center minimum-width-hour">
                            <span class="text-lg font-bold text-on-surface leading-tight">${c.hour}</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center ${isProtected ? "mb-4" : ""}">
                        <p class="flex items-center gap-1 text-sm text-muted mb-0">
                            <span class="material-symbols-outlined" aria-hidden="true">person</span>
                            ${c.trainer_name}
                        </p>
                        <div class="flex flex-col items-center minimum-width-hour">
                            <span class="text-xs text-muted">${c.duration} min</span>
                        </div>
                    </div>
                    ${actionsHtml}
                </div>
            `;
        classesContainer.appendChild(article);
      });

      if (!isProtected) {
        const adDiv = document.createElement("div");
        adDiv.className = "card-ad shadow";
        adDiv.innerHTML = `
                <h2 class="card-ad-title">Need Personalized Support?</h2>
                <p class="card-ad-desc">Our Personal Trainers help you reach your goals faster.</p>
                <button class="btn btn-inverted btn-md" type="button">Learn More</button>
            `;
        classesContainer.appendChild(adDiv);
      }
    }
  }

  // trainer schedule edit modal logic
  const modal = document.getElementById("edit-modal");

  // here we move modal to body to ensure 'fixed' positioning works relative to viewport
  if (modal) {
    document.body.appendChild(modal);
  }

  const cancelBtn = document.getElementById("cancel-modal-btn");
  const form = document.getElementById("edit-schedule-form");
  const modalInputs = {
    id: document.getElementById("modal-id"),
    name: document.getElementById("modal-class-name"),
    dateDisplay: document.getElementById("modal-class-date"),
    start: document.getElementById("edit-start"),
    end: document.getElementById("edit-end"),
    capacity: document.getElementById("edit-capacity"),
  };

  // only run if modal exists on page (My Schedule page)
  if (modal && form) {
    // attach global function for PHP onclick
    window.openEditModal = function (id, name, start, end, capacity) {
      modalInputs.id.value = id;
      modalInputs.name.textContent = name;

      const dateObj = new Date(start);
      modalInputs.dateDisplay.textContent = dateObj.toLocaleDateString(
        "en-US",
        {
          weekday: "long",
          year: "numeric",
          month: "long",
          day: "numeric",
        },
      );

      modalInputs.start.value = start;
      modalInputs.end.value = end;
      modalInputs.capacity.value = capacity;

      modal.classList.remove("hidden");
      modal.setAttribute("aria-hidden", "false");
    };

    window.closeEditModal = function () {
      modal.classList.add("hidden");
      modal.setAttribute("aria-hidden", "true");
    };

    if (cancelBtn) {
      cancelBtn.addEventListener("click", window.closeEditModal);
    }

    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        window.closeEditModal();
      }
    });
  }
});

// Filters for gym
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

  // Event Delegation para validar o limite dos 45 minutos no Client-Side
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
      const badgeClass =
        colorMapping[eq.category_name] || "badge-primary-container";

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
                    <img src="/${eq.image_url}" alt="${eq.identifier}" class="card-img" loading="lazy" />
                    <span class="badge ${badgeClass} card-badge">${eq.category_name}</span>
                    <div class="card-gradient" aria-hidden="true"></div>
                </div>
                <div class="card-content flex flex-col flex-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-on-surface mb-1">${eq.identifier}</h3>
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
