<?php
// Contact page is static as requested
echo '<h2>Contact Administration</h2>';
echo '<p>Need help or have questions? Use the form below to reach out.</p>';

echo '<form id="contact-form" onsubmit="event.preventDefault(); alert(\'Message sent successfully!\');">';
echo '  <div class="form-group">';
echo '      <label>Full Name</label>';
echo '      <input type="text" required placeholder="Enter your full name">';
echo '  </div>';
echo '  <div class="form-group">';
echo '      <label>Email Address</label>';
echo '      <input type="email" required placeholder="student@example.com">';
echo '  </div>';
echo '  <div class="form-group">';
echo '      <label>Message</label>';
echo '      <textarea required placeholder="How can we help you today?" rows="5"></textarea>';
echo '  </div>';
echo '  <button type="submit" class="btn">Send Message</button>';
echo '</form>';
?>
