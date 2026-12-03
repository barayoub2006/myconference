let form = document.getElementById("speaker-form");

let nameInput = document.getElementById("name");
let jobInput = document.getElementById("job");
let institutionInput = document.getElementById("institution");
let bioInput = document.getElementById("bio");
let sessionsInput = document.getElementById("sessions");

let photoInput = document.getElementById("photo");
let photoPreview = document.getElementById("photo-preview");

let speakersGrid = document.getElementById("speakers-grid");
let totalCount = document.getElementById("total-count");

let formTitle = document.getElementById("form-title");
let saveBtn = document.getElementById("save-btn");
let cancelBtn = document.getElementById("cancel-btn");


let speakers = [];

let editIndex = -1;

let selectedPhoto = "";


photoInput.addEventListener("change", function() {

    let file = photoInput.files[0];

    if (file) {

        let reader = new FileReader();

        reader.onload = function() {

            selectedPhoto = reader.result;

            photoPreview.src = selectedPhoto;

            photoPreview.style.display = "block";

        };

        reader.readAsDataURL(file);

    }

});

form.addEventListener("submit", function(event) {

    event.preventDefault();

    let speaker = {

        name: nameInput.value,
        job: jobInput.value,
        bio: bioInput.value,
        sessions: sessionsInput.value,
        photo: selectedPhoto

    };


    if (editIndex === -1) {

        speakers.push(speaker);

    } else {

        speakers[editIndex] = speaker;

    }


    displaySpeakers();

    resetForm();

});

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, function(char) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#39;"
        }[char];
    });
}

function displaySpeakers() {

    speakersGrid.innerHTML = "";

    totalCount.textContent = speakers.length + " Speakers";


    if (speakers.length === 0) {

        speakersGrid.innerHTML =
            '<div class="empty-message">No speakers added yet.</div>';

    }


    speakers.forEach(function(speaker, index) {

        let photo = "";

        if (speaker.photo !== "") {

            photo = `
                <img src="${escapeHTML(speaker.photo)}" alt="Speaker">
            `;

        } else {

            photo = `
                <div class="speaker-avatar">S</div>
            `;

        }


        let sessionsList = "";

        if (speaker.sessions.trim() !== "") {

            sessionsList = speaker.sessions
                .split("\n")
                .map(function(session) {
                    return escapeHTML(session);
                })
                .join("<br>");

        } else {

            sessionsList = "No sessions added.";

        }


        let card = `

            <div class="speaker-card">

                ${photo}

                <h3>${escapeHTML(speaker.name)}</h3>

                <p class="job">
                    ${escapeHTML(speaker.job)}
                </p>

                <p class="institution">
                    ${escapeHTML(speaker.institution)}
                </p>

                <p class="bio">
                    ${escapeHTML(speaker.bio)}
                </p>

                <div class="sessions">

                    <h4>Sessions:</h4>

                    <p>${sessionsList}</p>

                </div>

                <div class="card-buttons">

                    <button class="edit-btn"
                        onclick="editSpeaker(${index})">
                        Edit
                    </button>

                    <button class="delete-btn"
                        onclick="deleteSpeaker(${index})">
                        Delete
                    </button>

                </div>

            </div>

        `;


        speakersGrid.innerHTML += card;

    });

}

function editSpeaker(index) {

    let speaker = speakers[index];

    nameInput.value = speaker.name;

    jobInput.value = speaker.job;

    bioInput.value = speaker.bio;

    sessionsInput.value = speaker.sessions;


    selectedPhoto = speaker.photo;

    if (selectedPhoto !== "") {

        photoPreview.src = selectedPhoto;

        photoPreview.style.display = "block";

    } else {

        photoPreview.style.display = "none";

    }


    editIndex = index;

    formTitle.textContent = "Update Speaker";

    saveBtn.textContent = "Update Speaker";

    window.scrollTo(0, 0);

}

function deleteSpeaker(index) {

    let answer = confirm("Are you sure you want to delete this speaker?");

    if (answer) {

        speakers.splice(index, 1);

        displaySpeakers();

        resetForm();

    }

}

function resetForm() {

    form.reset();

    editIndex = -1;

    selectedPhoto = "";

    photoPreview.src = "";

    photoPreview.style.display = "none";

    formTitle.textContent = "Add New Speaker";

    saveBtn.textContent = "Add Speaker";

}

cancelBtn.addEventListener("click", function() {

    resetForm();

});

displaySpeakers();
