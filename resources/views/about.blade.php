<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CodeCraft - About</title>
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

  section { padding: 60px 0; }
  section h2 { font-size: 2rem; text-align: center; margin-bottom: 10px; }
  .section-subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 40px;
  }

  .about-text {
    max-width: 700px;
    margin: 0 auto 40px;
    text-align: center;
    color: #475569;
  }

  .values {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
  }

  .value-box {
    background: #f1f5f9;
    padding: 25px;
    border-radius: 8px;
    text-align: center;
  }

  .value-box h3 { color: #1e293b; margin-bottom: 8px; }

  footer {
    background: #1e293b;
    color: #cbd5e1;
    text-align: center;
    padding: 25px 20px;
    margin-top: 60px;
  }
</style>
</head>
<body>

  <header>
    <div class="navbar">
      <a href="index.html" class="logo">Code<span>Craft</span></a>
      <ul class="nav-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html" class="active">About</a></li>
        <li><a href="article.html">Articles</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </div>
  </header>

  <section>
    <div class="container">
      <h2>About CodeCraft</h2>
      <p class="section-subtitle">Why we started this blog</p>

      <p class="about-text">
        CodeCraft is a blog created for people who are learning to code and want simple,
        clear explanations without unnecessary jargon. We write short, practical articles
        on HTML, CSS, and JavaScript to help beginners build real skills, one post at a time.
      </p>

      <h2>Our Values</h2>
      <div class="values">
        <div class="value-box">
          <h3>Simplicity</h3>
          <p>We explain things in plain language, step by step.</p>
        </div>
        <div class="value-box">
          <h3>Practice</h3>
          <p>Every article includes examples you can actually try.</p>
        </div>
        <div class="value-box">
          <h3>Consistency</h3>
          <p>We publish regularly so you always have something new to learn.</p>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2026 CodeCraft. All rights reserved.</p>
  </footer>

</body>
</html>