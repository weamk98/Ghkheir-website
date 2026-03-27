<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Gharsetkheir</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        header { background: linear-gradient(to right, #ED1C24, #FFFFFF, #009639); color: white; padding: 20px; text-align: center; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        p { line-height: 1.6; }
        .logout { text-align: center; margin-top: 20px; }
        .logout a { color: #009639; text-decoration: none; }
        .tips { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .tip { width: 45%; margin: 10px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        img { max-width: 100%; height: auto; border-radius: 5px; }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Gharsetkheir</h1>
        <p>Your gateway to Lebanese agriculture and sustainable farming</p>
    </header>
    <div class="container">
        <h2>Hello, <?php echo htmlspecialchars($full_name); ?>!</h2>
        <p>Welcome to Gharsetkheir, where we celebrate Lebanese agriculture and promote sustainable farming practices. Explore our platform to learn about traditional Lebanese crops, modern planting techniques, and community-driven initiatives.</p>
        
        <h3>Featured Images</h3>
        <div class="tips">
            <div class="tip">
                <img src="images/olive_trees.jpg" alt="Olive Trees in Lebanon">
                <p>Olive trees are a cornerstone of Lebanese agriculture, symbolizing peace and prosperity.</p>
            </div>
            <div class="tip">
                <img src="images/vineyards.jpg" alt="Vineyards in Lebanon">
                <p>Lebanese vineyards produce world-renowned wines and grapes.</p>
            </div>
        </div>
        
        <h3>Planting Tips for Lebanese Farmers</h3>
        <div class="tips">
            <div class="tip">
                <h4>Olive Planting</h4>
                <p>Plant olive trees in well-drained soil during the rainy season (October-November). Ensure spacing of at least 5-7 meters between trees for optimal growth.</p>
            </div>
            <div class="tip">
                <h4>Grape Cultivation</h4>
                <p>Grapes thrive in Lebanon's Mediterranean climate. Prune vines in winter and provide support trellises. Water regularly but avoid overwatering.</p>
            </div>
            <div class="tip">
                <h4>Vegetable Gardening</h4>
                <p>Start with tomatoes, cucumbers, and eggplants. Use organic compost and mulch to retain soil moisture. Plant in spring for best results.</p>
            </div>
            <div class="tip">
                <h4>Seasonal Planting</h4>
                <p>Follow Lebanese agricultural calendar: Winter for grains, Spring for vegetables, Summer for fruits, Fall for olives and vines.</p>
            </div>
        </div>
        
        <p>Thank you for being part of the Gharsetkheir community. Let's cultivate a greener Lebanon together!</p>
        
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>