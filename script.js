
document.addEventListener("DOMContentLoaded", function () {

    // GET HTML ELEMENTS
    const form = document.getElementById("incidentForm");
    const table = document.getElementById("incidentTable");
    const emptyMessage = document.getElementById("empty");

    const total = document.getElementById("total");
    const low = document.getElementById("low");
    const high = document.getElementById("high");
    const critical = document.getElementById("critical");

    const search = document.getElementById("search");
    const filter = document.getElementById("filter");

    let incidents = [];

    // LOAD INCIDENTS FROM MYSQL
    async function loadIncidents() {
        try {
            const response = await fetch("get_incidents.php");

            if (!response.ok) {
                throw new Error("Unable to load incidents.");
            }

            incidents = await response.json();
            displayIncidents();

        } catch (error) {
            console.error(error);
            alert("Unable to load records from database.");
        }
    }

    // CLEAR FORM
    function resetForm() {
        form.reset();

        document.getElementById("editId").value = "";

        document.getElementById("formTitle").textContent =
            "Record New Crime Incident";

        document.getElementById("saveBtn").textContent =
            "Save Incident";
    }

    document.getElementById("clearBtn").addEventListener(
        "click", resetForm
    );

    // EDIT INCIDENT
    function editIncident(item) {
        document.getElementById("editId").value = item.id;
        document.getElementById("date").value = item.incident_date;
        document.getElementById("type").value = item.crime_type;
        document.getElementById("location").value = item.location;
        document.getElementById("complainant").value = item.complainant;
        document.getElementById("severity").value = item.severity;
        document.getElementById("status").value = item.status;
        document.getElementById("description").value = item.description;

        document.getElementById("formTitle").textContent =
            "Update Crime Incident";

        document.getElementById("saveBtn").textContent =
            "Update Incident";

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    }

    // DELETE INCIDENT
    async function deleteIncident(id) {
        const confirmDelete = confirm(
            "Are you sure you want to delete this incident?"
        );

        if (!confirmDelete) return;

        const formData = new FormData();
        formData.append("id", id);

        try {
            const response = await fetch("delete_incident.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                alert(result.message || "Unable to delete incident.");
                return;
            }

            alert("Incident deleted successfully!");
            await loadIncidents();

        } catch (error) {
            console.error(error);
            alert("Error deleting incident.");
        }
    }

    // SAVE OR UPDATE INCIDENT
    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const formData = new FormData();

        formData.append("date", document.getElementById("date").value);
        formData.append("type", document.getElementById("type").value);
        formData.append("location", document.getElementById("location").value.trim());
        formData.append("complainant", document.getElementById("complainant").value.trim());
        formData.append("severity", document.getElementById("severity").value);
        formData.append("status", document.getElementById("status").value);
        formData.append("description", document.getElementById("description").value.trim());

        const editId = document.getElementById("editId").value;

        try {
            const url = editId
                ? "update_incident.php"
                : "save_incident.php";

            if (editId) {
                formData.append("id", editId);
            }

            const response = await fetch(url, {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                alert(result.message || "Unable to save incident.");
                return;
            }

            alert(
                editId
                    ? "Incident updated successfully!"
                    : "Incident recorded successfully!"
            );

            resetForm();
            await loadIncidents();

        } catch (error) {
            console.error(error);
            alert("Error connecting to the database.");
        }
    });

    // DISPLAY INCIDENTS
    function displayIncidents() {
        table.innerHTML = "";

        const searchValue = search.value.toLowerCase();
        const filterValue = filter.value;

        const filteredRecords = incidents.filter(function (item) {
            const searchableText = [
                item.incident_id,
                item.incident_date,
                item.crime_type,
                item.location,
                item.complainant,
                item.severity,
                item.status,
                item.description
            ].join(" ").toLowerCase();

            const matchesSearch =
                searchableText.includes(searchValue);

            const matchesFilter =
                filterValue === "" ||
                item.severity === filterValue;

            return matchesSearch && matchesFilter;
        });

        emptyMessage.style.display =
            filteredRecords.length === 0 ? "block" : "none";

        // CREATE TABLE ROWS
        filteredRecords.forEach(function (item) {
            const row = document.createElement("tr");

            const values = [
                item.incident_id,
                item.incident_date,
                item.crime_type,
                item.location,
                item.complainant,
                item.severity,
                item.status
            ];

            values.forEach(function (value, index) {
                const cell = document.createElement("td");

                if (index === 5) {
                    const badge = document.createElement("span");
                    badge.className = "badge " + item.severity;
                    badge.textContent = value;
                    cell.appendChild(badge);
                } else {
                    cell.textContent = value ?? "";
                }

                row.appendChild(cell);
            });

            // ACTION BUTTONS
            const actionCell = document.createElement("td");

            // EDIT BUTTON
            const editButton = document.createElement("button");
            editButton.type = "button";
            editButton.textContent = "Edit";
            editButton.className = "edit";

            editButton.addEventListener("click", function () {
                console.log("EDIT BUTTON CLICKED", item);
                editIncident(item);
            });

            // DELETE BUTTON
            const deleteButton = document.createElement("button");
            deleteButton.type = "button";
            deleteButton.textContent = "Delete";
            deleteButton.className = "delete";

            deleteButton.addEventListener("click", function () {
                console.log("DELETE BUTTON CLICKED", item.id);
                deleteIncident(item.id);
            });

            actionCell.appendChild(editButton);
            actionCell.appendChild(deleteButton);

            row.appendChild(actionCell);
            table.appendChild(row);
        });

        // UPDATE DASHBOARD COUNTS
        total.textContent = incidents.length;

        low.textContent = incidents.filter(
            item => item.severity === "Low"
        ).length;

        high.textContent = incidents.filter(
            item => item.severity === "High"
        ).length;

        critical.textContent = incidents.filter(
            item => item.severity === "Critical"
        ).length;
    }

    // SEARCH
    search.addEventListener("input", displayIncidents);

    // FILTER
    filter.addEventListener("change", displayIncidents);

    // LOAD DATABASE RECORDS
    loadIncidents();

    console.log("CIRS connected to PHP and MySQL!");

});
