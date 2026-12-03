<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Organizers Management</title>

    <link rel="stylesheet" href="../assets/css/organizers.css">

</head>

<body>

    <div class="container">



        <header>

            <div>

                <h1>Organizing Team</h1>

                <p>Manage your conference organizing team members.</p>

            </div>

            <a href="dashboard.php" class="back-btn">Dashboard</a>

        </header>



        <section class="form-section">

            <h2 id="form-title">Add Organizer Member</h2>

            <form id="organizer-form">

                <input type="hidden" id="edit-id">

                <div class="form-group">

                    <label>Full Name</label>

                    <input type="text" id="name"

                        placeholder="Enter full name" required>

                </div>

                <div class="form-group">

                    <label>Role</label>

                    <input type="text" id="role"

                        placeholder="e.g. General Chair" required>

                </div>

                <div class="form-group">

                    <label>Institution</label>

                    <input type="text" id="institution"

                        placeholder="University or Institution" required>

                </div>

                <div class="form-group">

                    <label>Photo</label>

                    <input type="file" id="photo"

                        accept="image/*">

                </div>

                <div class="preview">

                    <img id="photo-preview" src="" alt="Photo Preview">

                </div>

                <div class="form-buttons">

                    <button type="submit" id="save-btn">

                        Add Organizer

                    </button>

                    <button type="button" id="cancel-btn">

                        Cancel

                    </button>

                </div>

            </form>

        </section>

        <!-- Organizers List -->

        <section class="team-section">

            <div class="section-header">

                <div>

                    <h2>Our Organizing Team</h2>

                    <p>Manage your team members here.</p>

                </div>

                <span id="total-count">3 Members</span>

            </div>

            <div class="team-grid" id="team-grid">

                <div class="organizer-card">

                    <img src="#"

                        alt="Amir Amireche">

                    <h3>Amir Amireche</h3>

                    <p class="role">programer</p>

                    <p class="institution">Ntic</p>

                    <div class="actions">

                        <button class="edit-btn">Edit</button>

                        <button class="delete-btn">Delete</button>

                    </div>

                </div>

                <div class="organizer-card">

                    <img src="#"

                        alt="Ayoub Barour">

                    <h3>Ayoub Barour</h3>

                    <p class="role">General Chair</p>

                    <p class="institution">Ntic</p>

                    <div class="actions">

                        <button class="edit-btn">Edit</button>

                        <button class="delete-btn">Delete</button>

                    </div>

                </div>



                <div class="organizer-card">

                    <img src="#"

                        alt="khellaf ayoub">

                    <h3>khellaf ayoub</h3>

                    <p class="role">Program Chair</p>

                    <p class="institution">Ntic</p>

                    <div class="actions">

                        <button class="edit-btn">Edit</button>

                        <button class="delete-btn">Delete</button>

                    </div>

                </div>

                <div class="organizer-card">

                    <img src="#"

                        alt="Anis Djaiz">

                    <h3>Anis Djaiz</h3>

                    <p class="role">General Chair</p>

                    <p class="institution">Ntic</p>

                    <div class="actions">

                        <button class="edit-btn">Edit</button>

                        <button class="delete-btn">Delete</button>

                    </div>

                </div>



                <div class="organizer-card">

                    <img src="#"

                        alt="kouider mouatez">

                    <h3>kouider mouatez</h3>

                    <p class="role">Logistics & Student Track</p>
                    <p class="institution">Ntic</p>

                    <div class="actions">

                        <button class="edit-btn">Edit</button>

                        <button class="delete-btn">Delete</button>

                    </div>

                </div>

            </div>

        </section>

    </div>

    <script src="../assets/js/organizers.js"></script>

</body>

</html>