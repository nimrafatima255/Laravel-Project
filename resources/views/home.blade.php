<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CodeCraft - Home</title>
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

  /* Header */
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

  /* Buttons */
  .btn {
    display: inline-block;
    background: #38bdf8;
    color: #1e293b;
    padding: 12px 24px;
    border-radius: 6px;
    font-weight: bold;
  }

  .btn:hover { background: #0ea5e9; }

  /* Hero */
  .hero {
    background: #1e293b;
    color: #fff;
    text-align: center;
    padding: 80px 20px;
  }

  .hero h1 { font-size: 2.3rem; margin-bottom: 15px; }
  .hero p {
    color: #cbd5e1;
    max-width: 600px;
    margin: 0 auto 30px;
  }

  /* Sections */
  section { padding: 60px 0; }
  section h2 { font-size: 2rem; text-align: center; margin-bottom: 10px; }
  .section-subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 40px;
  }

  /* Cards */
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

  /* Footer */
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
        <li><a href="index.html" class="active">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="article.html">Articles</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </div>
  </header>

  <section class="hero">
    <h1>Welcome to CodeCraft</h1>
    <p>A simple blog where we share tips, tutorials, and ideas about coding and web development.</p>
    <a href="article.html" class="btn">Read Articles</a>
  </section>

  <section>
    <div class="container">
      <h2>Latest Articles</h2>
      <p class="section-subtitle">Some of our most recent posts</p>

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
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2026 CodeCraft. All rights reserved.</p>
  </footer>

</body>
</html>