<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Ideas - Student Assistant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1>Find Your Perfect Project</h1>
            <p>Filter projects based on your preferences</p>
            
            <form action="project_results.php" method="GET">
                <div class="form-group">
                    <label>Programming Language</label>
                    <select name="language">
                        <option value="">All Languages</option>
                        <option value="PHP">PHP</option>
                        <option value="Python">Python</option>
                        <option value="Java">Java</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Level</label>
                    <select name="level">
                        <option value="">All Levels</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Final Year">Final Year</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Project Type</label>
                    <select name="type">
                        <option value="">All Types</option>
                        <option value="Web">Web</option>
                        <option value="AI">AI</option>
                        <option value="Android">Android</option>
                        <option value="Desktop">Desktop</option>
                    </select>
                </div>
                
                <button type="submit" class="btn">Search Projects</button>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
