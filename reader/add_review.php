<!DOCTYPE html>
<html lang="sw">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/add.css">
    <title>Admin Dashboard</title>

</head>

<body>

    <div class="main-wrapper">
        <div class="header">ONLINE BOOK REVIEW SYSTEM</div>

        <div class="body-section">
            <div class="sidebar">
                <h3><a href="dashboard.php">MENU</a></h3>
                <a href="add_review.php">Add Review</a>
                <a href="view_reviews.php">View Reviews</a>
                <a href="../logout.php">Logout</a>
            </div>

            <div class="main-content">
                <div class="content">
                    <strong>ADD REVIEW</strong>
                    <div class="form-container">
                        <div class="form-title">Submit Book Review</div>
                        <form action="review_handler.php" method="POST">
                            <div class="form-group">
                                <label>Book Title: <span class="required">*</span></label>
                                <input type="text" name="book_title" required minlength="1" maxlength="150" placeholder="Enter book title">
                            </div>
                            <div class="form-group">
                                <label>Review: <span class="required">*</span></label>
                                <textarea name="review_text" required minlength="10" maxlength="5000" placeholder="Write your review..." rows="6"></textarea>
                            </div>
                            
                            <button type="submit" class="btn-submit">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">SUZA @COPYRIGHT 2026</div>
    </div>

</body>

</html>