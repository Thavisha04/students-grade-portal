<?php 
    /* 
    * File name:      aup.php
    * Description:    This file generates the Privacy policy page for INFT 2100 Assignment 4.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (06th December 2024)    
    */ 
?>

<?php
    $title = "Privacy Policy Page";
    $filename = "privacy_policy.php";
    $description = "Privacy Policy Page for my INFT 2100 Assignment 4";
    $date = "December 01, 2024";
    $banner = "Students Grade Portal Privacy Policy Page";
    $name = "Thavisha Thanippuli Appuhamilage";
    
    include("./includes/header.php");
?>

<div class="container">
    <h3><?php echo $title; ?></h3>
    <p>This Privacy Policy explains how we handle your personal information on our website. By using this website, you agree to the collection and use of information in accordance with this policy. Protecting your privacy is a top priority for us, and we are committed to safeguarding your personal data.</p>
    
    <h5>Information We Collect</h5>
    <p>We may collect information such as your name, email address, student ID, and other details when you register, log in, or interact with our services. Additionally, we may collect data about your activity on the site, including pages visited and actions taken, to enhance your user experience.</p>
    
    <h5>How We Use Your Information</h5>
    <p>Your information is used to provide and improve our services, communicate with you, and ensure site security. For students, this may include managing your grades, facilitating secure logins, and sending important updates related to your account or the site.</p>
    
    <h5>Third-Party Sharing</h5>
    <p>We do not sell or share your personal data with third parties, except as required by law or to provide our services. In cases where third-party tools are used to improve our website, your data is handled with the utmost care and in compliance with privacy standards.</p>
    
    <h5>Data Security</h5>
    <p>We take reasonable measures to protect your data from unauthorized access, alteration, or disclosure. However, no method of transmission over the internet is completely secure, and we cannot guarantee absolute security.</p>
    
    <h5>Your Rights</h5>
    <p>You have the right to access, update, or delete your personal data by contacting us through the details provided on our contact page. You can also request more information about how we process your data.</p>
    
    <h5>Policy Updates</h5>
    <p>We may update this Privacy Policy from time to time to reflect changes in our practices or relevant laws. We encourage you to review this policy periodically for any updates. Continued use of the website after any modifications indicates your acceptance of the revised policy.</p>
</div>


<?php 
    include("./includes/footer.php");
?>