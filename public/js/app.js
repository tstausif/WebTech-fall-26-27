// Shared by every page: AJAX calls, forms and tables.

class ApiError extends Error {
    constructor(errors) {
        super(Object.values(errors).join(" "));
        this.errors = errors;
    }
}

async function request(url, options) {
    let response, reply;
    try {
        response = await fetch(url, options);
        reply = await response.json();
    } catch {
        throw new ApiError({ form: "Could not reach the server. Please try again." });
    }
    if (response.status === 401) {
        location.href = "index.php?page=login";
    }
    if (!reply.success) {
        throw new ApiError(reply.errors);
    }
    return reply.data;
}

function apiGet(action, params = {}) {
    return request("api.php?" + new URLSearchParams({ action, ...params }));
}

function apiPost(action, formData = new FormData()) {
    return request("api.php?action=" + action, { method: "POST", body: formData });
}

function byId(id) {
    return document.getElementById(id);
}

// Each message goes next to its field, or into the form's message line.
function showErrors(form, errors) {
    for (const [field, text] of Object.entries(errors)) {
        const place = form.querySelector(`[data-error="${field}"]`);
        if (place) {
            place.textContent = text;
        } else {
            showMessage(form, text, true);
        }
    }
}

function showMessage(form, text, isError = false) {
    const line = form.querySelector(".message");
    line.textContent = text;
    line.classList.toggle("bad", isError);
}

function clearMessages(form) {
    form.querySelectorAll("[data-error]").forEach(place => place.textContent = "");
    showMessage(form, "");
}

// Send a form by AJAX. check(form) may return errors found in the browser.
// done(data, form) runs after the server accepted it.
function bindForm(form, action, { check = () => ({}), done }) {
    form.addEventListener("reset", () => clearMessages(form));
    form.addEventListener("submit", async event => {
        event.preventDefault();
        clearMessages(form);
        const errors = check(form);
        if (Object.keys(errors).length > 0) {
            showErrors(form, errors);
            return;
        }
        const button = form.querySelector('input[type="submit"]');
        button.disabled = true; // a double click must not save twice
        try {
            await done(await apiPost(action, new FormData(form)), form);
        } catch (error) {
            showErrors(form, error.errors ?? { form: "Something went wrong. Please reload the page." });
        } finally {
            button.disabled = false;
        }
    });
}

// Fill a <tbody>. cells(row) returns text or elements for one row.
function fillTable(tbody, rows, cells, emptyText = "Nothing here yet.") {
    tbody.replaceChildren(...rows.map(row => {
        const tr = document.createElement("tr");
        for (const cell of cells(row)) {
            const td = document.createElement("td");
            td.append(cell); // append() treats a string as plain text, never as HTML
            tr.append(td);
        }
        return tr;
    }));
    if (rows.length === 0) {
        const td = tbody.insertRow().insertCell();
        td.colSpan = 10;
        td.textContent = emptyText;
    }
}

function tickBox(id) {
    const box = document.createElement("input");
    box.type = "checkbox";
    box.name = "ids[]";
    box.value = id;
    box.setAttribute("aria-label", "Select this row");
    return box;
}

function needOneTick(name, text) {
    return form => form.querySelector(`input[name="${name}[]"]:checked`) ? {} : { [name]: text };
}

// A table form whose ticked rows are deleted. load() draws the table again.
function bindDeleteForm(form, action, load) {
    bindForm(form, action, {
        check: needOneTick("ids", "Select at least one row"),
        async done({ deleted }) {
            showMessage(form, `${deleted} removed.`);
            await load();
        }
    });
}

// 2026-10-30 -> 30/10/2026
function showDate(date) {
    return date.split("-").reverse().join("/");
}

// Phones: the menu opens and closes with a button.
byId("menuButton").addEventListener("click", event => {
    const open = byId("menu").classList.toggle("open");
    event.target.setAttribute("aria-expanded", open);
});

byId("logout")?.addEventListener("click", async event => {
    event.preventDefault();
    try {
        await apiPost("logout");
        location.href = "index.php?page=login";
    } catch (error) {
        alert(error.message);
    }
});
