<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register for the Conference</title>
    <link rel="stylesheet" href="assets/css/register.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body class="register-page">
    <main class="page-wrapper">
        <header class="page-header">
            <span class="section-tag">REGISTRATION</span>

            <h1>Register for the Conference</h1>

            <p>Complete the form below to reserve your place.</p>
        </header>
        <div class="registration-layout">

            
            <section class="register-card">

                <form class="register-form"
                      action=""
                      method="POST"
                      enctype="multipart/form-data">

                    
                    <div class="form-group">
                        <label for="lastname">LAST NAME</label>
                        <input type="text"
                               id="lastname"
                               name="last_name"
                               placeholder="Your last name"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="firstname">FIRST NAME</label>
                        <input type="text"
                               id="firstname"
                               name="first_name"
                               placeholder="Your first name"
                               required>
                    </div>


                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">EMAIL</label>
                        <input type="email"
                               id="email"
                               name="email"
                               placeholder="you@example.com"
                               required>
                    </div>

                    <!-- Phone -->
                    <div class="form-group">
                        <label for="phonenumber">PHONE</label>
                        <input type="tel"
                               id="phonenumber"
                               name="phone"
                               placeholder="+213 ..."
                               required>

                        <p id="phoneError" class="error-message"></p>
                    </div>


                    <!-- Organization -->
                    <div class="form-group">
                        <label for="organization">ORGANIZATION</label>
                        <input type="text"
                               id="organization"
                               name="organization"
                               placeholder="University / company"
                               required>

                        <p id="organizationError" class="error-message"></p>
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label for="category">CATEGORY</label>

                        <select id="category" name="category" required>
                            <option value="">Choose category</option>
                            <option value="Student">Student</option>
                            <option value="Professional">Professional</option>
                            <option value="Academic">Academic</option>
                        </select>
                    </div>


                    <!-- Sessions -->
                    <div class="sessions-group">
                        <label>SESSIONS</label>

                        <div class="sessions-box">

                            <label class="session-option">
                                <input type="checkbox"
                                       name="sessions[]"
                                       value="session1"
                                       id="session1">
                                <span>Session 1</span>
                            </label>

                            <label class="session-option">
                                <input type="checkbox"
                                       name="sessions[]"
                                       value="session2"
                                       id="session2">
                                <span>Session 2</span>
                            </label>

                            <label class="session-option">
                                <input type="checkbox"
                                       name="sessions[]"
                                       value="session3"
                                       id="session3">
                                <span>Session 3</span>
                            </label>

                            <label class="session-option">
                                <input type="checkbox"
                                       name="sessions[]"
                                       value="session4"
                                       id="session4">
                                <span>Session 4</span>
                            </label>

                            <label class="session-option">
                                <input type="checkbox"
                                       name="sessions[]"
                                       value="session5"
                                       id="session5">
                                <span>Session 5</span>
                            </label>

                        </div>

                        <p id="sessionsError" class="error-message"></p>
                    </div>

                    <div id="studentCertificate"
                         class="certificate-upload"
                         hidden>

                        <label for="certificate">
                            ENROLLMENT CERTIFICATE
                        </label>

                        <input type="file"
                               id="certificate"
                               name="certificate"
                               accept=".pdf,image/*">

                        <p id="certificateError"
                           class="error-message"></p>
                    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <script>
$(document).ready(function() {

    const certificateInput = $("#certificate");
    const category = $("#category");

    
    category.change(function() {

        if ($(this).val() === "Student") {

            $("#studentCertificate").show();
            certificateInput.prop("required", true);

        } else {

            $("#studentCertificate").hide();
            certificateInput.prop("required", false);
            certificateInput.val("");
            $("#certificateError").text("");

        }

    });


    
    $(".register-form").submit(function(event) {

        let isValid = true;

      
        const sessions = $("input[name='sessions[]']");

        if (sessions.filter(":checked").length === 0) {

            $("#sessionsError").text(
                "Please select at least one session."
            );

            isValid = false;

        } else {

            $("#sessionsError").text("");

        }


        
        const phone = $("#phonenumber").val().trim();

        const phonePattern = /^(\+213|213|0)(5|6|7)[0-9]{8}$/;

        if (!phonePattern.test(phone)) {

            $("#phoneError").text(
                "Please enter a valid Algerian mobile number."
            );

            isValid = false;

        } else {

            $("#phoneError").text("");

        }


       
        const organization = $("#organization").val().trim();

        if (organization === "") {

            $("#organizationError").text(
                "Please enter your university or company."
            );

            isValid = false;

        } else {

            $("#organizationError").text("");

        }


        
        if (category.val() === "Student") {

            if (certificateInput[0].files.length === 0) {

                $("#certificateError").text(
                    "Please upload your enrollment certificate."
                );

                isValid = false;

            } else {

                $("#certificateError").text("");

            }

        }


        
        if (!isValid) {

            event.preventDefault();
            return;

        }


        
        event.preventDefault();


        
        const lastName = $("#lastname").val().trim();
        const firstName = $("#firstname").val().trim();
        const email = $("#email").val().trim();
        const selectedCategory = category.val();


       
        let selectedSessions = [];

        $("input[name='sessions[]']:checked").each(function() {

            selectedSessions.push(
                $(this).next("span").text().trim()
            );

        });


       
        let certificateName = "Not required";

        if (certificateInput[0].files.length > 0) {

            certificateName = certificateInput[0].files[0].name;

        }


       
        function escapeHTML(value) {

            return $("<div>").text(value).html();

        }


        
        Swal.fire({

            icon: "success",

            title: "Registration Successful!",

            html: `
                <p>Your registration has been completed successfully.</p>

                <hr>

                <div style="text-align:left; line-height:2;">

                    <b>Last Name:</b> ${escapeHTML(lastName)}<br>

                    <b>First Name:</b> ${escapeHTML(firstName)}<br>

                    <b>Email:</b> ${escapeHTML(email)}<br>

                    <b>Phone:</b> ${escapeHTML(phone)}<br>

                    <b>Organization:</b> ${escapeHTML(organization)}<br>

                    <b>Category:</b> ${escapeHTML(selectedCategory)}<br>

                    <b>Sessions:</b>
                    ${escapeHTML(selectedSessions.join(", "))}<br>

                    <b>Certificate:</b>
                    ${escapeHTML(certificateName)}

                </div>
            `,

            confirmButtonText: "Done",

            confirmButtonColor: "#064A9B",

            allowOutsideClick: false

        });

    });

});
</script>

                    <div class="form-footer">

                        <label class="terms-option">
                            <input type="checkbox"
                                   id="terms"
                                   name="terms"
                                   value="accepted"
                                   required>

                            <span>I accept the terms of use.</span>
                        </label>

                        <button type="submit" class="submit-btn">
                            Submit Registration
                            <span>→</span>
                        </button>

                    </div>

                </form>

            </section>


            
            <aside class="registration-sidebar">

                <div class="sidebar-section places-card">

                    <span class="sidebar-title">
                        Remaining places
                    </span>

                    <h2 id="remainingPlaces">50</h2>

                    <p>places available</p>

                    <div class="availability-line">
                        <span></span>
                    </div>

                </div>
                
                <div class="sidebar-section conference-info">

                    <h3>AI Security Conference 2027</h3>

                    <p>18–23 dec 2026</p>

                    <p>Constantine, Algeria</p>

                </div>

            </aside>

        </div>

    </main>
</body>

</html>