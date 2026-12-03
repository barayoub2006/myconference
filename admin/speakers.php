<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Speakers Management</title>

    <link rel="stylesheet" href="../assets/css/speakers.css">
</head>

<body>

    <div class="container">

        <header class="page-header">

            <div>
                <h1>Speakers Management</h1>
                <p>Manage your conference speakers here.</p>
            </div>

            <a href="../dashboard.php" class="back-btn">
                Dashboard
            </a>

        </header>

        <section class="form-section">

            <h2 id="form-title">Add New Speaker</h2>

            <form id="speaker-form">

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        id="name"
                        placeholder="Enter full name"
                        required>
                </div>


                <div class="form-group">
                    <label>Job Title</label>
                    <input
                        type="text"
                        id="job"
                        placeholder="e.g. Computer Science Professor"
                        required>
                </div>



                <div class="form-group">
                    <label>Biography</label>
                    <textarea
                        id="bio"
                        placeholder="Write a short biography..."
                        rows="4"
                        required></textarea>
                </div>


                <div class="form-group">
                    <label>Sessions</label>
                    <textarea
                        id="sessions"
                        placeholder="Enter sessions, one per line"
                        rows="3"></textarea>
                </div>


                <div class="form-group">
                    <label>Speaker Photo</label>

                    <input
                        type="file"
                        id="photo"
                        accept="image/*">

                    <div class="preview">
                        <img id="photo-preview" src="" alt="Photo Preview">
                    </div>

                </div>


                <div class="form-buttons">

                    <button type="submit" id="save-btn">
                        Add Speaker
                    </button>

                    <button type="button" id="cancel-btn">
                        Cancel
                    </button>

                </div>

            </form>

        </section>

        <section class="speakers-section">

            <div class="section-header">

                <div>
                    <h2>Our Speakers</h2>
                    <p>Manage all conference speakers.</p>
                </div>

                <span id="total-count">0 Speakers</span>

            </div>


            <div class="speakers-grid" id="speakers-grid">

            </div>

        </section>

    </div>


    <script src="../assets/js/speakers.js"></script>

</body>

</html>