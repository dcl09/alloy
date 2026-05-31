document.addEventListener("DOMContentLoaded", () => {
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || 
               document.querySelector('input[name="csrf_token"]')?.value || "";
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed; bottom: 20px; right: 20px;
            padding: 1rem 2rem; border-radius: 8px;
            background: ${type === 'success' ? 'var(--success)' : 'var(--cancel-color)'};
            color: #fff; font-weight: 600; z-index: 2000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            animation: slideIn 0.3s ease-out;
        `;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // member reviews
    
    const createReviewForm = document.querySelector('form[action="/actions/action_review_class.php"]');
    if (createReviewForm) {
        createReviewForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(createReviewForm);
            formData.append('ajax', '1');
            
            const btn = createReviewForm.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.innerText = "Submitting...";
            btn.disabled = true;

            try {
                const response = await fetch(createReviewForm.action, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    showToast(data.message);
                    createReviewForm.reset();
                    window.location.href = "?tab=reviews"; 
                } else {
                    showToast(data.message, 'error');
                    btn.innerText = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                showToast("Network error", 'error');
                btn.innerText = originalText;
                btn.disabled = false;
            }
        });
    }

    const editReviewForm = document.querySelector('form[action="/actions/action_edit_review.php"]');
    if (editReviewForm) {
        editReviewForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(editReviewForm);
            formData.append('ajax', '1');
            
            const btn = editReviewForm.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.innerText = "Saving...";
            btn.disabled = true;

            try {
                const response = await fetch(editReviewForm.action, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    showToast(data.message);
                    window.location.href = "?tab=reviews";
                } else {
                    showToast(data.message, 'error');
                    btn.innerText = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                showToast("Network error", 'error');
                btn.innerText = originalText;
                btn.disabled = false;
            }
        });
    }

    // delete review
    document.querySelectorAll('form[action="/actions/action_delete_review.php"]').forEach(form => {
        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            if (!confirm("Are you sure you want to delete this review?")) return;

            const formData = new FormData(form);
            formData.append('ajax', '1');
            const card = form.closest('article.card');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    showToast(data.message);
                    card.classList.add('item-exit-active');
                    setTimeout(() => card.remove(), 300);
                } else {
                    showToast(data.message, 'error');
                }
            } catch (error) {
                showToast("Network error", 'error');
            }
        });
    });

    // member support tickets

    const createDisputeForm = document.querySelector('form[action="/actions/action_create_dispute.php"]');
    if (createDisputeForm) {
        createDisputeForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(createDisputeForm);
            formData.append('ajax', '1');

            const btn = createDisputeForm.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.innerText = "Sending...";
            btn.disabled = true;

            try {
                const response = await fetch(createDisputeForm.action, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    showToast(data.message);
                    createDisputeForm.reset();
                    btn.innerText = originalText;
                    btn.disabled = false;

                    if (data.ticket) {
                        const listContainer = document.querySelector('.profile-grid-right');
                        const emptyMsg = listContainer.querySelector('.text-on-surface-variant');
                        if (emptyMsg && emptyMsg.textContent.includes("haven't submitted")) {
                            emptyMsg.parentElement.remove();
                        }
                        
                        const badgeClass = data.ticket.status === 'Open' ? 'badge-secondary' : 'badge-success';
                        const html = `
                            <div class="list-item-split card p-4" style="animation: slideIn 0.3s ease-out;">
                                <div class="flex flex-col gap-1">
                                    <strong class="text-base text-on-surface">${data.ticket.type}</strong>
                                    <span class="text-xs text-muted">${data.ticket.created_at}</span>
                                    <p class="text-sm text-on-surface mt-2">${data.ticket.description}</p>
                                </div>
                                <div class="flex items-center">
                                    <span class="badge ${badgeClass}">${data.ticket.status}</span>
                                </div>
                            </div>
                        `;
                        listContainer.insertAdjacentHTML('afterbegin', html);
                    }

                } else {
                    showToast(data.message, 'error');
                    btn.innerText = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                showToast("Network error", 'error');
                btn.innerText = originalText;
                btn.disabled = false;
            }
        });
    }

    // trainer modal schedule edit
    
    // modal form logic
    const trainerEditForm = document.getElementById("edit-schedule-form");
    if (trainerEditForm) {
        trainerEditForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(trainerEditForm);
            formData.append('ajax', '1');

            const btn = trainerEditForm.querySelector('button[type="submit"]');
            const originalText = btn.innerText;
            btn.innerText = "Saving...";
            btn.disabled = true;

            try {
                const response = await fetch(trainerEditForm.action, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    showToast(data.message);
                    
                    const classId = document.getElementById("modal-id").value;
                    const newStart = document.getElementById("edit-start").value;
                    const newEnd = document.getElementById("edit-end").value;
                    const newCapacity = document.getElementById("edit-capacity").value;

                    const cards = Array.from(document.querySelectorAll('.classes-grid article.card'));
                    const targetCard = cards.find(card => {
                        const btn = card.querySelector(`button[onclick*="${classId}"]`);
                        return !!btn;
                    });

                    if (targetCard) {
                        const timeStr = targetCard.querySelector('.text-muted');
                        const dateObj = new Date(newStart);
                        const dateEnd = new Date(newEnd);
                        const dayStr = dateObj.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
                        const timeRange = `${dateObj.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})} - ${dateEnd.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}`;

                        const dayBadge = targetCard.querySelector('.badge-tertiary');
                        if(dayBadge) dayBadge.textContent = dateObj.toLocaleDateString('en-US', {weekday: 'long'});

                        const hourDisplay = targetCard.querySelector('.text-lg');
                        if(hourDisplay) hourDisplay.textContent = dateObj.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

                        const durationSpan = targetCard.querySelector('.text-sm.text-muted:last-child');
                        if(durationSpan) {
                            const mins = Math.round((dateEnd - dateObj) / 60000);
                            durationSpan.textContent = `${timeRange} (${mins}m)`;
                        }

                        const spotsSpan = targetCard.querySelector('.text-sm.text-muted.font-semibold');
                        if (spotsSpan) {
                            const currentEnrolled = spotsSpan.textContent.split('/')[0].trim();
                            spotsSpan.textContent = `${currentEnrolled} / ${newCapacity}`;
                        }
                    }

                    if (window.closeEditModal) window.closeEditModal();

                } else {
                    showToast(data.message, 'error');
                }
            } catch (error) {
                showToast("Network error", 'error');
            } finally {
                btn.innerText = originalText;
                btn.disabled = false;
            }
        });
    }

    // admin user management

    document.querySelectorAll('form[action="../actions/action_admin_toggle_activate.php"]').forEach(form => {
        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            formData.append('ajax', '1');

            const row = form.closest('.list-item-split');
            const statusBadge = row.querySelector('.text-xs.font-semibold');
            const btn = form.querySelector('button');
            const originalText = btn.innerText;
            const isActive = btn.classList.contains('btn-danger'); 

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    showToast(data.message);
                    
                    if (isActive) {
                        statusBadge.textContent = "Inactive";
                        statusBadge.classList.replace('text-success', 'text-error');
                        
                        btn.textContent = "Activate";
                        btn.classList.remove('btn-danger');
                        btn.classList.add('submit', 'btn-neutral');
                        
                        form.querySelector('input[name="current_status"]').value = "0";
                    } else {
                        statusBadge.textContent = "Active";
                        statusBadge.classList.replace('text-error', 'text-success');
                        
                        btn.textContent = "Deactivate";
                        btn.classList.remove('submit', 'btn-neutral');
                        btn.classList.add('btn-danger');
                        
                        form.querySelector('input[name="current_status"]').value = "1";
                    }

                } else {
                    showToast(data.message, 'error');
                }
            } catch (error) {
                showToast("Network error", 'error');
            }
        });
    });

    // admin catalog and timetable

    // catalog delete
    document.querySelectorAll('form[action="/actions/action_admin_gym_class.php"]').forEach(form => {
        const action = form.querySelector('input[name="action"]').value;
        if (action === 'delete') {
            form.addEventListener("submit", async (e) => {
                e.preventDefault();
                if (!confirm("Are you sure? This will delete all scheduled instances.")) return;

                const formData = new FormData(form);
                formData.append('ajax', '1');
                const card = form.closest('article.card');

                try {
                    const response = await fetch(form.action, { method: 'POST', body: formData });
                    const data = await response.json();

                    if (data.status === 'success') {
                        showToast(data.message);
                        card.classList.add('item-exit-active');
                        setTimeout(() => card.remove(), 300);
                    } else {
                        showToast(data.message, 'error');
                    }
                } catch (error) {
                    showToast("Network error", 'error');
                }
            });
        }
    });

    // schedule delete
    document.querySelectorAll('form[action="/actions/action_admin_scheduled_class.php"]').forEach(form => {
        const action = form.querySelector('input[name="action"]').value;
        if (action === 'delete') {
            form.addEventListener("submit", async (e) => {
                e.preventDefault();
                if (!confirm("Remove this class from schedule?")) return;

                const formData = new FormData(form);
                formData.append('ajax', '1');
                const row = form.closest('.list-item-split');

                try {
                    const response = await fetch(form.action, { method: 'POST', body: formData });
                    const data = await response.json();

                    if (data.status === 'success') {
                        showToast(data.message);
                        row.classList.add('item-exit-active');
                        setTimeout(() => row.remove(), 300);
                    } else {
                        showToast(data.message, 'error');
                    }
                } catch (error) {
                    showToast("Network error", 'error');
                }
            });
        }
    });

    const filterForm = document.getElementById("trainer-filter-form");
    const rosterGrid = document.getElementById("roster-grid-container");

    if (!filterForm || !rosterGrid) return;

    const getOrdinal = (n) => {
        const s = ["th", "st", "nd", "rd"];
        const v = n % 100;
        return n + (s[(v - 20) % 10] || s[v] || s[0]);
    };

    const formatFullDate = (dateStr) => {
        const date = new Date(dateStr);
        const month = date.toLocaleDateString('en-US', { month: 'long' });
        const day = getOrdinal(date.getDate());
        const year = date.getFullYear();
        return `${month} ${day} ${year}`;
    };

    const fetchRoster = async () => {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData).toString();
        
        try {
            const response = await fetch(`/api/api_trainer_students.php?${params}`);
            if (!response.ok) throw new Error("Network response was not ok");
            
            const data = await response.json();
            renderRoster(data);
        } catch (error) {
            console.error("Failed to fetch roster:", error);
            rosterGrid.innerHTML = `<p class="text-error p-4">Failed to load roster data.</p>`;
        }
    };

    const renderRoster = (classes) => {
        rosterGrid.innerHTML = "";

        if (classes.length === 0) {
            rosterGrid.innerHTML = `
                <div class="col-span-full text-center p-8">
                    <p class="text-muted">No classes found matching your filters.</p>
                </div>
            `;
            return;
        }

        classes.forEach(c => {
            const studentsHtml = c.students.length > 0 
                ? c.students.map(s => `
                    <div class="list-item-split py-1">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-on-surface-variant text-sm">person</span>
                            <span class="text-sm text-on-surface">
                                ${s.first_name} ${s.last_name}
                            </span>
                        </div>
                    </div>`).join('')
                : `<p class="text-sm text-on-surface-variant italic">No members enrolled.</p>`;

            const card = document.createElement('div');
            card.className = 'card';
            card.innerHTML = `
                <div class="card-content p-6 flex flex-col gap-4">
                    <div>
                        <div class="text-xs text-muted uppercase tracking-wider mb-2">
                            ${formatFullDate(c.start_time)}
                        </div>
                        <span class="badge badge-tertiary mb-1 inline-block">
                            ${c.day_name}
                        </span>
                        <h3 class="text-on-surface text-xl tracking-tight font-bold">
                            ${c.class_name}
                        </h3>
                        <p class="text-on-surface-variant text-sm mt-1">
                            ${c.time_range}
                        </p>
                    </div>

                    <div class="border-t border-outline-variant pt-4">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-2xl text-primary font-bold">${c.student_count}</p>
                            <p class="text-xs text-on-surface-variant uppercase tracking-wide">Enrolled</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 mt-2">
                        ${studentsHtml}
                    </div>
                </div>
            `;
            rosterGrid.appendChild(card);
        });
    };

    const selects = filterForm.querySelectorAll('select');
    selects.forEach(select => {
        select.addEventListener('change', fetchRoster);
    });

    filterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        fetchRoster();
    });
});