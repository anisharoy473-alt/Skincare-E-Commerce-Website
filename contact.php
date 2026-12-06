<?php

include '../includes/db.php';

$message = "";

if (isset($_POST['send'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contacts (name, email, subject, message)
            VALUES ('$name', '$email', '$subject', '$msg')";

    if (mysqli_query($conn, $sql)) {

        $message = "Your message has been sent successfully!";

    } else {

        $message = "Something went wrong. Please try again.";

    }

}

include '../includes/header.php';

?>


<!-- PAGE BANNER -->

<section class="page-banner contact-banner">

    <div class="container">

        <p class="small-heading">WE ARE HERE FOR YOU</p>

        <h1>Get in Touch</h1>

        <p>Have a question? We would love to hear from you.</p>

    </div>

</section>


<!-- CONTACT SECTION -->

<section class="section-padding">

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-5 contact-info">

                <p class="small-heading">LET'S TALK</p>

                <h2>
                    We'd Love to
                    <span>Hear From You.</span>
                </h2>

                <p>
                    Whether you have a question about the website,
                    need help with your account or simply want to
                    share your thoughts, feel free to send us
                    a message.
                </p>

                <div class="contact-detail">

                    <span>01</span>

                    <div>
                        <h4>General Enquiries</h4>
                        <p>For questions about SkinCare Diary.</p>
                    </div>

                </div>

                <div class="contact-detail">

                    <span>02</span>

                    <div>
                        <h4>Account Support</h4>
                        <p>For assistance with your personal account.</p>
                    </div>

                </div>

                <div class="contact-detail">

                    <span>03</span>

                    <div>
                        <h4>Feedback</h4>
                        <p>We appreciate your suggestions and feedback.</p>
                    </div>

                </div>

                <div class="contact-image">

                    <img src="../upload/images/contact-skincare.jpg"
                    alt="Skincare Products">

                </div>

            </div>


            <div class="col-lg-7">

                <div class="contact-form-box">

                    <p class="small-heading">SEND US A MESSAGE</p>

                    <h2>Let's Start a Conversation.</h2>

                    <p class="form-description">
                        Fill in the details below and we will
                        receive your message.
                    </p>

                    <?php if($message != "") { ?>

                        <div class="alert alert-info">
                            <?php echo $message; ?>
                        </div>

                    <?php } ?>


                    <form method="POST">

                        <div class="mb-3">

                            <label>Your Name</label>

                            <input type="text"
                            name="name"
                            class="form-control"
                            placeholder="Enter your full name"
                            required>

                        </div>


                        <div class="mb-3">

                            <label>Email Address</label>

                            <input type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email address"
                            required>

                        </div>


                        <div class="mb-3">

                            <label>Subject</label>

                            <input type="text"
                            name="subject"
                            class="form-control"
                            placeholder="What is this regarding?"
                            required>

                        </div>


                        <div class="mb-4">

                            <label>Your Message</label>

                            <textarea name="message"
                            class="form-control"
                            rows="6"
                            placeholder="Write your message here..."
                            required></textarea>

                        </div>


                        <button type="submit"
                        name="send"
                        class="main-btn">

                            Send Message →

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>


<?php include '../includes/footer.php'; ?>