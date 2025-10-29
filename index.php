<?php
$page_title = 'Browse Movies';
require_once 'config/db.php';

// Fetch all movies with average ratings
$stmt = $pdo->query("
    SELECT 
        m.*,
        COALESCE(AVG(r.rating), 0) as avg_rating,
        COUNT(r.review_id) as review_count
    FROM movies m
    LEFT JOIN reviews r ON m.movie_id = r.movie_id
    GROUP BY m.movie_id
    ORDER BY m.created_at DESC
");
$movies = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4"><i class="fas fa-film"></i> Browse Movies</h2>
        
        <?php if (empty($movies)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No movies available yet.
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($movies as $movie): ?>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card movie-card h-100">
                            <div class="movie-poster">
                                <?php 
                                $poster_path = 'assets/images/' . $movie['poster'];
                                if (!empty($movie['poster']) && file_exists($poster_path)): 
                                ?>
                                    <img src="<?php echo htmlspecialchars($poster_path); ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($movie['title']); ?>">
                                <?php else: ?>
                                    <div class="no-poster">
                                        <i class="fas fa-film"></i>
                                        <p>No Poster</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($movie['title']); ?>
                                </h5>
                                
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($movie['genre']); ?>
                                    </small><br>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> <?php echo htmlspecialchars($movie['release_year']); ?>
                                    </small>
                                </p>
                                
                                <div class="rating mb-2">
                                    <div class="stars">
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
                                        <span class="ms-1"><?php echo $avg_rating; ?>/5</span>
                                    </div>
                                    <small class="text-muted">
                                        (<?php echo $movie['review_count']; ?> reviews)
                                    </small>
                                </div>
                                
                                <a href="movie.php?id=<?php echo $movie['movie_id']; ?>" 
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-info-circle"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
