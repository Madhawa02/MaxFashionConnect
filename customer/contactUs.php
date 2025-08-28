

<section class="main-section" id="contact">
  <h2 style="text-align:center; margin-bottom:20px">Contact Us</h2>
  <p style="text-align:center; color:var(--gray); margin-bottom:30px">
    Have questions or feedback? We’d love to hear from you!
  </p>

  <form action="submit_contact.php" method="POST" style="text-align: center;">
    <input
      type="text"
      name="name"
      placeholder="Your Name"
      required
      style="width: 100%; max-width: 500px; margin: 10px auto; padding: 10px; display: block;"
    />

    <input
      type="email"
      name="email"
      placeholder="Email Address"
      required
      style="width: 100%; max-width: 500px; margin: 10px auto; padding: 10px; display: block;"
    />

    <textarea
      name="message"
      rows="5"
      placeholder="Your Message"
      required
      style="width: 100%; max-width: 500px; margin: 10px auto; padding: 10px; display: block;"
    ></textarea>

    <button type="submit" class="btn" style="margin-top: 15px;">Send Message</button>
  </form>
</section>