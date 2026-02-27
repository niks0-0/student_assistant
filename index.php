<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Assistant - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="hero">
            <h1>Welcome to Student Assistant</h1>
            <p>Your guide to learning and project ideas</p>
        </div>
        
        <div class="cards">
            <div class="card">
                <h2>🎯 Find What To Learn</h2>
                <p>Not sure which technology to learn? Answer a few questions and get personalized recommendations.</p>
                <a href="decision.php" class="btn">Start Quiz</a>
            </div>
            
            <div class="card">
                <h2>💡 Find Project Ideas</h2>
                <p>Looking for project ideas? Browse through curated projects based on your skills and interests.</p>
                <a href="projects.php" class="btn">Browse Projects</a>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
