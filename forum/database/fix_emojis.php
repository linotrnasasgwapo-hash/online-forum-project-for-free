<?php
// Fix all content encoding issues from SQL pipe import
$pdo = new PDO('mysql:host=localhost;dbname=nextalk;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Fix thread titles and bodies that have encoding issues
$threads = [
    [1, 'Best resources to learn JavaScript in 2025', "Hey everyone! I want to start learning JavaScript this semester. What are the best free resources you recommend? I've tried W3Schools but want something more interactive."],
    [2, 'How do you study for multiple exams in one week?', "Finals week is coming and I have 4 exams back to back. I'm really struggling to organize my schedule. Any tips on time management and study techniques?"],
    [3, 'Anyone playing Valorant on campus? Looking for teammates', "Looking for students who play Valorant. I'm Platinum rank and trying to climb. Would be fun to have a campus squad. Drop your IGN below!"],
    [4, 'Campus fair this Friday — anyone going?', "The annual campus fair is this Friday from 9am to 4pm. There will be booths from different orgs and some food stalls. See you there!"],
    [5, 'Tips for writing a tech resume with no experience', "I'm applying for internships but I feel like I don't have enough experience. How do I make my resume stand out? Should I include personal projects?"],
    [6, 'PHP vs Node.js — which should I learn first?', "Our school teaches PHP but I hear Node.js is more in-demand. Should I focus on PHP for school or self-study Node.js on the side?"],
];

foreach ($threads as $t) {
    $stmt = $pdo->prepare('UPDATE threads SET title = ?, body = ? WHERE id = ?');
    $stmt->execute([$t[1], $t[2], $t[0]]);
    echo "Fixed thread {$t[0]}: {$t[1]}\n";
}

// Fix replies
$replies = [
    [1, "The Odin Project is amazing and completely free! I finished their JavaScript curriculum last year and got an internship right after."],
    [2, "FreeCodeCamp is also great! Their JavaScript Algorithms and Data Structures certification is recognized by many companies."],
    [3, "I use the Pomodoro technique! 25 min study, 5 min break. Helps a lot with retention especially when switching between subjects."],
    [4, "Definitely include personal projects! Even a simple CRUD app shows you can build things. GitHub is your best portfolio."],
];

foreach ($replies as $r) {
    $stmt = $pdo->prepare('UPDATE replies SET body = ? WHERE id = ?');
    $stmt->execute([$r[1], $r[0]]);
    echo "Fixed reply {$r[0]}\n";
}

// Fix user bios
$users = [
    [1, 'Frontend Developer | Coffee addict ☕'],
    [2, 'CS Student | Loves to design 🎨'],
    [3, 'Backend Dev | Gamer by night 🎮'],
    [4, 'PM | Making sure things ship on time 🚀'],
    [5, 'Full Stack | React enthusiast ⚛️'],
];

foreach ($users as $u) {
    $stmt = $pdo->prepare('UPDATE users SET bio = ? WHERE id = ?');
    $stmt->execute([$u[1], $u[0]]);
    echo "Fixed user {$u[0]} bio\n";
}

echo "\n✅ All content encoding fixed!\n";
?>
