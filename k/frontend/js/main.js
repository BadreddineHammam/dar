// Entry point: only starts the app.
import { addDomaine, loadDomaines } from "./features/domaines.js";
import { onFormSubmit } from "./ui/domaineForm.js";
import { initFormToggle } from "./ui/formToggle.js";
import { showError } from "./utils/errors.js";

initFormToggle();
onFormSubmit(addDomaine);
loadDomaines().catch((error) => showError(error));
