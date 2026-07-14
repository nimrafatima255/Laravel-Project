<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CodeCraft - Articles</title>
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

  .card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
  }

  .card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 20px;
  }

  .card h3 { margin-bottom: 8px; color: #1e293b; }
  .card p { color: #64748b; margin-bottom: 10px; }
  .card .date { font-size: 0.85rem; color: #94a3b8; }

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
        <li><a href="about.html">About</a></li>
        <li><a href="article.html" class="active">Articles</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </div>
  </header>

  <section>
    <div class="container">
      <h2>All Articles</h2>
      <p class="section-subtitle">Tutorials and tips for beginner developers</p>

      <div class="card-grid">
        <div class="card">
          <h3>Getting Started with HTML</h3>
          <p>A beginner-friendly guide to writing your first web page from scratch.</p>
          <span class="date">July 1, 2026</span>
        </div>

        <div class="card">
          <h3>CSS Basics You Should Know</h3>
          <p>Learn the core CSS concepts every beginner needs before moving to advanced topics.</p>
          <span class="date">June 20, 2026</span>
        </div>

        <div class="card">
          <h3>Intro to JavaScript</h3>
          <p>Understand variables, functions, and how JavaScript makes web pages interactive.</p>
          <span class="date">June 10, 2026</span>
        </div>

        <div class="card">
          <h3>How Flexbox Works</h3>
          <p>A simple explanation of CSS Flexbox with examples you can copy and try.</p>
          <span class="date">May 28, 2026</span>
        </div>

        <div class="card">
          <h3>Understanding the DOM</h3>
          <p>What the Document Object Model is and how JavaScript uses it to change web pages.</p>
          <span class="date">May 15, 2026</span>
        </div>

        <div class="card">
          <h3>5 Tips for Clean Code</h3>
          <p>Simple habits that make your code easier to read and maintain.</p>
          <span class="date">May 2, 2026</span>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2026 CodeCraft. All rights reserved.</p>
  </footer>

</body>
</html>