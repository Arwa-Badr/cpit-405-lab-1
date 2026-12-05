/*
 * Student ID:   2106071
 * Student Name: Arwa Badr
 * CPIT405 - Lab 11 Homework (Waqtaha Trips, Ajax + JSON)
 */

const CONTROLLER = "../controllers/trip_ajax_controller.php";
const FIELDS = ["name", "destination", "start_date", "end_date"];

const msg    = document.getElementById("message");
const statusMsg = document.getElementById("status");
const list   = document.getElementById("tripList");

// Sends a POST request with Ajax. onSuccess runs only when the server says success.
function sendRequest(body, onSuccess) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", CONTROLLER, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState !== 4) return;

        // Session expired: go back to the login page
        if (xhr.status === 401) {
            window.location.href = "login.php";
            return;
        }

        if (xhr.status === 200) {
            try {
                const res = JSON.parse(xhr.responseText);   // parse JSON
                if (res.success) {
                    msg.textContent = "";
                    onSuccess(res);
                    return;
                }
                // Server answered but rejected the request (e.g. validation)
                statusMsg.textContent = "";
                msg.textContent = res.message ? res.message : "The request failed.";
                return;
            } catch (e) { /* invalid JSON -> fall through */ }
        }
        statusMsg.textContent = "";
        msg.textContent = "The request failed.";
    };

    xhr.send(body);
}

function formBody(action) {
    let body = "action=" + action;
    const id = document.getElementById("tripId").value;
    if (id !== "") body += "&id=" + encodeURIComponent(id);
    FIELDS.forEach(function (f) {
        body += "&" + f + "=" + encodeURIComponent(document.getElementById(f).value);
    });
    return body;
}

function resetForm() {
    FIELDS.forEach(function (f) { document.getElementById(f).value = ""; });
    document.getElementById("tripId").value = "";
    document.getElementById("saveBtn").textContent = "Add";
    document.getElementById("formTitle").textContent = "Add a trip";
    document.getElementById("cancelBtn").hidden = true;
}

// Builds one <li> for a trip (textContent is used, so no HTML injection)
function renderTrip(t) {
    const li = document.createElement("li");

    const info = document.createElement("div");
    const title = document.createElement("strong");
    title.textContent = t.name;
    info.appendChild(title);
    info.appendChild(document.createElement("br"));
    info.appendChild(document.createTextNode(
        t.destination + " \u00B7 " + t.start_date + " to " + t.end_date));

    const actions = document.createElement("div");
    actions.className = "actions";

    const edit = document.createElement("button");
    edit.type = "button";
    edit.textContent = "Edit";
    edit.addEventListener("click", function () {
        document.getElementById("tripId").value = t.id;
        FIELDS.forEach(function (f) { document.getElementById(f).value = t[f]; });
        document.getElementById("saveBtn").textContent = "Save";
        document.getElementById("formTitle").textContent = "Edit trip";
        document.getElementById("cancelBtn").hidden = false;
        window.scrollTo(0, 0);
    });

    const del = document.createElement("button");
    del.type = "button";
    del.className = "danger";
    del.textContent = "Delete";
    del.addEventListener("click", function () {
        if (!confirm("Delete this trip?")) return;
        sendRequest("action=delete&id=" + encodeURIComponent(t.id), function () {
            li.remove();                       // removed only after the server confirms
            statusMsg.textContent = "Trip deleted";
            showEmptyMessage();
        });
    });

    actions.appendChild(edit);
    actions.appendChild(del);
    li.appendChild(info);
    li.appendChild(actions);
    list.appendChild(li);
}

function showEmptyMessage() {
    const old = document.getElementById("emptyItem");
    if (old) old.remove();
    if (list.children.length === 0) {
        const li = document.createElement("li");
        li.id = "emptyItem";
        li.textContent = "No trips yet. Add your first one above.";
        list.appendChild(li);
    }
}

function loadTrips() {
    sendRequest("action=list", function (res) {
        list.innerHTML = "";
        res.data.forEach(renderTrip);
        showEmptyMessage();
    });
}

// ---------- Events ----------
document.getElementById("loadBtn").addEventListener("click", loadTrips);
document.getElementById("cancelBtn").addEventListener("click", resetForm);

document.getElementById("saveBtn").addEventListener("click", function () {
    const editing = document.getElementById("tripId").value !== "";
    statusMsg.textContent = "";

    if (editing) {
        sendRequest(formBody("update"), function () {
            resetForm();
            loadTrips();
            statusMsg.textContent = "Trip updated";
        });
    } else {
        sendRequest(formBody("add"), function (res) {
            const empty = document.getElementById("emptyItem");
            if (empty) empty.remove();
            renderTrip(res.data);
            resetForm();
            statusMsg.textContent = "Trip added";
        });
    }
});

loadTrips();   // load the list as soon as the page opens
