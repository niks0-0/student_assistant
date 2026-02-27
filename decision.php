<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decision Helper - Student Assistant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1>What Should You Learn?</h1>
            <p>Answer these questions to get personalized recommendations</p>
            
            <form action="decision_result.php" method="POST">
                <div class="form-group">
                    <label>What interests you most?</label>
                    <select name="interest" required>
                        <option value="">Select...</option>
                        <option value="Logic">Logic & Problem Solving</option>
                        <option value="Design">Design & Creativity</option>
                        <option value="Theory">Theory & Concepts</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Difficulty level you can handle?</label>
                    <select name="difficulty" required>
                        <option value="">Select...</option>
                        <option value="Easy">Easy - I'm just starting</option>
                        <option value="Medium">Medium - I have some experience</option>
                        <option value="Hard">Hard - I love challenges</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>What's your primary goal?</label>
                    <select name="goal" required>
                        <option value="">Select...</option>
                        <option value="Job">Get a Job</option>
                        <option value="Knowledge">Gain Knowledge</option>
                        <option value="Marks">Score Good Marks</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>How much time can you invest?</label>
                    <select name="time_available" required>
                        <option value="">Select...</option>
                        <option value="Short">Short - Few weeks</option>
                        <option value="Long">Long - Several months</option>
                    </select>
                </div>
                
                <button type="submit" class="btn">Get Recommendation</button>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
