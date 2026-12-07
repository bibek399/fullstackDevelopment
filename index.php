<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chautari | Student Learning Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Bibek Regmi Edu</h1>
    <nav>
      <a href="#courses">Courses</a>
      <a href="#materials">Materials</a>
      <a href="#media">Lessons</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <div class="page">
    <main>

      <section id="courses">
        <h2>Courses</h2>
        <p>Free learning resources made by students, for students.So, that the future of our country could be great.</p>
        <div class="cards">
          <article class="featured">
            <img src="https://picsum.photos/id/0/400/250" alt="Laptop on a desk for web development">
            <h3>Web Development</h3>
            <p>Learn HTML, CSS and JavaScript.</p>
          </article>
          <article>
            <img src="https://picsum.photos/id/180/400/250" alt="Notebook and pen for study skills">
            <h3>Study Skills</h3>
            <p>Plan, take notes and revise.</p>
          </article>
          <article>
            <img src="https://picsum.photos/id/119/400/250" alt="Computer screen showing data">
            <h3>Data Science</h3>
            <p>Charts and basic statistics.</p>
          </article>
        </div>
      </section>

      <section id="materials">
        <h2>Study Materials</h2>
        <ul>
          <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a></li>
          <li><a href="https://www.kaggle.com/learn" target="_blank">Kaggle Learn</a></li>
        </ul>
      </section>

      <section id="media">
        <h2>Lessons</h2>
        <figure>
          <img src="https://picsum.photos/id/20/600/300" alt="Books and a notebook on a table">
          <figcaption>Figure: A good study space helps you focus.</figcaption>
        </figure>

        <h3>Video lesson</h3>
        <video controls width="100%">
          <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
          Your browser does not support video.
        </video>

        <h3>Audio guide</h3>
        <audio controls>
          <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
          Your browser does not support audio.
        </audio>
      </section>

    </main>

    <aside>
      <h2>Announcements</h2>
      <ul>
        <li>Mock exams every Sunday</li>
        <li>Tutor session: Thursday 3pm-4pm</li>
        <li>Week 1 workshop due Friday</li>
      </ul>
    </aside>
  </div>

  <footer id="contact">
    <p>Email: BibekRegmi@gmail.com</p>
    <p>&copy; 2026 Bibek Regmi Edu</p>
  </footer>

</body>
</html>