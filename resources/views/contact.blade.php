<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CodeCraft - Contact</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: Arial, sans-serif;
    color: #333;
    line-height: 1.6;
    background: #fdfdfd;
  }

  a { text-decoration: none; color: inherit; }
  ul { list-style: none; }

  .container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 20px;
  }

  header {
    background: #1e293b;
    color: #fff;
  }

  .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    padding: 15px 20px;
    max-width: 1000px;
    margin: 0 auto;
  }

  .logo { font-size: 1.5rem; font-weight: bold; }
  .logo span { color: #38bdf8; }

  .nav-links {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
  }

  .nav-links a { font-weight: 500; }
  .nav-links a:hover,
  .nav-links a.active { color: #38bdf8; }

  .btn {
    display: inline-block;
    background: #38bdf8;
    color: #1e293b;
    padding: 12px 24px;
    border-radius: 6px;
    font-weight: bold;
    border: none;
    cursor: pointer;
    font-size: 1rem;
  }

  .btn:hover { background: #0ea5e9; }

  section { padding: 60px 0; }
  section h2 { font-size: 2rem; text-align: center; margin-bottom: 10px; }
  .section-subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 40px;
  }

  .contact-wrapper {
    display: grid;
    grid-template-columns: 1.3fr 1fr;
    gap: 40px;
  }

  .form-group { margin-bottom: 18px; }

  form label {
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
  }

  form input,
  form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-family: inherit;
    font-size: 1rem;
  }

  form textarea { min-height: 140px; resize: vertical; }

  .contact-info p { margin-bottom: 15px; color: #475569; }
  .contact-info strong {
    color: #1e293b;
    display: block;
    margin-bottom: 3px;
  }

  footer {
    background: #1e293b;
    color: #cbd5e1;
    text-align: center;
    padding: 25px 20px;
    margin-top: 60px;
  }

  @media (max-width: 768px) {
    .contact-wrapper { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

  <header>
    <div class="navbar">
      <a href="index.html" class="logo">Code<span>Craft</span></a>
      <ul class="nav-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="article.html">Articles</a></li>
        <li><a href="contact.html" class="active">Contact</a></li>
      </ul>
    </div>
  </header>

  <section>
    <div class="container">
      <h2>Get in Touch</h2>
      <p class="section-subtitle">Have a question or feedback? Send us a message.</p>

      <div class="contact-wrapper">

        <form action="#" method="POST">
          <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" required></textarea>
          </div>

          <button type="submit" class="btn">Send Message</button>
        </form>

        <div class="contact-info">
          <p>
            <strong>Email</strong>
            hello@codecraft.blog
          </p>
          <p>
            <strong>Location</strong>
            Available online, worldwide
          </p>
          <p>
            <strong>Response time</strong>
            We usually reply within 2 business days.
          </p>
        </div>

      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2026 CodeCraft. All rights reserved.</p>
  </footer>

</body>
</html>