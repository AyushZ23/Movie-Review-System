<?php
require_once 'config/db.php';

// Get movie ID
$movie_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($movie_id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch movie details
$stmt = $pdo->prepare("
    SELECT 
        m.*,
        COALESCE(AVG(r.rating), 0) as avg_rating,
        COUNT(r.review_id) as review_count
    FROM movies m
    LEFT JOIN reviews r ON m.movie_id = r.movie_id
    WHERE m.movie_id = ?
    GROUP BY m.movie_id
");
$stmt->execute([$movie_id]);
$movie = $stmt->fetch();

if (!$movie) {
    header('Location: index.php');
    exit;
}

$page_title = $movie['title'];

// Fetch reviews for this movie
$stmt = $pdo->prepare("
    SELECT r.*, u.username
    FROM reviews r
    JOIN users u ON r.user_id = u.user_id
    WHERE r.movie_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$movie_id]);
$reviews = $stmt->fetchAll();

// Handle review submission
$message = '';
$is_logged_in = isset($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_logged_in) {
    $rating = (int)$_POST['rating'];
    $review_text = trim($_POST['review_text']);
    
    if ($rating >= 1 && $rating <= 5 && !empty($review_text)) {
        // Check if user already reviewed this movie
        $stmt = $pdo->prepare("SELECT review_id FROM reviews WHERE movie_id = ? AND user_id = ?");
        $stmt->execute([$movie_id, $_SESSION['user_id']]);
        
        if ($stmt->rowCount() > 0) {
            $message = '<div class="alert alert-warning">You have already reviewed this movie. Please edit your existing review.</div>';
        } else {
            // Insert review
            $stmt = $pdo->prepare("INSERT INTO reviews (movie_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$movie_id, $_SESSION['user_id'], $rating, $review_text])) {
                $message = '<div class="alert alert-success">Review submitted successfully!</div>';
                // Refresh reviews
                header("Location: movie.php?id=$movie_id");
                exit;
            } else {
                $message = '<div class="alert alert-danger">Failed to submit review.</div>';
            }
        }
    } else {
        $message = '<div class="alert alert-danger">Please provide a rating and review text.</div>';
    }
}

// Handle review deletion
if (isset($_GET['delete_review']) && $is_logged_in) {
    $review_id = (int)$_GET['delete_review'];
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE review_id = ? AND user_id = ?");
    if ($stmt->execute([$review_id, $_SESSION['user_id']])) {
        header("Location: movie.php?id=$movie_id");
        exit;
    }
}

require_once 'includes/header.php';
?>

<div class="row">
    <!-- Movie Details -->
    <div class="col-md-4">
        <div class="card movie-detail-card">
            <div class="movie-poster-large">
                <?php 
                $poster_path = 'assets/images/' . $movie['poster'];
                if (!empty($movie['poster']) && file_exists($poster_path)): 
                ?>
                    <img src="<?php echo htmlspecialchars($poster_path); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($movie['title']); ?>">
                <?php else: ?>
                    <div class="no-poster-large">
                        <i class="fas fa-film"></i>
                        <p>No Poster Available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <h2><?php echo htmlspecialchars($movie['title']); ?></h2>
        
        <div class="movie-meta mb-3">
            <span class="badge bg-primary me-2">
                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($movie['genre']); ?>
            </span>
            <span class="badge bg-secondary">
                <i class="fas fa-calendar"></i> <?php echo htmlspecialchars($movie['release_year']); ?>
            </span>
        </div>
        
        <div class="rating-large mb-3">
            <?php
            $avg_rating = round($movie['avg_rating'], 1);
            for ($i = 1; $i <= 5; $i++) {
                if ($i <= floor($avg_rating)) {
                    echo '<i class="fas fa-star text-warning"></i>';
                } elseif ($i - 0.5 <= $avg_rating) {
                    echo '<i class="fas fa-star-half-alt text-warning"></i>';
                } else {
                    echo '<i class="far fa-star text-warning"></i>';
                }
            }
            ?>
            <span class="ms-2 h5"><?php echo $avg_rating; ?>/5</span>
            <span class="text-muted ms-2">(<?php echo $movie['review_count']; ?> reviews)</span>
        </div>
        
        <h5>Description</h5>
        <p class="text-justify"><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>
    </div>
</div>

<hr class="my-5">

<!-- Reviews Section -->
<div class="row">
    <div class="col-md-12">
        <h3><i class="fas fa-comments"></i> Reviews</h3>
        
        <?php echo $message; ?>
        
        <!-- Add Review Form -->
        <?php if ($is_logged_in): ?>
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-plus"></i> Write a Review</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="star-rating" id="starRating">
                                <i class="far fa-star" data-rating="1"></i>
                                <i class="far fa-star" data-rating="2"></i>
                                <i class="far fa-star" data-rating="3"></i>
                                <i class="far fa-star" data-rating="4"></i>
                                <i class="far fa-star" data-rating="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="ratingValue" value="0">
                        </div>
                        
                        <div class="mb-3">
                            <label for="review_text" class="form-label">Your Review</label>
                            <textarea class="form-control" id="review_text" name="review_text" 
                                      rows="4" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Review
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Please <a href="login.php">login</a> to write a review.
            </div>
        <?php endif; ?>
        
        <!-- Display Reviews -->
        <?php if (empty($reviews)): ?>
            <div class="alert alert-secondary">
                <i class="fas fa-info-circle"></i> No reviews yet. Be the first to review!
            </div>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="card mb-3 review-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-1">
                                    <i class="fas fa-user-circle"></i> 
                                    <?php echo htmlspecialchars($review['username']); ?>
                                </h6>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                    <span class="ms-1"><?php echo $review['rating']; ?>/5</span>
                                </div>
                            </div>
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> 
                                    <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                </small>
                                <?php if ($is_logged_in && $_SESSION['user_id'] == $review['user_id']): ?>
                                    <a href="?id=<?php echo $movie_id; ?>&delete_review=<?php echo $review['review_id']; ?>" 
                                       class="btn btn-sm btn-danger ms-2"
                                       onclick="return confirm('Are you sure you want to delete this review?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
