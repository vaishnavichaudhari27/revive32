<?php
if(isset($_POST['sub'])) {

    // Retrieve and sanitize form data
    $name = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
    $mobile = isset($_POST['mobile']) ? trim(strip_tags($_POST['mobile'])) : '';
    $email = isset($_POST['email']) ? trim(strip_tags($_POST['email'])) : '';
    $plan = isset($_POST['plan']) ? trim(strip_tags($_POST['plan'])) : '';
    $message = isset($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';

    // Mobile number validation regex
    $mobile_regex = '/^[0-9]{10}$/';

    // Field validation
    if(empty($name) || empty($mobile) || empty($email) || empty($plan) || empty($message)) {
        echo "<script>alert('Please fill in all fields');</script>";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address');</script>";
    } elseif(!preg_match($mobile_regex, $mobile)) {
        echo "<script>alert('Please enter a valid 10-digit mobile number');</script>";
    } else {

        // Email content
        $formcontent = "Enquiry Form\n\n"
                     . "Full Name: $name\n"
                     . "Mobile Number: $mobile\n"
                     . "E-Mail ID: $email\n"
                     . "Subject: $plan\n"
                     . "Message: $message";

       $recipient = "askgmbwebsite@gmail.com";
        $subject = "Enquiry From - $name For $plan";
        $mailheader = "From:revive32dentalclinic <contact@revive32dentalclinic.com>\r\n";

        // Send email
        if(mail($recipient, $subject, $formcontent, $mailheader)) {
            header("Location: thankyou.php");
            exit;
        } else {
            echo "<script>alert('Sorry, there was an error sending your message. Please try again later.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Revive32 Dental Clinic &amp; Implant Centre</title>
    <meta name="description" content="Contact Revive32 Dental Clinic &amp; Implant Centre in Baner, Pune for dental consultations, timings, phone number, email, and directions.">
  <meta name="keywords" content="Revive32 Dental Clinic &amp; Implant Centre contact, Baner Road dental clinic, Pune dentist appointment">
  <meta name="author" content="Revive32 Dental Clinic &amp; Implant Centre">

    <?php
       include("header.php");
       ?>
       
       <section class="page-header-section service-title style-1"
        style="background-image: url(assets/images/pageheader/internal-banners-1.png)">
        <div class="page-header-content">
            <div class="container">
                <div class="page-header-content-inner">
                    <div class="page-title">
                        <h2 class="text-white">Contact Us</h2>
                    </div>
                    <ol class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li class="active">Contact Us</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    
  <section class="contact-us py-5">
    <div class="container">
        <div class="row g-5">
            
            <!-- Left Section -->
            <div class="col-lg-6">
                <h3 class="mb-4">Contact Information</h3>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <h6>Clinic Address:</h6>
                        <p class="mb-0">
                            Flat No. A/2, 1st Floor, Atharva Residency, Baner Road, Pune - 411045
                        </p>
                    </li>
                    <li class="mb-3">
                        <h6>Phone Number:</h6>
                        <p class="mb-0">9545095351</p>
                    </li>
                    <li>
                        <h6>Email Address:</h6>
                        <a href="mailto:revive32dentalclinic@gmail.com">revive32dentalclinic@gmail.com</a>
                    </li>
                </ul>
            </div>

            <!-- Right Section -->
            <div class="col-lg-6">
                <h3 class="mb-4">Contact Us</h3>

                <form action="" method="post">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="mobile" class="form-control" id="phone" placeholder="Phone Number" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" name="email" class="form-control" id="email" placeholder="Your Email" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="plan" class="form-control" id="subject" placeholder="Subject" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <textarea name="message" class="form-control" id="message" placeholder="Message" style="height: 120px"></textarea>
                            </div>
                        </div>

                        
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" name="sub" type="submit">Send Message</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</section>


    
   <section class="map-section py-5">
  <div class="container text-center">
    <h3 class="atxtco mb-4">Find Us on Google Maps</h3>
    <p class="mb-3">Get directions to our clinic easily using Google Maps.</p>

    <!-- Embedded Map for Revive32 Dental Clinic & Implant Centre -->
    <div class="map-embed mb-4" style="width: 100%; height: 400px;">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.397053609875!2d73.79185377519961!3d18.55612976808705!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bfd2478ffad5%3A0xb9d1cf49e181c7a6!2sRevive%2032%20Dental%20Clinic!5e0!3m2!1sen!2sin!4v1747745560000!5m2!1sen!2sin"
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <a href="https://maps.app.goo.gl/W4wVAqkj4D7YSjR76" target="_blank" class="lab-btn">
      <span>Open in Google Maps <i class="icofont-location-pin"></i></span>
    </a>
  </div>
</section>


    
    
    
    <?php include 'footer.php';
    ?>
   
    <a href="#" class="scrollToTop"><i class="icofont-rounded-up"></i></a>
    <!-- scrollToTop ending here -->




    <!-- All Scripts -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/circularProgressBar.min.js"></script>
    <script src="assets/js/hc-offcanvas-nav.js"></script>
    <script src="assets/js/functions.js"></script>
</body>

</html>