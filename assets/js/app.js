document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".needs-validation").forEach((form) => {
        form.addEventListener("submit", (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add("was-validated");
        });
    });

    document.querySelectorAll("[data-confirm]").forEach((element) => {
        element.addEventListener("click", (event) => {
            const message = element.getAttribute("data-confirm") || "Are you sure?";
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    /* ITL-422 customisation ------------------------------------------- */

    // 1. Class dropdown follows the selected department.
    //    A department <select data-class-filter="class_id"> only shows the
    //    <option data-department="..."> entries of the chosen department.
    document.querySelectorAll("select[data-class-filter]").forEach((departmentSelect) => {
        const classSelect = document.getElementById(departmentSelect.getAttribute("data-class-filter"));
        if (!classSelect) {
            return;
        }

        const applyFilter = (resetInvalidSelection) => {
            const departmentId = departmentSelect.value;
            let visibleCount = 0;

            classSelect.querySelectorAll("option[data-department]").forEach((option) => {
                const matches = departmentId === "" || option.getAttribute("data-department") === departmentId;
                option.hidden = !matches;
                option.disabled = !matches;
                if (matches) {
                    visibleCount += 1;
                }
            });

            const selected = classSelect.options[classSelect.selectedIndex];
            if (resetInvalidSelection && selected && selected.disabled) {
                classSelect.value = "";
            }

            const placeholder = classSelect.querySelector('option[value=""]');
            if (placeholder && departmentId !== "" && visibleCount === 0) {
                placeholder.textContent = "No classes in this department";
            } else if (placeholder) {
                placeholder.textContent = placeholder.dataset.originalText || placeholder.textContent;
            }
        };

        const placeholder = classSelect.querySelector('option[value=""]');
        if (placeholder) {
            placeholder.dataset.originalText = placeholder.textContent;
        }

        applyFilter(false);
        departmentSelect.addEventListener("change", () => applyFilter(true));
    });

    // 2. Success / info messages close themselves after 5 seconds.
    //    Warnings and errors stay until the user closes them.
    document.querySelectorAll(".alert-success.alert-dismissible, .alert-info.alert-dismissible").forEach((alertElement) => {
        window.setTimeout(() => {
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(alertElement).close();
            }
        }, 5000);
    });

    // 3. Roll number is shown in capitals while typing (the server already
    //    saves it in capitals; this just makes it visible immediately).
    const rollInput = document.getElementById("roll_number");
    if (rollInput) {
        rollInput.addEventListener("input", () => {
            const position = rollInput.selectionStart;
            rollInput.value = rollInput.value.toUpperCase();
            rollInput.setSelectionRange(position, position);
        });
    }

    // 4. Close the mobile menu after a link is chosen.
    const sidebar = document.getElementById("appSidebar");
    if (sidebar) {
        sidebar.querySelectorAll("a.nav-link").forEach((link) => {
            link.addEventListener("click", () => {
                if (window.innerWidth < 992 && sidebar.classList.contains("show") && window.bootstrap) {
                    window.bootstrap.Collapse.getOrCreateInstance(sidebar, { toggle: false }).hide();
                }
            });
        });
    }
});
