<?php 
$pageTitle = 'MyCycle Privacy Policy'; 
$pageDescription = 'Privacy Policy for MyCycle - The Privacy-First Period Tracking App'; 
include '../header.php';
?>

<body>

<?php include '../navbar.php';?>

    <main class="body-content">
        <h2>
            MyCycle Privacy Policy
        </h2>
        <h3 class="subtitle">
MyCycle keeps all data on your device. Nothing is sent anywhere.
        </h3>

        <p>
        	<ul>
        		<li>Data is stored on the device only.  Logged days, ovulation days and custom tips live in one file in the app's private storage.</li>
        		<li>The app declares no INTERNET permission - no analytics, ads or tracking.</li>
        		<li>We have no accounts - no email, no identifiers, no sign-in.</li>
        		<li>The app provides no auto-backup features.  We set `allowBackup="false"` and backup/transfer rules exclude every domain.</li>
        	</ul>
        </p>
    </br></br>
        <p><b>You are in control.</b>  To erase your data, visit "Settings", then select "Erase all data."  This is permanent, and nothing is copied elsewhere.  <b>Optional backups/data transfers.</b> An encrypted file you password-protect is saved wherever you  choose. Without that password it cannot be opened.
		</p>
		    </br></br>
<p>
	<ul>
		<li>Permissions: POST_NOTIFICATIONS (daily reminder), RECEIVE_BOOT_COMPLETED (enables reminder after reboot)</li>
		<li>Contact: <span id="contact-email"></span><noscript>hooperlabsllc [at] gmail [dot] com</noscript></li>
		<li>Effective Date: 2026-12-17</li>
	</ul>
</p>
<script>
  (function () {
    var u = "hooper", k = "labsllc", d = "gmail.com", e = u + k +"@" + d;
    var a = document.createElement("a");
    a.href = "mailto:" + e;
    a.textContent = e;
    document.getElementById("contact-email").appendChild(a);
  })();
</script>
    </main>
</body>

<?php include '../footer.php';?>

</html>
