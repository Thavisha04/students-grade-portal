<?php 
    /* 
    * File name:      aup.php
    * Description:    This file generates the Acceptable Use Page for INFT 2100 Assignment 4.
    *
    * PHP version 7.1.21 
    *
    * @author    Thavisha Thanippuli Appuhamilage <thavisha.thanippuliappuhamilag@dcmail.ca>
    * @version   1.0 (06th December 2024) 
    *
    * Used chatgpt.com to generate a acceptable use policy information.
    */ 
?>

<?php
    $title = "Acceptable Use Page";
    $filename = "aup.php";
    $description = "Acceptable Use Page for my INFT 2100 Assignment 4";
    $date = "December 01, 2024";
    $banner = "Students Grade Portal Acceptable Page";
    $name = "Thavisha Thanippuli Appuhamilage";
    
    include("./includes/header.php");
?>

<div class="container">
    <h3><?php echo $title; ?></h3>
    <p>This Acceptable Use Policy outlines the rules and regulations for using our website. By accessing this website, you agree to comply with this policy. Our goal is to ensure that this platform remains secure, respectful, and functional for all users, particularly students managing their academic information.</p>
    
    <h5>Prohibited Activities</h5>
    <ul>
        <li>Engaging in unlawful or fraudulent activities, such as unauthorized access to other users' accounts or data.</li>
        <li>Posting or distributing harmful, obscene, offensive, or inappropriate content, including material that violates the rights of others.</li>
        <li>Attempting to disrupt the functionality of the website or server through hacking, introducing viruses, or exploiting vulnerabilities.</li>
        <li>Using another user's login credentials without authorization.</li>
        <li>Misusing any tools or resources provided on this website for purposes other than their intended academic use.</li>
    </ul>
    
    <h5>User Responsibilities</h5>
    <p>Users are responsible for safeguarding their login credentials, including their student ID and password, and must not share them with others. All activities conducted under your account are your responsibility, and you must ensure they comply with this policy and applicable laws. Users should also respect the integrity of the platform and report any technical issues or suspected violations promptly.</p>
    
    <h5>Acceptable Use of Features</h5>
    <p>This website is designed to facilitate academic management, such as logging in to view grades or registering for events. Users must utilize the features responsibly, ensuring that all submitted data is accurate and free from malicious content. Any attempts to misuse the functionality provided, such as submitting false information, are strictly prohibited.</p>
    
    <h5>Consequences of Violations</h5>
    <p>Failure to comply with this policy may result in actions including, but not limited to, account suspension, restriction of access, or reporting to appropriate authorities for legal action. Repeat offenders or those engaging in severe violations may face permanent bans or further consequences as permitted by law.</p>
    
    <h5>Policy Updates</h5>
    <p>We reserve the right to modify this Acceptable Use Policy at any time to address emerging challenges or ensure compliance with legal standards. Continued use of the website after policy updates constitutes acceptance of the revised terms.</p>
</div>

<?php 
    include("./includes/footer.php");
?>