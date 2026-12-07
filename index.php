<?php
require_once 'function.php';
$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, and JavaScript to build modern websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80",
        "alt" => "Web development workspace",
        "category" => "Technology",
        "length"=>"6 weeks"
    ],

    [
        "title" => "Graphic Design",
        "description" => "Develop creative skills using design principles and tools.",
        "image" => "https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=800&q=80",
        "alt" => "Graphic design artwork",
        "category" => "Design",
        "length"=>"3 weeks"
    ],

    [
        "title" => "Programming",
        "description" => "Understand programming concepts and learn Python and Java.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80",
        "alt" => "Programming code on a screen",
        "category" => "Technology",
        "length"=>"5 weeks"
    ],

    [
        "title" => "Data Science",
        "description" => "Explore data analysis, visualization, and machine learning.",
        "image" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80",
        "alt" => "Data visualization dashboard",
        "category" => "Data",
        "length"=>"7 weeks"
    ]
];

$TechCourses = getCoursesByLevel($courses, "Technology");

$CourseDuration = getCourseSummaries($courses);

$totalWeeks = getTotalWeeks($courses);


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Learnsphere</title>
	<link rel="stylesheet" href="stylesheet.css">
</head>
<body>
	<header>
		<nav>
			<a href="content" class="Logo">Learnsphere</a>
			<ul class="top">
				<li><a href="#content">Home</a></li>
				<li><a href="#Course">Course</a></li>
				<li><a href="#resources">Resources</a></li>
				<li><a href="#last">Help<a></li>
			</ul>
		</nav>
	</header>
	<main>
		<div id ="content">
		<section class="left">
		<p id="up">Welcome to LearnSphere – Your Learning Journey Starts Here!</p>
		<p class="home">Welcome to LearnSphere, your ultimate destination for learning, exploring, and growing. Our platform is designed to make education simple, accessible, and engaging for everyone.<br> Whether you want to learn programming, improve your creative skills, explore science, or develop your career, LearnSphere provides a wide range of courses, tutorials, study materials, and interactive resources to support your journey. <br>Discover new knowledge, learn at your own pace, track your progress, and turn your goals into achievements. Start learning today and unlock your full potential with LearnSphere.</p>
	</section>

	<section class="right">
		<p id="ko"> 📌 Quick Links My Learning<br></p>
            <a href="">Popular Courses</a><br>
            <a href="">Study Resources</a><br>
            <a href="">Practice Quizzes</a><br>
            <a href="">Learning Progress</a>
        </p>
	</section>
      </div>
<section id="Course">
    <p id="he">Course</p>
    <p>Discover our most popular courses and start learning something new today.</p>

    <div class="corr1">

        <?php foreach ($courses as $course): ?> 
            <div class="course-card">
                <p><?= $course["title"] ?></p>
                <p><?= $course["description"] ?></p>
                <img src="<?= $course["image"] ?>"
                     alt="<?= $course["alt"] ?>">
                <span><?= $course["category"] ?></span>
                <p><?=$course["length"]?></p>
            </div>
        <?php endforeach; ?>

        <?php foreach($TechCourses as $course) :?>
            <div class="course-card">
                <p><?=$course["title"]?></p>
                <img src="<?=$course["image"]?>"
                     alt="<?= $course["alt"] ?>">
                <span><?=$course["description"]?></span>
            </div>
        <?php endforeach; ?>
        <h2>Course Duration</h2>

        <ul>
            <?php foreach ($CourseDuration as $summary): ?>
                <li><?= $summary ?></li>
            <?php endforeach; ?>
        </ul>

        <h2>Total Study Time</h2>
        <p>Total study time: <?= $totalWeeks ?> weeks</p>

    </div>
</section>

	<section id="resources">
		<p id="p">Featured Learning Resources<p>
	    <p>Explore useful educational resources to improve your knowledge and academic performance.</p>
        Computer Science Notes – Learn computer fundamentals, networking, and databases
        Mathematics Notes – Practice algebra, geometry, and statistics.
        Programming Guides – Learn Python, Java, HTML, and CSS.
        Science Materials – Explore physics, chemistry, and biology.
        E-Books and PDFs – Access helpful books and study guides.
	</section>

	<section class="media">
    <p id="l">Multimedia Learning</p>
    <p>Learn through educational videos and audio lessons.</p>
    <article class="vid">
        <h3>Educational Video</h3>
        <figure>
            <video controls width="400">
                <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                Your browser does not support video.
            </video>
            <figcaption>Introduction to Web Development</figcaption>
        </figure>
    </article>

    <article class="audio">
        <h3>Audio Learning</h3>
        <p>Improve your listening skills with educational audio lessons.</p>
        <audio controls>
            <source src="https://sfxmint.com/dl/lion-roar-10.mp3" type="audio/mpeg">
            Your browser does not support audio.
        </audio>
    </article>
    </section>
    <section id="last">
    <p id="no">Contact Us</p>
    <p>Have questions or suggestions? Get in touch with us.</p>

    <p>Email: learnsphere@gmail.com</p>
    <p>Location: Kathmandu, Nepal</p>

    <form class="foot">
        <label for="name">Full Name:</label>
        <input type="text" id="name" placeholder="Enter your name">

        <label for="email">Email:</label>
        <input type="email" id="email" placeholder="Enter your email">

        <label for="message">Message:</label>
        <textarea id="message" placeholder="Write your message"></textarea>

        <button type="submit">Send Message</button>
    </form>
    </section>
	</main>

</body>
<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-col footer-about">
            <h3 class="footer-logo">Learnsphere</h3>
            <p>Learn, explore, and grow at your own pace with courses, study resources, and interactive lessons.</p>
        </div>

        <div class="footer-col">
            <h4>Contact</h4>
            <p>Email: learnsphere@gmail.com</p>
            <p>Location: Kathmandu, Nepal</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 LearnSphere. All rights reserved.</p>
    </div>
</footer>
</html>