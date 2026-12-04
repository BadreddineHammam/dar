const form = document.getElementById("form-domaine");
const sectionForm = document.getElementById("section-form");
const btnAjouter = document.getElementById("btn-show-form");
const btnAnnuler = document.getElementById("btn-cancel-form");
const tbody = document.getElementById("table-domaines-body");
const btnEnregistrer = document.getElementById("enregister");
const api = new URL("../backend/API/api.php/domaines", window.location.href);

function loading(isLoading) {
    btnEnregistrer.disabled = isLoading;
    btnEnregistrer.textContent = isLoading ? "En cours ..." : "Enregistrer";
}

function toast(message, type = "success") {
    const toastContainer = document.getElementById("toast-container");
    const item = document.createElement("div");
    const color = type === "success" ? "bg-green-500" : "bg-red-500";

    item.className = `${color} px-5 py-4 text-white transition-opacity duration-500`;
    item.textContent = message;
    toastContainer.appendChild(item);

    setTimeout(() => {
        item.style.opacity = "0";
        setTimeout(() => item.remove(), 500);
    }, 3000);
}

async function readResponse(response) {
    let data;

    try {
        data = await response.json();
    } catch {
        throw new Error("Le serveur a renvoyé une réponse invalide. Vérifiez la configuration PHP et MySQL.");
    }

    if (!response.ok) {
        throw new Error(data.message || `Erreur du serveur (${response.status})`);
    }

    return data;
}

function addCell(row, value) {
    const cell = document.createElement("td");
    cell.className = "px-4 py-3";
    cell.textContent = value ?? "";
    row.appendChild(cell);
}

async function afficherDomaines() {
    const response = await fetch(api);
    const domaines = await readResponse(response);

    if (!Array.isArray(domaines)) {
        throw new Error(domaines.message || "La liste reçue du serveur n'est pas valide.");
    }

    tbody.replaceChildren();

    if (domaines.length === 0) {
        const row = document.createElement("tr");
        const cell = document.createElement("td");
        cell.className = "px-4 py-3 text-gray-500";
        cell.colSpan = 3;
        cell.textContent = "Aucun domaine pour le moment.";
        row.appendChild(cell);
        tbody.appendChild(row);
        return;
    }

    domaines.forEach((domaine) => {
        const row = document.createElement("tr");
        addCell(row, domaine.id);
        addCell(row, domaine.nom);
        addCell(row, domaine.description);
        tbody.appendChild(row);
    });
}

document.addEventListener("DOMContentLoaded", () => {
    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        loading(true);

        try {
            const response = await fetch(api, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    nom: document.getElementById("nom").value,
                    description: document.getElementById("description").value
                })
            });
            const result = await readResponse(response);

            if (!result.success) {
                throw new Error(result.message || "Le domaine n'a pas pu être ajouté.");
            }

            form.reset();
            toast(result.message, "success");

            try {
                await afficherDomaines();
            } catch (error) {
                console.error(error);
                toast("Le domaine a été ajouté, mais la liste n'a pas pu être actualisée.", "error");
            }
        } catch (error) {
            console.error(error);
            toast(error.message, "error");
        } finally {
            loading(false);
        }
    });

    afficherDomaines().catch((error) => {
        console.error(error);
        toast(error.message, "error");
    });
});

btnAjouter.addEventListener("click", () => sectionForm.classList.remove("hidden"));
btnAnnuler.addEventListener("click", () => {
    sectionForm.classList.add("hidden");
    form.reset();
});