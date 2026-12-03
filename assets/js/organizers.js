const form = document.getElementById("organizer-form");

const nameInput = document.getElementById("name");
const roleInput = document.getElementById("role");
const institutionInput = document.getElementById("institution");
const photoInput = document.getElementById("photo");

const teamGrid = document.getElementById("team-grid");

const preview = document.getElementById("photo-preview");

const editId = document.getElementById("edit-id");

let organizers = [];
let nextId = 1;

function readOrganizers() {

let cards = document.querySelectorAll(".organizer-card");

cards.forEach(card => {

    organizers.push({
        id: nextId++,
        name: card.querySelector("h3").textContent,
        role: card.querySelector(".role").textContent,
        institution: card.querySelector(".institution").textContent,
        photo: card.querySelector("img").src
    });

});
}

function displayOrganizers() {

teamGrid.innerHTML = "";

organizers.forEach(person => {

    let card = document.createElement("div");

    card.className = "organizer-card";

    card.innerHTML = `
        <img src="${person.photo}" alt="Organizer">

        <h3>${person.name}</h3>

        <p class="role">${person.role}</p>

        <p class="institution">${person.institution}</p>

        <div class="actions">
            <button class="edit-btn"
                onclick="editOrganizer(${person.id})">
                Edit
            </button>

            <button class="delete-btn"
                onclick="deleteOrganizer(${person.id})">
                Delete
            </button>
        </div>
    `;

    teamGrid.appendChild(card);

});

document.getElementById("total-count").textContent =
    organizers.length + " Members";
}

form.addEventListener("submit", function(e) {

e.preventDefault();

let name = nameInput.value.trim();
let role = roleInput.value.trim();
let institution = institutionInput.value.trim();

let photo = preview.src;

if (photoInput.files.length > 0) {

    let file = photoInput.files[0];

    photo = URL.createObjectURL(file);

}

if (editId.value === "") {

    let person = {
        id: nextId++,
        name: name,
        role: role,
        institution: institution,
        photo: photo || "../assets/images/default.png"
    };

    organizers.push(person);

} else {

    let id = Number(editId.value);

    let person = organizers.find(p => p.id === id);

    person.name = name;
    person.role = role;
    person.institution = institution;

    if (photoInput.files.length > 0) {
        person.photo = photo;
    }

}

displayOrganizers();

form.reset();

editId.value = "";

preview.style.display = "none";

document.getElementById("form-title").textContent =
    "Add Organizer Member";

document.getElementById("save-btn").textContent =
    "Add Organizer";
});

function editOrganizer(id) {

let person = organizers.find(p => p.id === id);

nameInput.value = person.name;
roleInput.value = person.role;
institutionInput.value = person.institution;

editId.value = id;

preview.src = person.photo;
preview.style.display = "block";

document.getElementById("form-title").textContent =
    "Edit Organizer";

document.getElementById("save-btn").textContent =
    "Update Organizer";

window.scrollTo(0, 0);
}

function deleteOrganizer(id) {

if (confirm("Are you sure you want to delete this organizer?")) {

    organizers = organizers.filter(p => p.id !== id);

    displayOrganizers();

}
}

photoInput.addEventListener("change", function() {

if (this.files.length > 0) {

    preview.src = URL.createObjectURL(this.files[0]);

    preview.style.display = "block";

}
});

document.getElementById("cancel-btn").addEventListener("click", function() {

form.reset();

editId.value = "";

preview.style.display = "none";

document.getElementById("form-title").textContent =
    "Add Organizer Member";

document.getElementById("save-btn").textContent =
    "Add Organizer";
});

readOrganizers();
displayOrganizers();