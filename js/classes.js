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
                            <p class="text-xs font-semibold text-primary uppercase tracking-wider">${c.date_display}</p>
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

/* Make book and cancel actions not reload screen*/
document.addEventListener("submit", async (e) => {
  const form = e.target;
  const action = form.getAttribute("action");

  if (
    action === "/actions/action_book_class.php" ||
    action === "/actions/action_cancel_class.php"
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

      const isCancel = action === "/actions/action_cancel_class.php";
      const isMyBookings =
        window.location.pathname.includes("profile.php") &&
        window.location.search.includes("tab=my_bookings");
      const card = form.closest("article.card");

      if (isCancel && isMyBookings && card) {
        card.classList.add("item-exit-active");
        setTimeout(() => card.remove(), 300);
        return;
      }

      if (card) {
        const spotsSpan = card.querySelector(
          ".text-xs.text-muted.font-semibold.flex",
        );
        if (spotsSpan) {
          let text = spotsSpan.innerHTML;
          let match = text.match(/(\d+)\s*\/\s*(\d+)/);
          if (match) {
            let current = parseInt(match[1], 10);
            let max = parseInt(match[2], 10);
            current = isCancel ? current - 1 : current + 1;
            spotsSpan.innerHTML = spotsSpan.innerHTML.replace(
              /\d+\s*\/\s*\d+/,
              `${current} / ${max}`,
            );
          }
        }
      }

      btn.style.opacity = "0";

      setTimeout(() => {
        if (isCancel) {
          form.setAttribute("action", "/actions/action_book_class.php");
          btn.className = "btn btn-neutral btn-sm min-w-action";
          btn.innerHTML = "Enroll";
        } else {
          form.setAttribute("action", "/actions/action_cancel_class.php");
          btn.className =
            "btn btn-tertiary btn-sm hover-to-danger min-w-action";
          btn.innerHTML = `
            <div class="text-swap">
                <span class="text-swap-default">Enrolled</span>
                <span class="text-swap-hover">Cancel</span>
            </div>
          `;
        }
        btn.disabled = false;
        btn.style.opacity = "1";
      }, 200);
    } catch (error) {
      console.error("Async Error:", error);
      btn.style.opacity = "1";
      btn.disabled = false;
    }
  }
});
